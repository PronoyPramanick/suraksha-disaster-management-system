@extends('layouts.app')
@section('content')
<main class="container-xl py-4"><div class="mb-4"><a href="{{ route('organizations.index') }}" class="text-success">← Organization directory</a><h1 class="h3 mt-3">Submit an organization</h1><p class="text-muted">Organization profiles are reviewed before appearing publicly.</p></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('organizations.store') }}" class="row g-3">@csrf@include('organizations._form', ['types' => \App\Models\Organization::TYPES, 'assistanceTypes' => \App\Models\Organization::ASSISTANCE_TYPES])<div class="col-12"><button class="btn btn-success">Submit organization</button></div></form></main>
@endsection
