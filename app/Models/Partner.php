<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'degree',
        'date_of_birth',
        'phone',
        'document',
        'email',
        'address',
        'status',
        'partner_id',
        'external_id',
    ];

    public function parentPartner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function childPartners()
    {
        return $this->hasMany(Partner::class, 'partner_id');
    }
}
