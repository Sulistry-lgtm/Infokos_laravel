<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KosImage extends Model
{
    protected $fillable = ['kos_id', 'image_url'];

    public const UPDATED_AT = null; // because we only have created_at usually, but wait, earlier we used timestamps() in migration. So leave it.

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }
}
