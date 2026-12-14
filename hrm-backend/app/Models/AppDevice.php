<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppDevice extends Model
{
    protected $table = 'app_devices';
    protected $guarded = [];
    protected $casts = ['first_seen_at' => 'datetime', 'last_seen_at' => 'datetime'];

    /** Opened the app in the last 7 days. */
    public const ACTIVE_DAYS = 7;

    public function user() { return $this->belongsTo(User::class); }

    public function getPhoneAttribute(): string
    {
        $brand = ucfirst((string) $this->brand);
        $model = (string) $this->model;

        // "motorola" + "moto g04s" → "Motorola moto g04s", but avoid "Samsung Samsung …"
        return trim(stripos($model, (string) $this->brand) === 0 ? $model : "$brand $model") ?: 'Unknown phone';
    }
}
