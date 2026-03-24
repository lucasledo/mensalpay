<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\ModelEnum;

class Charge extends Model
{
     protected $fillable = [
        'title',
        'value',
        'type',
        'model',
        'content',
        'partner_id',
        'status'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'model' => ModelEnum::class,
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }
}
