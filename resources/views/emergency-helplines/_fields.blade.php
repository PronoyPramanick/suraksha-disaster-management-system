@php
    $value = fn ($key, $default = '') => old($key, $helpline?->$key ?? $default);
@endphp
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-organization">Organization name</label>
    <input class="form-control" id="{{ $prefix }}-organization" name="organization_name" maxlength="255" required value="{{ $value('organization_name') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-service">Service type</label>
    <input class="form-control" id="{{ $prefix }}-service" name="service_type" maxlength="120" required placeholder="Police, fire service, ambulance" value="{{ $value('service_type') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-phone">Phone number</label>
    <input class="form-control" id="{{ $prefix }}-phone" name="phone_number" maxlength="100" required value="{{ $value('phone_number') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-address">Address or coverage area</label>
    <input class="form-control" id="{{ $prefix }}-address" name="address" maxlength="500" required value="{{ $value('address') }}">
</div>
<div class="col-12">
    <label class="form-label" for="{{ $prefix }}-description">Additional information</label>
    <textarea class="form-control" id="{{ $prefix }}-description" name="description" rows="2" maxlength="2000">{{ $value('description') }}</textarea>
</div>
<div class="col-md-8">
    <label class="form-label" for="{{ $prefix }}-source">Official source URL (optional)</label>
    <input class="form-control" id="{{ $prefix }}-source" name="source_url" type="url" maxlength="2048" value="{{ $value('source_url') }}">
</div>
<div class="col-md-2">
    <label class="form-label" for="{{ $prefix }}-order">Display order</label>
    <input class="form-control" id="{{ $prefix }}-order" name="sort_order" type="number" min="0" max="65535" required value="{{ $value('sort_order', 0) }}">
</div>
<div class="col-md-2 d-flex align-items-end">
    <label class="form-check mb-2">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $helpline?->is_active ?? true))>
        <span class="form-check-label">Visible publicly</span>
    </label>
</div>
