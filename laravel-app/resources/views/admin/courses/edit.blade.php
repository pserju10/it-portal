@extends('layouts.portal')

@section('title', 'Edit Course | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Staff workspace</p>
            <h1>Edit {{ $course->code }}</h1>
            <p>Update the course catalogue information.</p>
        </div>

        <div class="admin-form-card">
            @include('admin.courses._form', ['course' => $course])
        </div>
    </section>
@endsection
