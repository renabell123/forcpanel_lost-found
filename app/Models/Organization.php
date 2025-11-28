<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'organization_type',
        'address',
        'city_province',
        'contact_number',
        'logo',
        'color_theme',
        'sidebar_bg',
        'claim_location',
        'office_hours',
        'subscription_status',
        'subscription_type',
        'trial_ends_at',
        'gcash_reference',
        'gcash_receipt_path',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    // If you want the API to include the logo_url attribute
    protected $appends = ['logo_url'];

    // Method to get the logo URL
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function lostItems()
    {
        return $this->hasMany(LostItem::class);
    }

    public function foundItems()
    {
        return $this->hasMany(FoundItem::class);
    }
}