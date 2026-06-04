<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    public $timestamps = false;
    public $incrementing = false;
    
    // Composite primary key
    protected $primaryKey = ['customerNumber', 'checkNumber'];

    protected $fillable = [
        'customerNumber',
        'checkNumber',
        'paymentDate',
        'amount',
    ];

    protected $casts = [
        'paymentDate' => 'date',
        'amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customerNumber', 'customerNumber');
    }
    
    /**
     * Get a payment by composite key
     */
    public static function findByCompositeKey($customerNumber, $checkNumber)
    {
        return static::where('customerNumber', $customerNumber)
                    ->where('checkNumber', $checkNumber)
                    ->firstOrFail();
    }
}
