<header class="portal-header">
    <div class="header-main page-container">
        <a class="brand" href="{{ route('home') }}" aria-label="UCC IT Department home">
            <span class="brand-mark" aria-hidden="true">UCC</span>
            <span class="brand-copy">
                <strong>Department of Information Technology</strong>
                <span>University of the Commonwealth Caribbean</span>
            </span>
        </a>

        <div class="header-actions">
            @auth
                @if (auth()->user()->is_staff)
                    <a class="header-action" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <a class="header-action" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="header-action" type="submit">Sign out</button>
                </form>
            @else
                <a class="header-action" href="{{ route('login') }}">Staff sign in</a>
            @endauth
        </div>
    </div>

    <div class="navigation-band">
        <div class="page-container">
            <div class="nav-menu">
                <input class="nav-toggle" type="checkbox" id="portal-nav-toggle" aria-controls="primary-navigation">
                <label class="nav-toggle-label" for="portal-nav-toggle">
                    <span>Explore the department</span>
                    <svg aria-hidden="true" viewBox="0 0 20 20">
                        <path d="m5 7 5 5 5-5" />
                    </svg>
                </label>
                <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
                    <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                    <a href="{{ route('staff.index') }}" @if (request()->routeIs('staff.*')) aria-current="page" @endif>Faculty/Staff Directory</a>
                    <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
                    <a href="{{ route('admissions') }}" @if (request()->routeIs('admissions')) aria-current="page" @endif>Admissions</a>
                    <a href="{{ route('social') }}" @if (request()->routeIs('social')) aria-current="page" @endif>Social Media</a>
                    <a href="{{ route('contact.create') }}" @if (request()->routeIs('contact.*')) aria-current="page" @endif>Contact the HOD</a>
                </nav>
            </div>
        </div>
    </div>
</header>
