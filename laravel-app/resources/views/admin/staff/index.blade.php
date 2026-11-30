@extends('layouts.portal')

@section('title', 'Manage Staff | UCC IT')

@section('content')
    <section class="page-container page-section admin-section">
        @include('layouts.partials.admin-nav')

        <div class="page-intro">
            <p class="eyebrow eyebrow-dark">Staff workspace</p>
            <h1>Manage Staff</h1>
            <p>Add a staff directory profile with a JPG or PNG photo, or remove an existing profile.</p>
        </div>

        @if (session('status'))
            <div class="success-message" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->has('photo'))
            <div class="field-error admin-error" role="alert">{{ $errors->first('photo') }}</div>
        @endif

        <div class="admin-form-card staff-form-card">
            <form method="POST" action="{{ route('admin.staff.store') }}" enctype="multipart/form-data" class="admin-form">
                @csrf
                <div class="admin-form-grid">
                    <div class="form-field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" required>
                        @error('name') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="position">Position</label>
                        <input id="position" name="position" type="text" maxlength="100" value="{{ old('position') }}" required>
                        @error('position') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="phone">Telephone</label>
                        <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone') }}" required>
                        @error('phone') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" maxlength="120" value="{{ old('email') }}" required>
                        @error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-field form-field-wide">
                        <label for="photo">Photo (JPG or PNG, maximum 2 MB)</label>
                        <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                        @error('photo') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button class="button button-primary" type="submit">Add staff member</button>
            </form>
        </div>

        <h2 class="admin-subheading">Directory members</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Photo</th>
                        <th scope="col">Name</th>
                        <th scope="col">Position</th>
                        <th scope="col">Telephone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staff as $person)
                        <tr>
                            <td data-label="Photo"><img class="admin-staff-photo" src="{{ $person->photo_url }}" alt=""></td>
                            <td data-label="Name">{{ $person->name }}</td>
                            <td data-label="Position">{{ $person->position }}</td>
                            <td data-label="Telephone">{{ $person->phone }}</td>
                            <td data-label="Email">{{ $person->email }}</td>
                            <td data-label="Action">
                                <form method="POST" action="{{ route('admin.staff.destroy', $person) }}" onsubmit="return confirm('Delete this staff member and their photo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="table-action table-action-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="table-empty">No staff members have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
