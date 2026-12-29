<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VolunteerTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VolunteerTaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'volunteer'], true), 403);
        $admin = $user->role === 'admin';

        $visible = VolunteerTask::query()->when(! $admin, fn ($query) => $query->where('assigned_to', $user->id));
        $counts = (clone $visible)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $overdue = (clone $visible)->where('status', '!=', 'Completed')->where('deadline', '<', VolunteerTask::localNow())->count();

        $status = $request->query('status');
        $tasks = $visible->with('volunteer')
            ->when(in_array($status, VolunteerTask::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderByRaw("status = 'Completed'")
            ->orderBy('deadline')
            ->paginate(15)
            ->withQueryString();

        $volunteers = $admin ? User::where('role', 'volunteer')->orderBy('name')->get() : collect();

        return view('volunteer-tasks.index', compact('tasks', 'admin', 'counts', 'overdue', 'status', 'volunteers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(VolunteerTask::TYPES)],
            'location' => ['required', 'string', 'max:255'],
            'priority' => ['required', Rule::in(VolunteerTask::PRIORITIES)],
            'deadline' => ['required', 'date', 'after:'.VolunteerTask::localNow()],
            // Only approved volunteers have the volunteer role.
            'assigned_to' => ['required', Rule::exists('users', 'id')->where('role', 'volunteer')],
        ], ['assigned_to.exists' => 'Choose an approved volunteer.']);

        VolunteerTask::create($data + ['assigned_by' => $request->user()->id, 'status' => 'Assigned']);

        return redirect()->route('volunteer-tasks.index')->with('status', 'Task assigned.');
    }

    public function updateStatus(Request $request, VolunteerTask $task): RedirectResponse
    {
        abort_unless($request->user()->role === 'volunteer' && (int) $task->assigned_to === $request->user()->id, 403);

        $data = $request->validate(['status' => ['required', Rule::in(VolunteerTask::STATUSES)]]);

        $task->update($data + ['completed_at' => $data['status'] === 'Completed' ? ($task->completed_at ?? now()) : null]);

        return back()->with('status', 'Task status updated.');
    }
}
