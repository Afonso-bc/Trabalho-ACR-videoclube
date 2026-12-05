<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    use HasFactory;
     /**
    * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }

     /**
    * @return \Illuminate\Database\Eloquent\Relations\HasMany
   */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
