<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm" x-data="{ open: false, accountOpen: false }">
    <div class="container-fluid container-xl">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <x-application-logo class="brand-logo" />
            <span class="fw-bold text-success">SURAKSHA</span>
        </a>

        <button class="navbar-toggler" type="button" aria-label="Toggle navigation" x-on:click="open = !open" x-bind:aria-expanded="open.toString()">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" x-bind:class="{ 'show': open }">
            <div class="navbar-nav me-auto mb-2 mb-lg-0">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                <x-nav-link :href="route('affected-areas.index')" :active="request()->routeIs('affected-areas.*')">Affected Areas</x-nav-link>
                <x-nav-link :href="route('shelters.index')" :active="request()->routeIs('shelters.*')">Shelters</x-nav-link>
                <x-nav-link :href="route('organizations.index')" :active="request()->routeIs('organizations.*')">Organizations</x-nav-link>
                <x-nav-link :href="route('emergency-helplines.index')" :active="request()->routeIs('emergency-helplines.*')">Emergency Helplines</x-nav-link>
                <x-nav-link :href="route('safety-guidelines.index')" :active="request()->routeIs('safety-guidelines.*')">Safety Guide</x-nav-link>
                @if (auth()->user()->role === 'admin')
                    <x-nav-link :href="route('admin.panel')" :active="request()->routeIs('admin.panel')">Admin Panel</x-nav-link>
                    <x-nav-link :href="route('admin.organizations.index')" :active="request()->routeIs('admin.organizations.*')">Review Organizations</x-nav-link>
                @endif
                <x-nav-link :href="route('alerts.index')" :active="request()->routeIs('alerts.*')">
                    {{ auth()->user()->role === 'admin' ? __('Disaster News & Alerts') : __('View Disaster News & Alerts') }}
                </x-nav-link>
                <x-nav-link :href="route('missing-persons.index')" :active="request()->routeIs('missing-persons.*')">Missing Persons</x-nav-link>
                <x-nav-link :href="route(in_array(auth()->user()->role, ['admin', 'volunteer'], true) ? 'volunteers.index' : 'volunteers.create')" :active="request()->routeIs('volunteers.*')">Volunteers</x-nav-link>
                @if (in_array(auth()->user()->role, ['admin', 'volunteer'], true))
                    <x-nav-link :href="route('volunteer-tasks.index')" :active="request()->routeIs('volunteer-tasks.*')">{{ auth()->user()->role === 'admin' ? 'Volunteer Tasks' : 'My Tasks' }}</x-nav-link>
                @endif
                <x-nav-link :href="route('rescue-requests.index')" :active="request()->routeIs('rescue-requests.*')">
                    {{ auth()->user()->role === 'admin' ? __('Rescue Requests') : (auth()->user()->role === 'volunteer' ? __('Citizen Requests') : __('My Rescue Requests')) }}
                </x-nav-link>
                <x-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.*')">
                    {{ auth()->user()->role === 'admin' || auth()->user()->role === 'volunteer' ? __('Donation Review') : __('My Donations') }}
                </x-nav-link>
                <x-nav-link :href="route('damage-reports.index')" :active="request()->routeIs('damage-reports.*')">
                    {{ in_array(auth()->user()->role, ['admin', 'volunteer'], true) ? __('Damage Reports') : __('My Damage Reports') }}
                </x-nav-link>
            </div>

            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" x-on:click="accountOpen = !accountOpen" x-bind:aria-expanded="accountOpen.toString()">
                    {{ Auth::user()->name }}
                </button>
                <div class="dropdown-menu dropdown-menu-end" x-bind:class="{ 'show': accountOpen }" x-cloak>
                    <div class="px-3 py-2">
                        <div class="fw-semibold">{{ Auth::user()->name }}</div>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
