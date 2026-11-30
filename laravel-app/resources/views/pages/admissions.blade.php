@extends('layouts.portal')

@section('title', 'Admissions | UCC IT')

@section('content')
    <section class="page-container page-section">
        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Take the next step</p>
            <h1>Admissions</h1>
            <p>Start planning your path into an undergraduate programme at the University of the Commonwealth Caribbean.</p>
        </div>

        <div class="admissions-layout">
            <article class="content-card admissions-main">
                <h2>Undergraduate entry requirements</h2>
                <p>Published requirements for Jamaican applicants generally include:</p>
                <ul class="check-list">
                    <li>Five GCE or CSEC subjects, including English Language and Mathematics, at the required grades.</li>
                    <li>Applicants with four CSEC subjects may be able to apply while completing outstanding subjects or approved replacement courses.</li>
                    <li>Mature-entry applicants are generally at least 25 years old and have five or more years of work experience; supporting documents may be required.</li>
                </ul>
                <p class="fine-print">
                    Requirements can vary by programme and may change. Confirm the current criteria with UCC before applying.
                </p>
                <div class="hero-actions">
                    <a class="button button-primary" href="https://ucc.edu.jm/programmes/undergraduate/requirements" target="_blank" rel="noopener noreferrer">
                        Review current requirements
                    </a>
                    <a class="button button-secondary" href="https://ucc.edu.jm/apply/undergraduate" target="_blank" rel="noopener noreferrer">
                        Apply to UCC
                    </a>
                </div>
            </article>
            <aside class="admissions-aside">
                <p class="eyebrow">Need guidance?</p>
                <h2>Talk to the department</h2>
                <p>For questions about IT courses or programme planning, contact the Head of Department.</p>
                <a class="text-link text-link-light" href="{{ route('contact.create') }}">Contact the HOD <span aria-hidden="true">&rarr;</span></a>
            </aside>
        </div>
    </section>
@endsection
