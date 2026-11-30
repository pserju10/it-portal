@extends('layouts.portal')

@section('title', 'Add Course | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Staff workspace</p>
            <h1>Add Course</h1>
            <p>Course codes must contain three letters followed by three digits.</p>
        </div>

        <div class="admin-form-card">
            @include('admin.courses._form')
        </div>
    </section>
@endsection
