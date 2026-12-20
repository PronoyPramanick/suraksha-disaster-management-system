@php
    $fieldValue = fn ($key, $default = '') => old($key, $shelter?->$key ?? $default);
    $facilityLabels = ['drinking_water' => 'Drinking water', 'electricity' => 'Electricity', 'sanitation' => 'Sanitation', 'first_aid' => 'First aid', 'medical_support' => 'Medical support', 'accessibility' => 'Accessibility'];
@endphp
<div class="col-md-6"><label class="form-label" for="{{ $prefix }}-name">Shelter name</label><input class="form-control" id="{{ $prefix }}-name" name="name" maxlength="255" required value="{{ $fieldValue('name') }}"></div>
<div class="col-md-6"><label class="form-label" for="{{ $prefix }}-type">Shelter type</label><input class="form-control" id="{{ $prefix }}-type" name="type" maxlength="100" required placeholder="Cyclone shelter" value="{{ $fieldValue('type') }}"></div>
<div class="col-md-4"><label class="form-label" for="{{ $prefix }}-district">District</label><input class="form-control" id="{{ $prefix }}-district" name="district" maxlength="100" required value="{{ $fieldValue('district') }}"></div>
<div class="col-md-4"><label class="form-label" for="{{ $prefix }}-area">Area / Upazila</label><input class="form-control" id="{{ $prefix }}-area" name="area" maxlength="150" required value="{{ $fieldValue('area') }}"></div>
<div class="col-md-4"><label class="form-label" for="{{ $prefix }}-address">Address</label><input class="form-control" id="{{ $prefix }}-address" name="address" maxlength="500" required value="{{ $fieldValue('address') }}"></div>
<div class="col-md-6"><label class="form-label" for="{{ $prefix }}-latitude">Latitude (optional)</label><input class="form-control" id="{{ $prefix }}-latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ $fieldValue('latitude') }}"></div>
<div class="col-md-6"><label class="form-label" for="{{ $prefix }}-longitude">Longitude (optional)</label><input class="form-control" id="{{ $prefix }}-longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ $fieldValue('longitude') }}"></div>
<fieldset class="col-12"><legend class="fs-6">Available facilities</legend><div class="d-flex flex-wrap gap-3">
@foreach($facilityLabels as $key => $label)
    <label class="form-check"><input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked((bool) old($key, $shelter?->$key ?? false))><span class="form-check-label">{{ $label }}</span></label>
@endforeach
</div></fieldset>
