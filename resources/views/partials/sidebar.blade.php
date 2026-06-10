<div class="sidebar py-3 px-2 rounded-3">
    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('challenges.*') ? 'active' : '' }}" href="{{ route('challenges.index') }}">
                <i class="bi bi-puzzle"></i> Challenges
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}">
                <i class="bi bi-ticket-detailed"></i> HelpDesk
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">
                <i class="bi bi-person"></i> My Profile
            </a>
        </li>
        @if(auth()->user()->hasRole('admin'))
        <li><hr class="border-secondary my-1"></li>
        <li class="nav-item">
            <a class="nav-link text-warning {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-gear-fill"></i> Admin
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="{{ route('admin.reset') }}">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Lab
            </a>
        </li>
        @endif
    </ul>
</div>
