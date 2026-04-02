<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setup extends Model
{
    protected $fillable = [
        'brand_name',
        'tagline',
        'short_description',
        'logo',
        'favicon',
        'primary_color',
        'secondary_color',
        'email',
        'phone',
        'alternate_phone',
        'whatsapp',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'business_hours',
        'meta_description',
        'meta_keywords',
        'copyright',
        'enable_notifications',
        'enable_newsletter',
        'maintenance_mode',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'enable_notifications' => 'boolean',
        'enable_newsletter' => 'boolean',
        'maintenance_mode' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the logo URL attribute.
     *
     * @return string|null
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Get the favicon URL attribute.
     *
     * @return string|null
     */
    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : null;
    }
}
