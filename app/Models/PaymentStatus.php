<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function pelanggans(): HasMany
    {
        return $this->hasMany(Pelanggan::class, 'status_pembayaran', 'name');
    }
}
