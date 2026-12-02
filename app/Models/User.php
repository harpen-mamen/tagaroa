<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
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
        'is_admin',
        'role',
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
            'is_admin' => 'boolean',
        ];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function memberProfile()
    {
        return $this->hasOne(Member::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('slug', $role)->exists() || $this->role === $role;
    }

    public function hasPermissionTo(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->permissions()->where('slug', $permission)->exists()
            || $this->roles()->whereHas('permissions', fn ($query) => $query->where('slug', $permission))->exists()
            || ($this->isRubricAdmin() && in_array($permission, [
                'panel.access',
                'editorial.article.create',
                'editorial.article.update',
                'editorial.article.submit',
                'editorial.article.review',
                'media.view',
                'newsroom.assignment.view',
                'newsroom.assignment.manage',
            ], true));
    }

    public function isSuperAdmin(): bool
    {
        return $this->is_admin && ($this->role === 'super_admin' || $this->hasRole('super_admin'));
    }

    public function isRubricAdmin(): bool
    {
        return $this->is_admin && ($this->role === 'rubric_admin' || $this->hasRole('rubric_admin'));
    }

    public function managedCategoryIds(): array
    {
        if ($this->isSuperAdmin()) {
            return Category::query()->pluck('id')->all();
        }

        return CategoryEditorAssignment::query()
            ->join('appointments', 'appointments.id', '=', 'category_editor_assignments.appointment_id')
            ->where('appointments.user_id', $this->id)
            ->whereDate('appointments.starts_at', '<=', today())
            ->where(fn ($query) => $query->whereNull('appointments.ends_at')->orWhereDate('appointments.ends_at', '>=', today()))
            ->whereDate('category_editor_assignments.starts_at', '<=', today())
            ->where(fn ($query) => $query->whereNull('category_editor_assignments.ends_at')->orWhereDate('category_editor_assignments.ends_at', '>=', today()))
            ->pluck('category_editor_assignments.category_id')
            ->all();
    }

    public function accessibleCategoryIds(): array
    {
        return $this->isSuperAdmin()
            ? Category::query()->pluck('id')->map(fn ($id) => (int) $id)->all()
            : array_map('intval', $this->managedCategoryIds());
    }

    public function canManageCategory(int $categoryId): bool
    {
        return $this->isSuperAdmin()
            || $this->hasPermissionTo('editorial.article.approve')
            || $this->hasPermissionTo('editorial.article.publish')
            || ($this->hasPermissionTo('editorial.article.create') && in_array($categoryId, $this->accessibleCategoryIds(), true));
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && $this->hasPermissionTo('panel.access');
    }
}
