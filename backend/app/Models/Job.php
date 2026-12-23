<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';

    public const CONTRACT_TYPES = ['CDI', 'CDD', 'Stage'];

    protected $table = 'jobs';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'company_profile_id',
        'title',
        'description',
        'city',
        'contract_type',
        'salary',
        'requirements',
        'status',
        'publication_date',
        'deadline',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'publication_date' => 'date',
            'deadline' => 'date',
        ];
    }

    public function companyProfile(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeOpenForApplications(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereDate('deadline', '>=', now()->toDateString());
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['query'] ?? ''));
        $city = trim((string) ($filters['city'] ?? ''));
        $contract = trim((string) ($filters['contract'] ?? ''));

        if ($search !== '') {
            $query->where(function (Builder $subQuery) use ($search): void {
                $subQuery
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('requirements', 'like', "%{$search}%")
                    ->orWhereHas('companyProfile', function (Builder $companyQuery) use ($search): void {
                        $companyQuery->where('company_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($city !== '') {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($contract !== '' && in_array($contract, self::CONTRACT_TYPES, true)) {
            $query->where('contract_type', $contract);
        }

        return $query;
    }

    public function isAcceptingApplications(): bool
    {
        if ($this->trashed() || $this->status !== self::STATUS_PUBLISHED || $this->deadline === null) {
            return false;
        }

        return ! $this->deadline->lt(now()->startOfDay());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'Publiée',
            self::STATUS_CLOSED => 'Fermée',
            default => ucfirst($this->status),
        };
    }
}
