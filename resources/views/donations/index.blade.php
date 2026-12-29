<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="map-eyebrow">COMMUNITY SUPPORT</span>
                <h1 class="h3 mb-0 mt-2">{{ in_array($role, ['admin', 'volunteer'], true) ? 'Donation review' : 'My donations' }}</h1>
            </div>
            @if ($role === 'citizen')
                <a href="{{ route('donations.create') }}" class="btn btn-success">Offer a donation</a>
            @endif
        </div>
    </x-slot>

    <div class="container-xl py-4">
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        @if ($role === 'admin' || $role === 'volunteer')
            <p class="text-secondary mb-4">Review citizen donation offers. Approve or reject each offer, then track receipt and distribution for approved donations.</p>
        @else
            <p class="text-secondary mb-4">Track your donation offers and their review and distribution status.</p>
        @endif

        @forelse ($donations as $donation)
            <article class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <span class="badge {{ ['pending' => 'text-bg-warning', 'approved' => 'text-bg-success', 'rejected' => 'text-bg-danger'][$donation->status] ?? 'text-bg-secondary' }}">{{ ucfirst($donation->status) }}</span>
                            <span class="badge text-bg-light border text-dark">{{ ucfirst($donation->donor_type) }}</span>
                            <span class="badge text-bg-light border text-dark">{{ ['money' => 'Money', 'items' => 'Items', 'mixed' => 'Money and items'][$donation->donation_type] ?? ucfirst($donation->donation_type) }}</span>
                            <h2 class="h5 mt-2 mb-1">Donation #{{ $donation->id }} · {{ $donation->donor_name }}</h2>
                            <p class="small text-secondary mb-0">Offered {{ $donation->donation_date->format('M j, Y') }}</p>
                        </div>
                        @if ($donation->amount)
                            <div class="text-nowrap fs-5 fw-semibold">BDT {{ number_format((float) $donation->amount, 2) }}</div>
                        @endif
                    </div>

                    @if ($donation->items_description)
                        <div class="rounded-3 bg-light p-3 mb-3">
                            <div class="small text-uppercase text-secondary fw-semibold mb-1">Items offered</div>
                            <p class="mb-0" style="white-space: pre-wrap">{{ $donation->items_description }}</p>
                        </div>
                    @endif

                    @if (in_array($role, ['admin', 'volunteer'], true))
                        <div class="row g-3 small mb-3">
                            <div class="col-sm-4"><span class="text-secondary">Donor type</span><div class="fw-semibold">{{ ucfirst($donation->donor_type) }}</div></div>
                            <div class="col-sm-4"><span class="text-secondary">Email</span><div>@if($donation->donor_email)<a href="mailto:{{ $donation->donor_email }}">{{ $donation->donor_email }}</a>@else — @endif</div></div>
                            <div class="col-sm-4"><span class="text-secondary">Phone</span><div>@if($donation->donor_phone)<a href="tel:{{ preg_replace('/[^0-9+*#]/', '', $donation->donor_phone) }}">{{ $donation->donor_phone }}</a>@else — @endif</div></div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="small text-secondary">Distribution:</span>
                        <span class="badge {{ ['not_received' => 'text-bg-secondary', 'received' => 'text-bg-primary', 'distributed' => 'text-bg-success'][$donation->distribution_status] ?? 'text-bg-secondary' }}">{{ ['not_received' => 'Not received', 'received' => 'Received', 'distributed' => 'Distributed'][$donation->distribution_status] ?? ucfirst($donation->distribution_status) }}</span>
                        @if ($donation->reviewer)
                            <span class="small text-secondary">Reviewed by {{ $donation->reviewer->name }}@if($donation->reviewed_at), {{ $donation->reviewed_at->format('M j, Y g:i A') }}@endif</span>
                        @endif
                    </div>
                    @if ($donation->reviewer_note)
                        <p class="small text-secondary mb-3"><strong>Review note:</strong> {{ $donation->reviewer_note }}</p>
                    @endif

                    @if (in_array($role, ['admin', 'volunteer'], true))
                        <details class="border-top pt-3">
                            <summary class="small fw-semibold">Review or update distribution</summary>
                            <form method="POST" action="{{ route('donations.review', $donation) }}" class="row g-3 mt-1">
                                @csrf @method('PATCH')
                                <div class="col-md-4">
                                    <label class="form-label" for="donation-{{ $donation->id }}-status">Review decision</label>
                                    <select class="form-select" id="donation-{{ $donation->id }}-status" name="status" required>
                                        <option value="pending" @selected($donation->status === 'pending')>Pending</option>
                                        <option value="approved" @selected($donation->status === 'approved')>Approve</option>
                                        <option value="rejected" @selected($donation->status === 'rejected')>Reject</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="donation-{{ $donation->id }}-distribution">Distribution status</label>
                                    <select class="form-select" id="donation-{{ $donation->id }}-distribution" name="distribution_status" required>
                                        <option value="not_received" @selected($donation->distribution_status === 'not_received')>Not received</option>
                                        <option value="received" @selected($donation->distribution_status === 'received')>Received</option>
                                        <option value="distributed" @selected($donation->distribution_status === 'distributed')>Distributed</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="donation-{{ $donation->id }}-note">Note for donor (optional)</label>
                                    <input class="form-control" id="donation-{{ $donation->id }}-note" name="reviewer_note" maxlength="2000" value="{{ old('reviewer_note') }}">
                                </div>
                                <div class="col-12"><button type="submit" class="btn btn-sm btn-dark">Save review</button></div>
                            </form>
                        </details>
                    @endif
                </div>
            </article>
        @empty
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5 text-center">
                    <h2 class="h5">{{ in_array($role, ['admin', 'volunteer'], true) ? 'No donation offers to review' : 'No donation offers yet' }}</h2>
                    <p class="text-secondary mb-4">{{ in_array($role, ['admin', 'volunteer'], true) ? 'New citizen offers will appear here.' : 'Your donation offers will appear here so you can follow their status.' }}</p>
                    @if ($role === 'citizen')<a href="{{ route('donations.create') }}" class="btn btn-success">Offer a donation</a>@endif
                </div>
            </div>
        @endforelse

        @if ($donations->hasPages())<div class="mt-3">{{ $donations->links('pagination::bootstrap-5') }}</div>@endif
    </div>
</x-app-layout>
