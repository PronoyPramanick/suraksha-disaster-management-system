@extends('layouts.map', ['title' => 'Emergency Helplines'])

@section('content')
<main class="container-xl map-page py-4 py-lg-5">
    <div class="map-page-heading">
        <div>
            <span class="map-eyebrow"><span class="map-live-dot"></span> BANGLADESH EMERGENCY DIRECTORY</span>
            <h1>Emergency helplines</h1>
            <p>Find national emergency, fire, health, and disaster support contacts across Bangladesh.</p>
        </div>
    </div>

    <section class="map-card p-3 p-lg-4" aria-label="Emergency helpline directory">
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2" role="note">
            <span><strong>Immediate danger?</strong> Call National Emergency Service 999.</span>
            <a class="btn btn-danger" href="tel:999">Call 999</a>
        </div>

        <form method="GET" action="{{ route('emergency-helplines.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-9">
                <label for="helpline-search" class="form-label fw-semibold">Search contacts</label>
                <input id="helpline-search" name="search" class="form-control" type="search" value="{{ request('search') }}" placeholder="Search service, organization, number, or location">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-success" type="submit">Search</button>
                <a class="btn btn-outline-secondary" href="{{ route('emergency-helplines.index') }}">Clear</a>
            </div>
        </form>

        @if ($admin)
            <details class="border rounded-3 p-3 mb-4" {{ $errors->any() ? 'open' : '' }}>
                <summary class="fw-semibold">Add an emergency contact</summary>
                <form method="POST" action="{{ route('emergency-helplines.store') }}" class="row g-3 mt-1">
                    @csrf
                    @include('emergency-helplines._fields', ['helpline' => null, 'prefix' => 'new-helpline'])
                    <div class="col-12"><button class="btn btn-success" type="submit">Add contact</button></div>
                </form>
            </details>
        @endif

        <p class="small text-muted" aria-live="polite">{{ $helplines->count() }} contact{{ $helplines->count() === 1 ? '' : 's' }} listed</p>
        @forelse ($helplines as $helpline)
            <article class="border rounded-3 p-3 p-lg-4 mb-3 bg-white">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge text-bg-success">{{ $helpline->service_type }}</span>
                            @if (! $helpline->is_active)<span class="badge text-bg-secondary">Hidden</span>@endif
                        </div>
                        <h2 class="h5 mb-1">{{ $helpline->organization_name }}</h2>
                        <p class="text-muted mb-2">{{ $helpline->address }}</p>
                        @if ($helpline->description)<p class="mb-2">{{ $helpline->description }}</p>@endif
                        @if ($helpline->source_url)
                            <a class="small" href="{{ $helpline->source_url }}" target="_blank" rel="noopener noreferrer">View source</a>
                        @endif
                    </div>
                    <a class="btn btn-lg btn-outline-success fw-semibold" href="tel:{{ preg_replace('/[^0-9+*#]/', '', $helpline->phone_number) }}" aria-label="Call {{ $helpline->organization_name }} at {{ $helpline->phone_number }}">{{ $helpline->phone_number }} <span aria-hidden="true">↗</span></a>
                </div>

                @if ($admin)
                    <details class="border-top pt-3 mt-3">
                        <summary class="small fw-semibold">Edit contact</summary>
                        <form method="POST" action="{{ route('emergency-helplines.update', $helpline) }}" class="row g-3 mt-1">
                            @csrf @method('PATCH')
                            @include('emergency-helplines._fields', ['prefix' => 'helpline-'.$helpline->id])
                            <div class="col-12 d-flex flex-wrap align-items-center gap-2">
                                <button class="btn btn-sm btn-success" type="submit">Save changes</button>
                                <button class="btn btn-sm btn-outline-danger" type="submit" form="delete-helpline-{{ $helpline->id }}">Remove contact</button>
                            </div>
                        </form>
                        <form id="delete-helpline-{{ $helpline->id }}" method="POST" action="{{ route('emergency-helplines.destroy', $helpline) }}" onsubmit="return confirm('Remove this emergency contact?')">
                            @csrf @method('DELETE')
                        </form>
                    </details>
                @endif
            </article>
        @empty
            <p class="text-center text-muted py-4">No emergency contacts match that search.</p>
        @endforelse

        <p class="small text-muted border-top pt-3 mt-3 mb-0">Contact details can change. Use the linked official source when available and follow local emergency instructions.</p>
    </section>
</main>
@endsection
