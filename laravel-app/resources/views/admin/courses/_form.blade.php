<form
    method="POST"
    action="{{ isset($course) ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
    class="admin-form"
>
    @csrf
    @if (isset($course))
        @method('PUT')
    @endif

    <div class="form-field">
        <label for="code">Course code</label>
        <input id="code" name="code" type="text" maxlength="6" pattern="[A-Za-z]{3}[0-9]{3}" value="{{ old('code', $course->code ?? '') }}" required>
        @error('code') <p class="field-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $course->name ?? '') }}" required>
        @error('name') <p class="field-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label for="credits">Credits</label>
        <input id="credits" name="credits" type="number" min="1" max="4" step="1" value="{{ old('credits', $course->credits ?? 3) }}" required>
        @error('credits') <p class="field-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label for="prerequisites">Prerequisites (optional)</label>
        <input id="prerequisites" name="prerequisites" type="text" maxlength="255" value="{{ old('prerequisites', $course->prerequisites ?? '') }}">
        @error('prerequisites') <p class="field-error" role="alert">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $course->description ?? '') }}</textarea>
        @error('description') <p class="field-error" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ isset($course) ? 'Save changes' : 'Add course' }}</button>
        <a class="button button-secondary" href="{{ route('admin.courses.index') }}">Cancel</a>
    </div>
</form>
