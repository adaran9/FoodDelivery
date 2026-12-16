<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    /**
     * Atributele care pot fi completate în masă (mass-assignable).
     */
    protected $fillable = [
        'menu_name',
        'client_id',
        'image',
    ];

    /**
     * Relația cu modelul Client (presupunem că fiecare meniu aparține unui client).
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
