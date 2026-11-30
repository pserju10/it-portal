<nav class="admin-nav" aria-label="Administration">
    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Overview</a>
    <a href="{{ route('admin.courses.index') }}" @if (request()->routeIs('admin.courses.*')) aria-current="page" @endif>Courses</a>
    <a href="{{ route('admin.staff.index') }}" @if (request()->routeIs('admin.staff.*')) aria-current="page" @endif>Staff</a>
    <a href="{{ route('admin.messages.index') }}" @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif>Messages</a>
</nav>
