@extends('layouts.portal')

@section('title', $course->code . ' | UCC IT Courses')

@section('content')
    <section class="page-container page-section">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ route('courses.index') }}">Courses</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $course->code }}</span>
        </nav>

        <article class="course-detail-card">
            <p class="eyebrow eyebrow-dark">{{ $course->code }} &middot; {{ $course->credits }} credits</p>
            <h1>{{ $course->name }}</h1>
            <p class="course-detail-description">{{ $course->description }}</p>
            <dl class="course-facts">
                <div>
                    <dt>Course code</dt>
                    <dd>{{ $course->code }}</dd>
                </div>
                <div>
                    <dt>Credits</dt>
                    <dd>{{ $course->credits }}</dd>
                </div>
                <div>
                    <dt>Prerequisites</dt>
                    <dd>{{ $course->prerequisites ?: 'None' }}</dd>
                </div>
            </dl>
            <a class="button button-primary" href="{{ route('courses.index') }}">Back to all courses</a>
        </article>
    </section>
@endsection
