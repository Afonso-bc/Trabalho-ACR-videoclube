<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
     protected $fillable = ['id', 'uti_id', 'filme_id', 'data'];
    use HasFactory;

    use HasFactory;
     /**
    * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uti_id', 'id');
    }

     /**
    * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
    public function filme(): BelongsTo
    {
        return $this->belongsTo(Filme::class, 'filme_id', 'id');
    }
}
