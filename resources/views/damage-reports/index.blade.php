<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="map-eyebrow">COMMUNITY REPORTING</span>
                <h1 class="h3 mb-0 mt-2">{{ in_array($role, ['admin', 'volunteer'], true) ? 'Damage reports' : 'My damage reports' }}</h1>
                <p class="text-secondary mb-0 mt-1">{{ $reports->total() }} report{{ $reports->total() === 1 ? '' : 's' }}</p>
            </div>
            @if ($role === 'citizen')<a href="{{ route('damage-reports.create') }}" class="btn btn-success">Report damage</a>@endif
        </div>
    </x-slot>

    <div class="container-xl py-4">
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form method="GET" action="{{ route('damage-reports.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-7">
                <label for="damage-search" class="form-label">Search reports</label>
                <input id="damage-search" name="q" type="search" class="form-control" value="{{ $search }}" placeholder="Title, location, or description">
            </div>
            <div class="col-md-3">
                <label for="damage-status-filter" class="form-label">Status</label>
                <select id="damage-status-filter" name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-success flex-grow-1" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('damage-reports.index') }}">Clear</a>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($reports as $report)
                @php
                    $statusClass = match ($report->status) {
                        'Verified' => 'text-bg-primary',
                        'Resolved' => 'text-bg-success',
                        'Rejected' => 'text-bg-danger',
                        'Under Review' => 'text-bg-info',
                        default => 'text-bg-warning',
                    };
                    $severityClass = match ($report->severity) {
                        'Critical' => 'text-bg-danger',
                        'High' => 'text-bg-warning',
                        'Moderate' => 'text-bg-info',
                        default => 'text-bg-secondary',
                    };
                @endphp
                <div class="col-lg-6">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($report->photo_path)
                            <img class="card-img-top" src="{{ route('damage-reports.photo', $report) }}" alt="Photo attached to damage report: {{ $report->title }}" loading="lazy" style="max-height: 360px; object-fit: cover">
                        @endif
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge text-bg-light border text-dark">{{ \Illuminate\Support\Str::headline($report->damage_type) }}</span>
                                <span class="badge {{ $severityClass }}">{{ $report->severity }} severity</span>
                                <span class="badge {{ $statusClass }}">{{ $report->status }}</span>
                            </div>
                            <h2 class="h5 mb-1">{{ $report->title }}</h2>
                            <p class="small text-secondary mb-3">{{ $report->location }} · Reported {{ $report->created_at->format('M j, Y g:i A') }}</p>
                            <p class="mb-3" style="white-space: pre-wrap">{{ $report->description }}</p>

                            @if (in_array($role, ['admin', 'volunteer'], true))
                                <div class="border-top pt-3 mb-3 small">
                                    <strong>Reported by:</strong> {{ $report->reporter?->name ?? 'Former account' }}
                                    @if ($report->reporter?->email)<span class="text-secondary"> · {{ $report->reporter->email }}</span>@endif
                                </div>
                            @endif

                            @if ($report->reviewer)
                                <p class="small text-secondary mb-3">Updated by {{ $report->reviewer->name }}@if($report->reviewed_at) · {{ $report->reviewed_at->format('M j, Y g:i A') }}@endif</p>
                            @endif
                            @if ($report->reviewer_note)
                                <p class="small rounded-3 bg-light p-3 mb-3"><strong>Review note:</strong> {{ $report->reviewer_note }}</p>
                            @endif

                            @if (in_array($role, ['admin', 'volunteer'], true))
                                <details class="border-top pt-3">
                                    <summary class="small fw-semibold">Review report</summary>
                                    <form method="POST" action="{{ route('damage-reports.status', $report) }}" class="row g-3 mt-1">
                                        @csrf @method('PATCH')
                                        <div class="col-md-5">
                                            <label class="form-label" for="damage-report-{{ $report->id }}-status">Status</label>
                                            <select class="form-select" id="damage-report-{{ $report->id }}-status" name="status" required>
                                                @foreach ($statuses as $option)
                                                    <option value="{{ $option }}" @selected($report->status === $option)>{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-7">
                                            <label class="form-label" for="damage-report-{{ $report->id }}-note">Note for reporter (optional)</label>
                                            <input class="form-control" id="damage-report-{{ $report->id }}-note" name="reviewer_note" maxlength="2000" value="{{ $report->reviewer_note }}">
                                        </div>
                                        <div class="col-12"><button class="btn btn-sm btn-dark" type="submit">Save status</button></div>
                                    </form>
                                </details>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm"><div class="card-body p-5 text-center">
                        <h2 class="h5">No damage reports found</h2>
                        <p class="text-secondary mb-4">{{ in_array($role, ['admin', 'volunteer'], true) ? 'Citizen reports will appear here for review.' : 'Submit a report when you find disaster-related damage.' }}</p>
                        @if ($role === 'citizen')<a href="{{ route('damage-reports.create') }}" class="btn btn-success">Report damage</a>@endif
                    </div></div>
                </div>
            @endforelse
        </div>

        @if ($reports->hasPages())<div class="mt-4">{{ $reports->links('pagination::bootstrap-5') }}</div>@endif
    </div>
</x-app-layout>
