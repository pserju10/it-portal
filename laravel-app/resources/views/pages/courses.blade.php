@extends('layouts.portal')

@section('title', 'Courses | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Explore the curriculum</p>
            <h1>Information Technology Courses</h1>
            <p>Review course descriptions, credit values, and prerequisites as you plan your programme.</p>
        </div>

        @if ($courses->isEmpty())
            <div class="empty-state">
                <h2>No courses available</h2>
                <p>Please check back later or contact the department for programme information.</p>
            </div>
        @else
            <div class="course-grid">
                @foreach ($courses as $course)
                    <article class="course-card">
                        <div class="course-meta">
                            <span class="course-code">{{ $course->code }}</span>
                            <span>{{ $course->credits }} credits</span>
                        </div>
                        <h2>{{ $course->name }}</h2>
                        <p class="course-description">{{ $course->description }}</p>
                        <p class="course-prerequisite">
                            <strong>Prerequisite</strong>
                            <span>{{ $course->prerequisites ?: 'None' }}</span>
                        </p>
                        <a class="course-detail-link" href="{{ route('courses.show', $course) }}">
                            Course details <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
