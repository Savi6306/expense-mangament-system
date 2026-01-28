<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department_id',
        'phone',
        'address',
        'department',
        'employee_id',
        'designation',
        'avatar',
        'is_active',
        'email_verified_at',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'is_active' => 'boolean',
            'last_login_at' => 'datetime', //
        ];
    }

    /**
     * Get the department that owns the user.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Check if user is an admin
     */
   

    /**
     * Check if user is a manager
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is an employee
     */
    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->is_active === true;
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include users of a specific role.
     */
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Get the user's avatar URL
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        return asset('images/default-avatar.png');
    }

    /**
     * Get the user's avatar initial
     */
    public function getAvatarInitialAttribute()
    {
        if ($this->name) {
            return strtoupper(substr($this->name, 0, 1));
        }
        return strtoupper(substr($this->email, 0, 1));
    }

    /**
     * Get the user's display name
     */
    public function getDisplayNameAttribute()
    {
        return $this->name ?: $this->email;
    }

    /**
     * Get the user's full profile data
     */
    public function getProfileDataAttribute()
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?? 'Not provided',
            'address' => $this->address ?? 'Not provided',
            'department' => $this->department ?? ($this->departmentRelation->name ?? 'Not assigned'),
            'employee_id' => $this->employee_id ?? 'Not assigned',
            'designation' => $this->designation ?? 'Not assigned',
            'avatar' => $this->avatar_url,
            'member_since' => $this->created_at->format('F Y'),
            'role' => ucfirst($this->role),
            'status' => $this->is_active ? 'Active' : 'Inactive',
        ];
    }

    /**
     * Get the expenses for the user (if employee)
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'user_id');
    }

    /**
     * Get the total expenses amount
     */
    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    /**
     * Get the pending expenses count
     */
    public function getPendingExpensesCountAttribute()
    {
        return $this->expenses()->where('status', 'pending')->count();
    }

    /**
     * Get the approved expenses count
     */
    public function getApprovedExpensesCountAttribute()
    {
        return $this->expenses()->where('status', 'approved')->count();
    }
}