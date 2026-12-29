@php
    // Only refill the form that was actually submitted.
    $submitted = old('form') === $prefix;
    $value = fn ($key) => $submitted ? old($key) : $record?->$key;
@endphp
<input type="hidden" name="form" value="{{ $prefix }}">
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-name">Camp name</label>
    <input class="form-control" id="{{ $prefix }}-name" name="name" maxlength="255" required type="text" value="{{ $value('name') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-location">Location</label>
    <input class="form-control" id="{{ $prefix }}-location" name="location" maxlength="500" required type="text" value="{{ $value('location') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-operating_hours">Operating hours</label>
    <input class="form-control" id="{{ $prefix }}-operating_hours" name="operating_hours" maxlength="150" required type="text" value="{{ $value('operating_hours') }}">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-contact_phone">Contact phone</label>
    <input class="form-control" id="{{ $prefix }}-contact_phone" name="contact_phone" maxlength="30" required type="text" value="{{ $value('contact_phone') }}">
</div>
<div class="col-md-12">
    <label class="form-label" for="{{ $prefix }}-services">Available services</label>
    <textarea class="form-control" id="{{ $prefix }}-services" name="services" maxlength="1000" required rows="3">{{ $value('services') }}</textarea>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}-provider">Healthcare provider</label>
    <input class="form-control" id="{{ $prefix }}-provider" name="provider" maxlength="255" required type="text" value="{{ $value('provider') }}">
</div>
