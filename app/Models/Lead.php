<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    public const TEAM_SIZES = ['1-10', '11-25', '26-50', '51-100', '100+'];

    public const HQ_COUNTRIES = ['UAE', 'Saudi Arabia', 'Qatar', 'Other Gulf country', 'USA', 'UK', 'Singapore', 'Other'];

    public const LOCATIONS = ['footer' => 'Bottom form', 'popup' => 'Popup'];

    protected $fillable = [
        'full_name', 'work_email', 'phone', 'company', 'team_size', 'hq_country', 'roles', 'consent',
        'form_location', 'page_url', 'landing_url',
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'li_fat_id',
        'ip_address', 'user_agent', 'status', 'notes', 'contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
            'contacted_at' => 'datetime',
        ];
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('full_name', 'like', $like)
                ->orWhere('work_email', 'like', $like)
                ->orWhere('company', 'like', $like)
                ->orWhere('phone', 'like', $like);
        });
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /** Where the visitor came from, in one short line. */
    public function sourceLabel(): string
    {
        if ($this->utm_source) {
            return trim($this->utm_source.($this->utm_medium ? ' / '.$this->utm_medium : ''));
        }
        if ($this->gclid) {
            return 'Google Ads';
        }
        if ($this->fbclid) {
            return 'Meta';
        }
        if ($this->li_fat_id) {
            return 'LinkedIn';
        }

        return 'Direct';
    }
}
