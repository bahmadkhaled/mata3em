<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;

    public array $translatable = ['name', 'description'];

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'compare_price',
        'images',
        'is_available',
        'is_featured',
        'allergens',
        'calories',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'allergens' => 'array',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(5)
            ->queued();

        $this->addMediaConversion('card')
            ->width(600)
            ->height(400)
            ->fit(Fit::Crop)
            ->queued();

        $this->addMediaConversion('full')
            ->width(1200)
            ->queued();
    }
}
