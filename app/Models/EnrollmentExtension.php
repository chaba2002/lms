<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentExtension extends Model
{
    protected $guarded = [];

    protected $casts = ['old_expires_at' => 'datetime', 'new_expires_at' => 'datetime'];
}