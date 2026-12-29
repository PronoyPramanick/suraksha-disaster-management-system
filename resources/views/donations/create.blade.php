<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="map-eyebrow">COMMUNITY SUPPORT</span>
            <h1 class="h3 mb-0 mt-2">Offer a donation</h1>
        </div>
    </x-slot>

    <div class="container-xl py-4">
        <p class="text-secondary">Submit a cash or item donation offer for review by an administrator or volunteer. This form records an offer; it does not collect or transfer money.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('donations.store') }}" class="card border-0 shadow-sm">
            @csrf
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Donor details</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="donor-type" class="form-label">Donor type</label>
                        <select id="donor-type" name="donor_type" class="form-select" required>
                            <option value="individual" @selected(old('donor_type', 'individual') === 'individual')>Individual</option>
                            <option value="business" @selected(old('donor_type') === 'business')>Business</option>
                            <option value="organization" @selected(old('donor_type') === 'organization')>Organization</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="donor-name" class="form-label">Donor name</label>
                        <input id="donor-name" name="donor_name" class="form-control" maxlength="160" required value="{{ old('donor_name', auth()->user()->name) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="donor-email" class="form-label">Email</label>
                        <input id="donor-email" name="donor_email" type="email" class="form-control" maxlength="255" value="{{ old('donor_email', auth()->user()->email) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="donor-phone" class="form-label">Phone</label>
                        <input id="donor-phone" name="donor_phone" type="tel" class="form-control" maxlength="30" value="{{ old('donor_phone', auth()->user()->phone) }}">
                        <div class="form-text">Provide an email address or phone number so the team can contact you.</div>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h5 mb-3">Donation offer</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="donation-type" class="form-label">Donation type</label>
                        <select id="donation-type" name="donation_type" class="form-select" required>
                            <option value="money" @selected(old('donation_type', 'money') === 'money')>Money</option>
                            <option value="items" @selected(old('donation_type') === 'items')>Items or supplies</option>
                            <option value="mixed" @selected(old('donation_type') === 'mixed')>Money and items</option>
                        </select>
                    </div>
                    <div class="col-md-6" id="donation-amount-field">
                        <label for="donation-amount" class="form-label">Amount (BDT)</label>
                        <input id="donation-amount" name="amount" type="number" class="form-control" min="0.01" max="9999999999.99" step="0.01" value="{{ old('amount') }}">
                    </div>
                    <div class="col-12" id="donation-items-field">
                        <label for="donation-items" class="form-label">Items and quantities</label>
                        <textarea id="donation-items" name="items_description" class="form-control" rows="4" maxlength="5000" placeholder="For example: 20 family food packs, 50 blankets">{{ old('items_description') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between gap-2 p-3">
                <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">Submit donation offer</button>
            </div>
        </form>
    </div>
</x-app-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const type = document.getElementById('donation-type');
        const amountField = document.getElementById('donation-amount-field');
        const amount = document.getElementById('donation-amount');
        const itemsField = document.getElementById('donation-items-field');
        const items = document.getElementById('donation-items');

        const updateDonationFields = () => {
            const moneyRequired = ['money', 'mixed'].includes(type.value);
            const itemsRequired = ['items', 'mixed'].includes(type.value);
            amountField.classList.toggle('d-none', !moneyRequired);
            itemsField.classList.toggle('d-none', !itemsRequired);
            amount.required = moneyRequired;
            items.required = itemsRequired;
        };

        type.addEventListener('change', updateDonationFields);
        updateDonationFields();
    });
</script>
@endpush
