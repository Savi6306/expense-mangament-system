<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'expenses';

    protected $fillable = [
        'user_id',
        'category_id',
        'type', // ADD THIS LINE - 'income' or 'expense'
        'amount',
        'tax_amount',
        'description',
        'expense_date',
        'reference_no',
        'payment_method',
        'currency',
        'location',
        'is_reimbursable',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'attachments',
        'receipt_image', // ADD THIS if missing
        'tags', // ADD THIS if missing
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'approved_at' => 'datetime',
         'date' => 'date',
     'expense_date'    => 'date',
        'attachments' => 'array',
        'tags' => 'array', // ADD THIS
        'is_reimbursable' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'total_amount',
        'formatted_amount',
        'formatted_total_amount',
        'formatted_date',
        'status_badge',
        'payment_method_badge',
        'type_badge', // ADD THIS
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

   // Accessors (SAFE VERSION)
protected function totalAmount(): Attribute
{
    return Attribute::make(
        get: fn () => ($this->amount ?? 0) + ($this->tax_amount ?? 0),
    );
}

protected function formattedAmount(): Attribute
{
    return Attribute::make(
        get: fn () => ($this->currency ?? 'INR') . ' ' . number_format($this->amount ?? 0, 2),
    );
}

protected function formattedTotalAmount(): Attribute
{
    return Attribute::make(
        get: fn () => ($this->currency ?? 'INR') . ' ' . number_format($this->total_amount ?? 0, 2),
    );
}

protected function formattedDate(): Attribute
{
    return Attribute::make(
        get: fn () =>
            optional($this->date)->format('d M, Y')
            ?? optional($this->created_at)->format('d M, Y')
            ?? 'N/A'
    );
}

    protected function statusBadge(): Attribute
    {
        $badgeClasses = [
            'pending' => 'badge bg-warning',
            'approved' => 'badge bg-success',
            'rejected' => 'badge bg-danger',
        ];

        return Attribute::make(
            get: fn () => '<span class="' . ($badgeClasses[$this->status] ?? 'badge bg-secondary') . '">' . ucfirst($this->status) . '</span>',
        );
    }

    protected function typeBadge(): Attribute
    {
        $badgeClasses = [
            'income' => 'badge bg-success',
            'expense' => 'badge bg-danger',
        ];

        return Attribute::make(
            get: fn () => '<span class="' . ($badgeClasses[$this->type] ?? 'badge bg-secondary') . '">' . ucfirst($this->type) . '</span>',
        );
    }

    protected function paymentMethodBadge(): Attribute
    {
        $methods = [
            'cash' => 'badge bg-success',
            'bank_transfer' => 'badge bg-primary',
            'credit_card' => 'badge bg-info',
            'debit_card' => 'badge bg-info',
            'check' => 'badge bg-warning',
            'online' => 'badge bg-purple',
        ];

        return Attribute::make(
            get: fn () => $this->payment_method ? 
                '<span class="' . ($methods[$this->payment_method] ?? 'badge bg-secondary') . '">' . 
                ucfirst(str_replace('_', ' ', $this->payment_method)) . 
                '</span>' : 
                '<span class="badge bg-secondary">N/A</span>',
        );
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('expense_date', now()->month)
                     ->whereYear('expense_date', now()->year);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('expense_date', now()->year);
    }
     public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('expense_date', [$from, $to]);
    }


    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeReimbursable($query)
    {
        return $query->where('is_reimbursable', true);
    }

    public function scopeNonReimbursable($query)
    {
        return $query->where('is_reimbursable', false);
    }

    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

   

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('description', 'like', "%{$search}%")
              ->orWhere('reference_no', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%")
              ->orWhereHas('category', function($categoryQuery) use ($search) {
                  $categoryQuery->where('name', 'like', "%{$search}%");
              })
              ->orWhereHas('user', function($userQuery) use ($search) {
                  $userQuery->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }

    // Helper methods
    public function isIncome()
    {
        return $this->type === 'income';
    }

    public function isExpense()
    {
        return $this->type === 'expense';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function hasAttachments()
    {
        return !empty($this->attachments) && count($this->attachments) > 0;
    }

    public function getAttachmentCountAttribute()
    {
        return $this->attachments ? count($this->attachments) : 0;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    public function getTypeColorAttribute()
    {
        $colors = [
            'income' => 'success',
            'expense' => 'danger',
        ];

        return $colors[$this->type] ?? 'secondary';
    }

    // Business logic methods
    public function approve($approverId, $approvedAt = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approverId,
            'approved_at' => $approvedAt ?? now(),
            'rejection_reason' => null,
        ]);

        return $this;
    }

    public function reject($reason = null, $rejectedBy = null)
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_by' => $rejectedBy,
            'approved_at' => null,
        ]);

        return $this;
    }

    public function resetToPending()
    {
        $this->update([
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => null,
        ]);

        return $this;
    }

    public function addAttachment($filePath)
    {
        $attachments = $this->attachments ?? [];
        $attachments[] = $filePath;
        
        $this->update(['attachments' => $attachments]);
        
        return $this;
    }

    public function removeAttachment($filePath)
    {
        $attachments = $this->attachments ?? [];
        $key = array_search($filePath, $attachments);
        
        if ($key !== false) {
            unset($attachments[$key]);
            $this->update(['attachments' => array_values($attachments)]);
        }
        
        return $this;
    }

    public function clearAttachments()
    {
        $this->update(['attachments' => []]);
        return $this;
    }

    // Static methods
    public static function getTypes()
    {
        return [
            'income' => 'Income',
            'expense' => 'Expense',
        ];
    }

    public static function getStatuses()
    {
        return [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];
    }

    public static function getPaymentMethods()
    {
        return [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'credit_card' => 'Credit Card',
            'debit_card' => 'Debit Card',
            'check' => 'Check',
            'online' => 'Online Payment',
            'upi' => 'UPI',
            'wallet' => 'Digital Wallet',
        ];
    }

    public static function getCurrencies()
    {
        return [
            'USD' => 'US Dollar ($)',
            'EUR' => 'Euro (€)',
            'GBP' => 'British Pound (£)',
            'INR' => 'Indian Rupee (₹)',
            'CAD' => 'Canadian Dollar (C$)',
            'AUD' => 'Australian Dollar (A$)',
            'JPY' => 'Japanese Yen (¥)',
        ];
    }

     /* =========================
     | Model Boot
     ========================= */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($expense) {
            if (empty($expense->expense_date)) {
                $expense->expense_date = now();
            }

            if (empty($expense->reference_no)) {
                $expense->reference_no = self::generateReferenceNo($expense->type ?? 'expense');
            }

            if (empty($expense->status)) {
                $expense->status = 'approved';
            }

            if (empty($expense->currency)) {
                $expense->currency = 'INR';
            }
        });
    }

    public static function generateReferenceNo($type = 'expense')
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $date = now()->format('Ymd');

        do {
            $ref = $prefix.'-'.$date.'-'.strtoupper(substr(md5(uniqid()), 0, 6));
        } while (self::where('reference_no', $ref)->exists());

        return $ref;
    }
}