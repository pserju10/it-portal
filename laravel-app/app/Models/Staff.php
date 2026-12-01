<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Staff extends Model
{
    public $timestamps = false;

    protected $table = 'staff';

    protected $fillable = [
        'name',
        'position',
        'phone',
        'email',
        'photo',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if (str_starts_with($this->photo, 'staff/') &&
            Storage::disk('public')->exists($this->photo)) {
            return Storage::disk('public')->url($this->photo);
        }

        if (is_string($this->photo) && $this->photo !== '' && file_exists(public_path($this->photo))) {
            return asset($this->photo);
        }

        return asset('images/staff/avery-brooks.svg');
    }
}
