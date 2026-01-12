<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'last_name', 'full_name', 'phone', 'telegram', 'gmail',
    'shipping', 'commune', 'phum', 'district', 'province', 'total'
];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
}
