<x-guest-layout>
    <main class="container py-5" style="max-width: 820px">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-lg-5">
                <span class="map-eyebrow">SURAKSHA · VOLUNTEER NETWORK</span>
                <h1 class="h2 mt-2">Apply to become a volunteer</h1>
                <p class="text-secondary">Submit your details for administrator review. If approved, we will email your Volunteer ID. You can then create a Volunteer account with that ID.</p>

                @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

                <form method="POST" action="{{ route('volunteers.public.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name"></div>
                    <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"></div>
                    <div class="col-md-6"><label class="form-label" for="phone">Mobile number</label><input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel"></div>
                    <div class="col-md-6"><label class="form-label" for="blood_group">Blood group</label><select class="form-select" id="blood_group" name="blood_group" required><option value="" disabled @selected(!old('blood_group'))>Select blood group</option>@foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'] as $group)<option value="{{ $group }}" @selected(old('blood_group') === $group)>{{ $group }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="2" maxlength="1000" required>{{ old('address') }}</textarea></div>
                    <div class="col-12"><label class="form-label" for="skills">Skills</label><textarea class="form-control" id="skills" name="skills" rows="3" maxlength="2000" placeholder="First aid, logistics, driving, communications" required>{{ old('skills') }}</textarea></div>
                    <div class="col-12"><label class="form-label" for="availability">Availability</label><input class="form-control" id="availability" name="availability" value="{{ old('availability') }}" maxlength="255" required placeholder="Days, hours, or emergency availability"></div>
                    <div class="col-12"><label class="form-label" for="experience">Relevant experience (optional)</label><textarea class="form-control" id="experience" name="experience" rows="3" maxlength="2000">{{ old('experience') }}</textarea></div>
                    <div class="col-12 d-flex flex-wrap gap-3 align-items-center"><button class="btn btn-success px-4" type="submit">Submit application</button><a href="{{ route('login', ['type' => 'volunteer']) }}">Volunteer login</a></div>
                </form>
            </div>
        </div>
    </main>
</x-guest-layout>
