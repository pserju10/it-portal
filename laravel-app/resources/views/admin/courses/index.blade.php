@extends('layouts.portal')

@section('title', 'Manage Courses | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="admin-page-heading">
            <div class="page-intro">
                <p class="eyebrow eyebrow-dark">Staff workspace</p>
                <h1>Manage Courses</h1>
                <p>Create, edit, or remove course catalogue entries.</p>
            </div>
            <a class="button button-primary" href="{{ route('admin.courses.create') }}">Add course</a>
        </div>

        @if (session('status'))
            <div class="success-message" role="status">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Code</th>
                        <th scope="col">Name</th>
                        <th scope="col">Credits</th>
                        <th scope="col">Prerequisites</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td data-label="Code">{{ $course->code }}</td>
                            <td data-label="Name">{{ $course->name }}</td>
                            <td data-label="Credits">{{ $course->credits }}</td>
                            <td data-label="Prerequisites">{{ $course->prerequisites ?: 'None' }}</td>
                            <td data-label="Actions" class="admin-actions">
                                <a class="table-action" href="{{ route('admin.courses.edit', $course) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="table-action table-action-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="table-empty">No courses have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
