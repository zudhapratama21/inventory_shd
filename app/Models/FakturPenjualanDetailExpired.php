<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FakturPenjualanDetailExpired extends Model
{
    use HasFactory,SoftDeletes  ;

    protected $table = 'faktur_penjualan_detail_expired';

    protected $fillable = [        
        'faktur_penjualan_detail_id',
        'stokdet_exp_id',
        'product_id',
        'tanggal_exp',
        'lot',
        'qty',        
    ];

    public function fakturPenjualanDetail()
    {
        return $this->belongsTo(FakturPenjualanDetail::class, 'faktur_penjualan_detail_id','id');
    }

   
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    function stockdetExp()
    {
        return $this->belongsTo(StokExpDetail::class, 'stokdet_exp_id', 'id');
    }
}
