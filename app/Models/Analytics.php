<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model{
    protected $fillable = [
        'short_url_id',
        'ip',
        'user_agent',
        'referrer'
    ];

    public function shortUrl()
    {
        return $this->belongsTo(ShortUrl::class);
    }
}
