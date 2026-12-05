<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filme extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uti_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function formato(): BelongsTo
    {
        return $this->belongsTo(formato::class, 'for_id', 'id');
    }

/**
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function venda(): HasMany
{
    return $this->hasMany(Sale::class, 'ven_id', 'id');
}

}
