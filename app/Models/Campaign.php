<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara mass-assignment [cite: 85]
    protected $fillable = ['name', 'image_path', 'description', 'status'];
}