<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'productCode';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'productCode',
        'productName',
        'productLine',
        'productScale',
        'productVendor',
        'productDescription',
        'quantityInStock',
        'buyPrice',
        'MSRP',
        // New vehicle specification fields
        'modelYear',
        'make',
        'model',
        'trim',
        'bodyType',
        'color',
        'engineType',
        'engineDisplacement',
        'transmission',
        'fuelType',
        'horsepower',
        'features',
    ];

    protected $casts = [
        'modelYear' => 'integer',
        'engineDisplacement' => 'decimal:2',
        'horsepower' => 'integer',
        'buyPrice' => 'decimal:2',
        'MSRP' => 'decimal:2',
    ];

    public function productLine()
    {
        return $this->belongsTo(ProductLine::class, 'productLine', 'productLine');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'productCode', 'productCode');
    }
}
