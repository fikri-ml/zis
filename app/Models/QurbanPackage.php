<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QurbanPackage extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'qurban_packages';

    protected $fillable = [
        'campaign_id',
        'fund_category_id',
        'name',
        'slug',
        'animal_type',
        'weight_range',
        'price',
        'operational_fee',
        'max_capacity',
        'stock',
        'target_location',
        'image',
        'short_description',
        'description',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'operational_fee' => 'decimal:2',
        'max_capacity' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship to Campaign.
     */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    /**
     * Relationship to FundCategory.
     */
    public function fundCategory(): BelongsTo
    {
        return $this->belongsTo(FundCategory::class, 'fund_category_id');
    }
}
