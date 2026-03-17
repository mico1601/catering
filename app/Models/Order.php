<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   
    protected $fillable = [
        'user_id', 
        'total_price', 
        'payment_method', 
        'status', 
        'payment_proof'
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
