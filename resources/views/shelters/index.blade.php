@extends('layouts.map')

@section('content')
<main class="container-xl map-page py-4 py-lg-5">
    <div class="map-page-heading">
        <div><span class="map-eyebrow"><span class="map-live-dot"></span> EMERGENCY RESOURCES · BANGLADESH</span><h1>Shelter locator</h1><p>Find designated cyclone, flood, and emergency shelters by district or area.</p></div>
    </div>
    <section class="map-card p-3 p-lg-4" aria-label="Emergency shelters">
        @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="GET" action="{{ route('shelters.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-9"><label for="shelter-search" class="form-label fw-semibold">Search by district or area</label><input id="shelter-search" name="search" class="form-control" type="search" value="{{ request('search') }}" placeholder="Try Cox’s Bazar, Khulna or an area name"></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn btn-success" type="submit">Search</button><a class="btn btn-outline-secondary" href="{{ route('shelters.index') }}">Clear</a></div>
        </form>

        @if($admin)
        <details class="border rounded-3 p-3 mb-4" {{ $errors->any() ? 'open' : '' }}>
            <summary class="fw-semibold">Add a shelter</summary>
            <form method="POST" action="{{ route('shelters.store') }}" class="row g-3 mt-1">
                @csrf
                @include('shelters._fields', ['shelter' => null, 'prefix' => 'new'])
                <div class="col-12"><button class="btn btn-success" type="submit">Add shelter</button></div>
            </form>
        </details>
        @endif

        <p class="small text-muted" aria-live="polite">{{ $shelters->count() }} shelter{{ $shelters->count() === 1 ? '' : 's' }} found</p>
        @forelse($shelters as $shelter)
            <article class="border rounded-3 p-3 p-lg-4 mb-3 bg-white">
                <div class="d-flex flex-wrap justify-content-between gap-2"><div><span class="badge text-bg-success mb-2">{{ $shelter->type }}</span><h2 class="h5 mb-1">{{ $shelter->name }}</h2><p class="small text-muted">{{ $shelter->district }} District · {{ $shelter->area }}<br>{{ $shelter->address }}</p></div>
                    @if($shelter->latitude !== null && $shelter->longitude !== null)<div class="d-flex gap-2 align-items-start"><a class="btn btn-sm btn-outline-success" target="_blank" rel="noopener noreferrer" href="https://www.openstreetmap.org/?mlat={{ $shelter->latitude }}&mlon={{ $shelter->longitude }}#map=15/{{ $shelter->latitude }}/{{ $shelter->longitude }}">OpenStreetMap</a><a class="btn btn-sm btn-outline-success" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&amp;query={{ $shelter->latitude }},{{ $shelter->longitude }}">Google Maps</a></div>@endif
                </div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach(['drinking_water' => 'Drinking water', 'electricity' => 'Electricity', 'sanitation' => 'Sanitation', 'first_aid' => 'First aid', 'medical_support' => 'Medical support', 'accessibility' => 'Accessibility'] as $key => $label)
                        <span class="badge {{ $shelter->$key ? 'text-bg-success' : 'text-bg-light border text-dark' }}">{{ $label }}: {{ $shelter->$key ? 'Available' : 'Not listed' }}</span>
                    @endforeach
                </div>
                @if($admin)
                <details class="border-top pt-3"><summary class="small fw-semibold">Edit shelter and facilities</summary>
                    <form method="POST" action="{{ route('shelters.update', $shelter) }}" class="row g-3 mt-1">
                        @csrf @method('PATCH')
                        @include('shelters._fields', ['prefix' => 's'.$shelter->id])
                        <div class="col-12"><button class="btn btn-sm btn-success" type="submit">Save changes</button></div>
                    </form>
                </details>
                @endif
            </article>
        @empty
            <p class="text-center text-muted py-4">No shelters match that search.</p>
        @endforelse
        <p class="small text-muted border-top pt-3 mt-3 mb-0">Confirm shelter availability with local authorities during an emergency.</p>
    </section>
</main>
@endsection
