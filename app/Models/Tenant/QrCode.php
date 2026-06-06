<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class QrCode extends Model
{
    protected $fillable = [
        'branch_id',
        'label',
        'token',
        'scans_count',
    ];

    protected static function booted(): void
    {
        static::creating(function (QrCode $qrCode) {
            if (empty($qrCode->token)) {
                $qrCode->token = Str::random(32);
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytic::class);
    }

    public function menuUrl(): string
    {
        $domain = tenant()->domains->first()?->domain ?? request()->getHost();
        $base = rtrim(config('app.url'), '/');
        $scheme = parse_url($base, PHP_URL_SCHEME) ?: 'http';
        $port = parse_url($base, PHP_URL_PORT);
        $portSuffix = $port ? ':'.$port : '';

        return $scheme.'://'.$domain.$portSuffix.'/m/'.$this->token;
    }
}
