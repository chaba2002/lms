<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $guarded = [];

    protected $casts = ['actioned_at' => 'datetime'];

    public function instructor() { return $this->belongsTo(User::class, 'instructor_id'); }
    public function earnings() { return $this->hasMany(InstructorEarning::class); }
}