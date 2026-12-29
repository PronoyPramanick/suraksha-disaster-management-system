<x-app-layout>
    <x-slot name="header">
        <h1 class="h3 mb-0">{{ $admin ? 'Volunteer Task Assignment' : 'My Tasks' }}</h1>
    </x-slot>

    <div class="container-xl py-4">
        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        @if($admin)
            <form method="POST" action="{{ route('volunteer-tasks.store') }}" class="card border-0 shadow-sm mb-4">
                @csrf
                <div class="card-body row g-3">
                    <h2 class="h5">Assign a task</h2>
                    @if($volunteers->isEmpty())
                        <p class="text-secondary">No approved volunteer has an account yet. Tasks can be assigned once one registers.</p>
                    @endif
                    <div class="col-md-6">
                        <label class="form-label" for="title">Task title</label>
                        <input class="form-control" id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="location">Location</label>
                        <input class="form-control" id="location" name="location" value="{{ old('location') }}" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="assigned_to">Volunteer</label>
                        <select class="form-select" id="assigned_to" name="assigned_to" required>
                            <option value="">Choose a volunteer</option>
                            @foreach($volunteers as $volunteer)
                                <option value="{{ $volunteer->id }}" @selected(old('assigned_to') == $volunteer->id)>{{ $volunteer->name }} ({{ $volunteer->volunteer_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="deadline">Deadline (Bangladesh time)</label>
                        <input class="form-control" type="datetime-local" id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                    </div>
                    @foreach(['type' => \App\Models\VolunteerTask::TYPES, 'priority' => \App\Models\VolunteerTask::PRIORITIES] as $field => $options)
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $field }}">{{ ucfirst($field) }}</label>
                            <select class="form-select" id="{{ $field }}" name="{{ $field }}" required>
                                @foreach($options as $option)
                                    <option @selected(old($field) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <div class="col-12"><button class="btn btn-success" type="submit">Assign task</button></div>
                </div>
            </form>
        @endif

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-sm {{ $status ? 'btn-outline-success' : 'btn-success' }}" href="{{ route('volunteer-tasks.index') }}">All ({{ $counts->sum() }})</a>
            @foreach(\App\Models\VolunteerTask::STATUSES as $option)
                <a class="btn btn-sm {{ $status === $option ? 'btn-success' : 'btn-outline-success' }}" href="{{ route('volunteer-tasks.index', ['status' => $option]) }}">{{ $option }} ({{ $counts[$option] ?? 0 }})</a>
            @endforeach
            <span class="ms-auto {{ $overdue ? 'text-danger fw-semibold' : 'text-secondary' }}">Overdue: {{ $overdue }}</span>
        </div>

        <div class="d-grid gap-3">
            @forelse($tasks as $task)
                <article class="card border-0 shadow-sm">
                    <div class="card-body d-flex flex-wrap justify-content-between gap-3">
                        <div class="text-break">
                            <h2 class="h5 mb-1">{{ $task->title }}</h2>
                            <div>{{ $task->type }} task at {{ $task->location }}</div>
                            <div class="{{ $task->isOverdue() ? 'text-danger' : 'text-secondary' }}">
                                Due {{ $task->deadline->format('M j, Y g:i A') }}{{ $task->isOverdue() ? ' (overdue)' : '' }}
                            </div>
                            @if($admin)<div class="text-secondary">Assigned to {{ $task->volunteer->name }}</div>@endif
                        </div>
                        <div class="text-end">
                            <span class="badge {{ ['Low' => 'text-bg-secondary', 'Medium' => 'text-bg-info', 'High' => 'text-bg-warning', 'Critical' => 'text-bg-danger'][$task->priority] }}">{{ $task->priority }} priority</span>
                            @if($admin)
                                <div class="mt-2 fw-semibold">{{ $task->status }}</div>
                                <small class="text-secondary">Updated {{ $task->updated_at->diffForHumans() }}</small>
                            @else
                                <form method="POST" action="{{ route('volunteer-tasks.status', $task) }}" class="d-flex gap-2 mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select form-select-sm" name="status" aria-label="Status of {{ $task->title }}">
                                        @foreach(\App\Models\VolunteerTask::STATUSES as $option)
                                            <option @selected($task->status === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-success" type="submit">Update</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-secondary">{{ $status ? 'No tasks with this status.' : ($admin ? 'No tasks assigned yet.' : 'You have no assigned tasks yet.') }}</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $tasks->links() }}</div>
    </div>
</x-app-layout>
