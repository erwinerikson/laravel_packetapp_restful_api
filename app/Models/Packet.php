<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Packet extends Model {
    
    protected $primaryKey = "id";
    protected $keyType = "string";
    protected $table = "packets";
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = [
        'id',
        'pick_up_courier',
        'delivery_courier',
        'seller_id',
        'packet_area_code',
        'photo_packet_label',
        'pick_up_date',
        'delivery_date',
        'delivered_date',
        'transaction_date',
        'user_transaction',
        'price_packet',
        'shipping_cost',
        'is_paid_cash',
        'is_return_packet',
        'status_packet'
    ];

    public function getCreatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function courier(): BelongsTo {
        return $this->belongsTo(Courier::class);
    }
}
