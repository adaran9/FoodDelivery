<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    /**
     * Atributele care pot fi completate în masă (mass-assignable).
     */
    protected $fillable = [
        'client_id',
        'gallery_img',
    ];

    /**
     * Relația cu clientul care a încărcat imaginile în galerie.
     */
//    public function client(): BelongsTo
//    {
//        return $this->belongsTo(User::class, 'client_id');
//    }
}
