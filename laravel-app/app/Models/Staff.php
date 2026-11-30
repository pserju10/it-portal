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
        return str_starts_with($this->photo, 'staff/')
            ? Storage::disk('public')->url($this->photo)
            : asset($this->photo);
    }
}
