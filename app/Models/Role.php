<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    /**
     * Many-to-many: Роль может принадлежать многим пользователям
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Проверка роли по имени
     */
    public function isAdmin(): bool
    {
        return $this->name === 'admin';
    }

    public function isUser(): bool
    {
        return $this->name === 'user';
    }
}
