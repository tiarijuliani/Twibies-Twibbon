<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TwibbonLog extends Model
{
    protected $fillable = [
        'frame_id',
        'image_path',
        'ip_address',
        'user_agent'
    ];

    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }
}


