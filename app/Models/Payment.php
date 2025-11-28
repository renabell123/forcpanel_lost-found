<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'organization_id','plan','amount','screenshot_path','status','admin_notes'
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}