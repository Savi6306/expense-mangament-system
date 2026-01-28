<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'report_logs';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'report_type',
        'generated_by',
        'report_name',
        'file_path',
        'status',
        'filters',
        'start_date',
        'end_date',
        'format',
        'budget_alert',
        'report_id',
        'parameters',
        'generated_at',
        'completed_at',
        'error_message'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'filters' => 'array',
        'parameters' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'generated_at' => 'datetime',
        'completed_at' => 'datetime',
        'budget_alert' => 'boolean',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the user who generated the report.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Get the report associated with this log.
     */
    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    /**
     * Get the report type label.
     *
     * @return string
     */
    public function getReportTypeLabelAttribute()
    {
        return match($this->report_type) {
            'Monthly' => 'Monthly Report',
            'Category-wise' => 'Category-wise Report',
            'Custom' => 'Custom Report',
            'Budget' => 'Budget Report',
            'Financial' => 'Financial Report',
            default => ucfirst(str_replace('_', ' ', $this->report_type)) . ' Report',
        };
    }

    /**
     * Check if report has been successfully generated.
     *
     * @return bool
     */
    public function isGenerated()
    {
        return $this->status === 'completed' && 
               !is_null($this->file_path) && 
               file_exists(storage_path('app/public/' . $this->file_path));
    }

    /**
     * Get the file URL for download.
     *
     * @return string|null
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_path && $this->isGenerated()) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    /**
     * Scope a query to only include completed reports.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include pending reports.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include failed reports.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include reports by a specific user.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('generated_by', $userId);
    }

    /**
     * Mark the report as completed.
     *
     * @param  string  $filePath
     * @return bool
     */
    public function markAsCompleted($filePath)
    {
        return $this->update([
            'status' => 'completed',
            'file_path' => $filePath,
            'completed_at' => now(),
        ]);
    }

    /**
     * Mark the report as failed.
     *
     * @param  string  $errorMessage
     * @return bool
     */
    public function markAsFailed($errorMessage)
    {
        return $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'completed_at' => now(),
        ]);
    }

    /**
     * Get the processing time in seconds.
     *
     * @return float|null
     */
    public function getProcessingTimeAttribute()
    {
        if ($this->generated_at && $this->completed_at) {
            return $this->generated_at->diffInSeconds($this->completed_at);
        }
        return null;
    }

    /**
     * Check if the report is currently processing.
     *
     * @return bool
     */
    public function isProcessing()
    {
        return $this->status === 'processing';
    }

    /**
     * Check if the report generation failed.
     *
     * @return bool
     */
    public function hasFailed()
    {
        return $this->status === 'failed';
    }

    /**
     * Get the status badge class for UI.
     *
     * @return string
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}