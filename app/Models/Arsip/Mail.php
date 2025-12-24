<?php

namespace App\Models\Arsip;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Arsip\WorkUnit;

class Mail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'classification_id',
        'letter_type_id',
        'deleted_classification_name',
        'deleted_letter_type_name',
        'user_id',
        'work_unit_id',
        'number',
        'title',
        'direction',
        'sender',
        'recipient',
        'mail_date',
        'is_important',
        'is_hidden',
        'target_all_work_units',
    ];

    protected $casts = [
        'mail_date' => 'date',
        'is_important' => 'boolean',
        'is_hidden' => 'boolean',
        'target_all_work_units' => 'boolean',
    ];

    public function classification(): BelongsTo
    {
        return $this->belongsTo(MailClassification::class, 'classification_id');
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class, 'letter_type_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workUnit(): BelongsTo
    {
        return $this->belongsTo(WorkUnit::class, 'work_unit_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MailAttachment::class);
    }

    public function targetWorkUnits(): BelongsToMany
    {
        return $this->belongsToMany(WorkUnit::class, 'mail_work_unit')->withTimestamps();
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('admin-arsip')) {
            return $query;
        }

        $workUnitId = $user->work_unit_id;

        return $query->where(function (Builder $q) use ($workUnitId) {
                if ($workUnitId) {
                    $q->where('work_unit_id', $workUnitId)
                      ->orWhereHas('targetWorkUnits', function (Builder $sub) use ($workUnitId) {
                          $sub->where('work_unit_id', $workUnitId);
                      });
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->where('is_hidden', false)
            ->whereNotNull('classification_id')
            ->whereNotNull('letter_type_id')
            ->whereHas('classification', function ($c) {
                $c->where('access_level', 'public');
            });
    }
    /**
     * Scope a query to only include important mails.
     */
    public function scopeImportant(Builder $query): void
    {
        $query->where('is_important', true);
    }

    /**
     * Scope a query to only include hidden mails.
     */
    public function scopeHidden(Builder $query): void
    {
        $query->where('is_hidden', true);
    }

    /**
     * Scope a query by direction (incoming/outgoing).
     */
    public function scopeDirection(Builder $query, string $direction): void
    {
        $query->where('direction', $direction);
    }

    /**
     * Scope a query by a date range.
     */
    public function scopeDateRange(Builder $query, string $startDate, string $endDate): void
    {
        $query->whereBetween('mail_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to search by title, number, sender, or recipient.
     */
    public function scopeSearch(Builder $query, string $term): void
    {
        $term = '%' . $term . '%';
        $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', $term)
              ->orWhere('number', 'like', $term)
              ->orWhere('sender', 'like', $term)
              ->orWhere('recipient', 'like', $term);
        });
    }

    /**
     * Get classification name - return deleted name if classification was deleted
     */
    public function getClassificationNameAttribute(): string
    {
        if ($this->classification_id === null) {
            return $this->deleted_classification_name ?? 'Unclassified';
        }
        return $this->classification->name ?? 'Unclassified';
    }

    /**
     * Get letter type name - return deleted name if letter type was deleted
     */
    public function getLetterTypeNameAttribute(): string
    {
        if ($this->letter_type_id === null) {
            return $this->deleted_letter_type_name ?? 'Unclassified';
        }
        return $this->letterType->name ?? 'Unclassified';
    }

    /**
     * Check if mail has unclassified classification
     */
    public function isUnclassifiedClassification(): bool
    {
        return $this->classification_id === null;
    }

    /**
     * Check if mail has unclassified letter type
     */
    public function isUnclassifiedLetterType(): bool
    {
        return $this->letter_type_id === null;
    }

    /**
     * Scope to filter unclassified mails
     */
    public function scopeUnclassified(Builder $query): void
    {
        $query->whereNull('classification_id')
              ->orWhereNull('letter_type_id');
    }
}