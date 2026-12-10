<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
//    protected $fillable = [
//        'user_id',
//        'name',
//        'email',
//        'phone',
//        'address',
//        'payment_type',
//        'payment_method',
//        'currency',
//        'amount',
//        'total_amount',
//        'invoice_no',
//        'order_date',
//        'order_month',
//        'order_year',
//        'status', // Adăugat pentru a permite mass assignment
//    ];

    use HasFactory;
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function OrderItem(){
        return $this->hasMany(OrderItem::class, 'order_id','id');
    }
}
