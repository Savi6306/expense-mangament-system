<?php
// app/Models/Report.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'report_name',
        'report_type',
        'UserID',
        'filters',
        'start_date',
        'end_date',
        'format',
        'file_path',
        'budget_alert',
    ];

    protected $casts = [
        'filters' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'budget_alert' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    // Helper method to get report type label
    public function getReportTypeLabelAttribute()
    {
        return match($this->report_type) {
            'Monthly' => 'Monthly Report',
            'Category-wise' => 'Category-wise Report',
            'Custom' => 'Custom Report',
            default => 'Report',
        };
    }

    // Helper method to check if report has been generated
    public function isGenerated()
    {
        return !is_null($this->file_path) && file_exists(storage_path('app/public/' . $this->file_path));
    }

    // Get file URL for download
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }
}