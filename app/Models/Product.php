<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    /**
     * Atributele care pot fi completate în masă (mass-assignable).
     */
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'city_id',
        'menu_id',
        'code',
        'qty',
        'size',
        'price',
        'discount_price',
        'client_id',
        'most_populer',
        'best_seller',
        'status',
        'image',
    ];

    /**
     * Relația cu categoria produsului.
     */
//    public function category(): BelongsTo
//    {
//        return $this->belongsTo(Category::class, 'category_id');
//    }

    /**
     * Relația cu orașul în care produsul este disponibil.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /**
     * Relația cu meniul căruia îi aparține produsul.
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    /**
     * Relația cu clientul care a creat produsul.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
