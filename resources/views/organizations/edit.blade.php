@extends('layouts.app')
@section('content')
<main class="container-xl py-4"><div class="mb-4"><a href="{{ route('admin.organizations.index') }}" class="text-success">← Organization review</a><h1 class="h3 mt-3">Edit organization</h1></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('admin.organizations.update', $organization) }}" class="row g-3">@csrf @method('PUT')@include('organizations._form', ['types' => \App\Models\Organization::TYPES, 'assistanceTypes' => \App\Models\Organization::ASSISTANCE_TYPES])<div class="col-12"><button class="btn btn-success">Save changes</button></div></form></main>
@endsection
