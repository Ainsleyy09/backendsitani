<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    // simpan fields yang benar-benar ada di tabel transactions sekarang
    protected $fillable = ['sales_id', 'product_id', 'date', 'quantity', 'amount'];

    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }


}

