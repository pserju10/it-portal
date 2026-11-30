<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffRequest;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class AdminStaffController extends Controller
{
    public function index(): View
    {
        return view('admin.staff.index', [
            'staff' => Staff::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $photo = $validated['photo']->store('staff', 'public');

        if (! is_string($photo) || $photo === '') {
            throw new RuntimeException('The staff photo could not be stored.');
        }

        $validated['photo'] = $photo;
        Staff::create($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Staff member added.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        if (str_starts_with($staff->photo, 'staff/') && ! Storage::disk('public')->delete($staff->photo)) {
            return redirect()
                ->route('admin.staff.index')
                ->withErrors(['photo' => 'The staff photo could not be deleted.']);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Staff member deleted.');
    }
}
