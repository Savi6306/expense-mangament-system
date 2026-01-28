<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'UserID',
        'monthly_limit',
        'month',
        'year',
        'alert_sent',
        'category_id', // Optional: if you want category-specific budgets
        'description',
    ];

    protected $casts = [
        'monthly_limit' => 'decimal:2',
        'alert_sent' => 'boolean',
    ];

    /**
     * Get the user that owns the budget.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    /**
     * Get the category associated with the budget.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'CategoryID');
    }

    /**
     * Check if budget is exceeded
     */
    public function isExceeded($currentSpending): bool
    {
        return $currentSpending > $this->monthly_limit;
    }

    /**
     * Get percentage used
     */
    public function getPercentageUsed($currentSpending): float
    {
        if ($this->monthly_limit <= 0) {
            return 0;
        }
        
        return min(100, ($currentSpending / $this->monthly_limit) * 100);
    }

    /**
     * Get status based on spending
     */
    public function getStatus($currentSpending): string
    {
        $percentage = $this->getPercentageUsed($currentSpending);
        
        if ($percentage >= 100) {
            return 'exceeded';
        } elseif ($percentage >= 90) {
            return 'critical';
        } elseif ($percentage >= 80) {
            return 'warning';
        } elseif ($percentage >= 50) {
            return 'moderate';
        } else {
            return 'normal';
        }
    }

    /**
     * Get status color
     */
    public function getStatusColor($currentSpending): string
    {
        $status = $this->getStatus($currentSpending);
        
        return match($status) {
            'exceeded' => 'danger',
            'critical' => 'danger',
            'warning' => 'warning',
            'moderate' => 'info',
            default => 'success',
        };
    }

    /**
     * Get remaining amount
     */
    public function getRemaining($currentSpending): float
    {
        return max(0, $this->monthly_limit - $currentSpending);
    }
}
