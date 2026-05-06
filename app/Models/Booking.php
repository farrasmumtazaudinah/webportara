<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Booking extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function revisions()
    {
        return $this->hasMany(Revision::class);
    }
}
