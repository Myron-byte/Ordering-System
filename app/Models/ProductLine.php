<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLine extends Model
{
    protected $table = 'productlines';
    protected $primaryKey = 'productLine';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'productLine',
        'textDescription',
        'htmlDescription',
        'image',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'productLine', 'productLine');
    }

    /**
     * Get the icon emoji for this product line based on category
     */
    public function getCategoryIconAttribute()
    {
        $icons = [
            'Classic Cars' => '🚗',
            'Motorcycles' => '🏍️',
            'Planes' => '✈️',
            'Ships' => '🚢',
            'Trains' => '🚂',
        ];
        
        return $icons[$this->productLine] ?? '🚙';
    }

    /**
     * Get the color code for this product line's background
     */
    public function getCategoryColorAttribute()
    {
        $colors = [
            'Classic Cars' => '#EF4444',    // red
            'Motorcycles' => '#F97316',    // orange
            'Planes' => '#3B82F6',         // blue
            'Ships' => '#06B6D4',          // cyan
            'Trains' => '#8B5CF6',         // purple
        ];
        
        return $colors[$this->productLine] ?? '#6B7280';
    }
}
