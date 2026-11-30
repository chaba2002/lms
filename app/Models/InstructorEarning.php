<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorEarning extends Model
{
    protected $guarded = [];

    public function order()
     { 
        return $this->belongsTo(Order::class);
     }
    
         public function course() 
        { 
        return $this->belongsTo(Course::class); 
        }
   
        public function instructor() 
         {
         return $this->belongsTo(User::class, 'instructor_id');
          }
}