<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'primary_role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * One-to-many: Основная роль пользователя
     */
    public function primaryRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'primary_role_id');
    }

    /**
     * Many-to-many: Пользователь может иметь несколько ролей
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * One-to-many: Оценки, проведенные пользователем
     */
    public function conductedAssessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'conducted_by');
    }

    /**
     * One-to-many: Созданные военнослужащие
     */
    public function createdPersonnel(): HasMany
    {
        return $this->hasMany(MilitaryPersonnel::class, 'created_by');
    }

    /**
     * One-to-many: Созданные тесты
     */
    public function createdTests(): HasMany
    {
        return $this->hasMany(PsychologicalTest::class, 'created_by');
    }

    /**
     * Проверка роли администратора
     */
    public function isAdmin(): bool
    {
        return $this->primaryRole?->name === 'admin' ||
            $this->roles()->where('name', 'admin')->exists();
    }

    /**
     * Проверка наличия роли
     */
    public function hasRole(string $roleName): bool
    {
        return $this->primaryRole?->name === $roleName ||
            $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * Присвоить роль пользователю
     */
    public function assignRole(string $roleName): void
    {
        $role = Role::where('name', $roleName)->first();
        if ($role && !$this->roles()->where('role_id', $role->id)->exists()) {
            $this->roles()->attach($role->id);
        }
    }
}
