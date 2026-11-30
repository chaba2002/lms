<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateCommission extends Model
{
    protected $guarded = [];

    protected $casts = ['available_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function affiliate() { return $this->belongsTo(User::class, 'affiliate_id'); }
}