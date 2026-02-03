<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MilitaryPersonnel extends Model
{
    use SoftDeletes;

    protected $table = 'military_personnel';

    protected $fillable = [
        'service_number',
        'full_name',
        'rank',
        'unit',
        'birth_date',
        'service_start_date',
        'gender',
        'phone',
        'email',
        'notes',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'service_start_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * One-to-many: Военнослужащий создан пользователем
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * One-to-many: Военнослужащий может иметь много оценок
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    /**
     * Получить возраст военнослужащего
     */
    public function getAgeAttribute(): ?int
    {
        if (!$this->birth_date) {
            return null;
        }
        return \Carbon\Carbon::parse($this->birth_date)->age;
    }

    /**
     * Получить стаж службы в годах
     */
    public function getServiceYearsAttribute(): ?int
    {
        if (!$this->service_start_date) {
            return null;
        }
        return \Carbon\Carbon::parse($this->service_start_date)->diffInYears(now());
    }

    /**
     * Scope для активных военнослужащих
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope для поиска
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('service_number', 'like', "%{$search}%")
                ->orWhere('rank', 'like', "%{$search}%")
                ->orWhere('unit', 'like', "%{$search}%");
        });
    }

    /**
     * Scope для фильтрации по подразделению
     */
    public function scopeByUnit($query, $unit)
    {
        return $query->where('unit', $unit);
    }

    /**
     * Scope для фильтрации по званию
     */
    public function scopeByRank($query, $rank)
    {
        return $query->where('rank', $rank);
    }
}
