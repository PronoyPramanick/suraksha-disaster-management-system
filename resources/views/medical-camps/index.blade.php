@extends('layouts.map', ['title' => 'Medical camps'])

@section('content')
<main class="container-xl py-4 py-lg-5">
    <h1>Medical camps</h1>
    <p class="text-muted">Temporary medical camps, their hours and services. Call ahead to confirm a camp is open.</p>
    @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="GET" action="{{ route('medical-camps.index') }}" class="d-flex gap-2 mb-4">
        <input class="form-control" type="search" name="search" value="{{ request('search') }}" aria-label="Search" placeholder="Search by name, area or service">
        <button class="btn btn-success" type="submit">Search</button>
        <a class="btn btn-outline-secondary" href="{{ route('medical-camps.index') }}">Clear</a>
    </form>

    @if($admin)
        <details class="border rounded-3 bg-white p-3 mb-4" @if(old('form') === 'new') open @endif>
            <summary class="fw-semibold">Add medical camp</summary>
            <form method="POST" action="{{ route('medical-camps.store') }}" class="row g-3 mt-1">
                @csrf
                @include('medical-camps._fields', ['record' => null, 'prefix' => 'new'])
                <div class="col-12"><button class="btn btn-success" type="submit">Add medical camp</button></div>
            </form>
        </details>
    @endif

    @forelse($records as $record)
        <article class="border rounded-3 bg-white p-3 p-lg-4 mb-3">
            <h2 class="h5">{{ $record->name }}</h2>
            <dl class="row mb-1">
                <dt class="col-sm-3">Location</dt><dd class="col-sm-9">{{ $record->location ?: 'Not listed' }}</dd>
                <dt class="col-sm-3">Operating hours</dt><dd class="col-sm-9">{{ $record->operating_hours ?: 'Not listed' }}</dd>
                <dt class="col-sm-3">Contact phone</dt><dd class="col-sm-9"><a href="tel:{{ $record->contact_phone }}">{{ $record->contact_phone }}</a></dd>
                <dt class="col-sm-3">Available services</dt><dd class="col-sm-9">{{ $record->services ?: 'Not listed' }}</dd>
                <dt class="col-sm-3">Healthcare provider</dt><dd class="col-sm-9">{{ $record->provider ?: 'Not listed' }}</dd>
            </dl>
            <p class="small text-muted">Last updated {{ $record->updated_at->format('d M Y, h:i A') }}</p>
            @if($admin)
                <details class="border-top pt-3" @if(old('form') === 'r'.$record->id) open @endif>
                    <summary class="small fw-semibold">Edit medical camp</summary>
                    <form method="POST" action="{{ route('medical-camps.update', $record) }}" class="row g-3 mt-1">
                        @csrf @method('PATCH')
                        @include('medical-camps._fields', ['prefix' => 'r'.$record->id])
                        <div class="col-12"><button class="btn btn-sm btn-success" type="submit">Save changes</button></div>
                    </form>
                </details>
            @endif
        </article>
    @empty
        <p class="text-center text-muted py-4">No records found.</p>
    @endforelse
</main>
@endsection
