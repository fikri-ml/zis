<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'campaigns';

    protected $fillable = [
        'title',
        'slug',
        'campaign_type',
        'fund_category_id',
        'content_category_id',
        'target_amount',
        'collected_amount',
        'donors_count',
        'start_date',
        'end_date',
        'thumbnail',
        'description',
        'story',
        'status',
        'is_featured',
        'min_donation',
        'max_donation',
        'donation_presets',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'target_amount' => 'float',
        'collected_amount' => 'float',
        'donors_count' => 'integer',
        'is_featured' => 'boolean',
        'min_donation' => 'float',
        'max_donation' => 'float',
        'donation_presets' => 'array',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];

    public function fundCategory(): BelongsTo
    {
        return $this->belongsTo(FundCategory::class, 'fund_category_id');
    }

    public function contentCategory(): BelongsTo
    {
        return $this->belongsTo(ContentCategory::class, 'content_category_id');
    }
}
