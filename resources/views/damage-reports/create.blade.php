<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="map-eyebrow">COMMUNITY REPORTING</span>
            <h1 class="h3 mb-0 mt-2">Report disaster damage</h1>
        </div>
    </x-slot>

    <div class="container-xl py-4">
        <p class="text-secondary">Share damage to a building, road, bridge, utility, or other public resource. Add a clear photo if it is safe to take one.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('damage-reports.store') }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
            @csrf
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="damage-title" class="form-label">Report title</label>
                        <input id="damage-title" name="title" class="form-control" maxlength="160" required value="{{ old('title') }}" placeholder="For example: Damaged road near the market">
                    </div>
                    <div class="col-md-4">
                        <label for="damage-type" class="form-label">Damage type</label>
                        <select id="damage-type" name="damage_type" class="form-select" required>
                            <option value="">Choose a type</option>
                            @foreach (['building' => 'Building', 'road' => 'Road', 'bridge' => 'Bridge', 'utility' => 'Utility', 'flood' => 'Flood damage', 'landslide' => 'Landslide', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('damage_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="damage-severity" class="form-label">Severity</label>
                        <select id="damage-severity" name="severity" class="form-select" required>
                            <option value="">Choose severity</option>
                            @foreach (['Low', 'Moderate', 'High', 'Critical'] as $level)
                                <option value="{{ $level }}" @selected(old('severity') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="damage-location" class="form-label">Location</label>
                        <input id="damage-location" name="location" class="form-control" maxlength="255" required value="{{ old('location') }}" placeholder="Village, ward, road, landmark, or district">
                    </div>
                    <div class="col-12">
                        <label for="damage-description" class="form-label">What happened?</label>
                        <textarea id="damage-description" name="description" class="form-control" rows="5" maxlength="5000" required placeholder="Describe what is damaged and any immediate safety concern.">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="damage-photo" class="form-label">Photo (optional)</label>
                        <input id="damage-photo" name="photo" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPEG, PNG, or WebP; maximum 5 MB. Do not put yourself in danger to take a photo.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between gap-2 p-3">
                <a href="{{ route('damage-reports.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">Submit damage report</button>
            </div>
        </form>
    </div>
</x-app-layout>
