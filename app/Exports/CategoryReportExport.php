<?php
// app/Exports/CategoryReportExport.php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class CategoryReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $userId;
    protected $categoryType;
    
    public function __construct($startDate, $endDate, $userId = null, $categoryType = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->userId = $userId;
        $this->categoryType = $categoryType;
    }
    
    public function collection()
    {
        $query = Category::select(
                'categories.CategoryID',
                'categories.CategoryName',
                'categories.Type',
                \DB::raw('COALESCE(SUM(transactions.Amount), 0) as total_amount'),
                \DB::raw('COUNT(transactions.TransactionID) as transaction_count'),
                \DB::raw('COALESCE(AVG(transactions.Amount), 0) as average_amount')
            )
            ->leftJoin('transactions', function($join) {
                $join->on('categories.CategoryID', '=', 'transactions.CategoryID')
                     ->whereBetween('transactions.Date', [$this->startDate, $this->endDate]);
                
                if ($this->userId) {
                    $join->where('transactions.UserID', $this->userId);
                }
            })
            ->groupBy('categories.CategoryID', 'categories.CategoryName', 'categories.Type')
            ->orderBy('total_amount', 'desc');
            
        if ($this->categoryType) {
            $query->where('categories.Type', $this->categoryType);
        }
        
        $categories = $query->get();
        
        // Calculate totals for percentages
        $totalIncome = $categories->where('Type', 'Income')->sum('total_amount');
        $totalExpense = $categories->where('Type', 'Expense')->sum('total_amount');
        $grandTotal = $totalIncome + $totalExpense;
        
        $exportData = collect();
        
        // Add header
        $exportData->push([
            'type' => 'HEADER',
            'category' => 'Category',
            'category_type' => 'Type',
            'total_amount' => 'Total Amount',
            'percentage' => 'Percentage',
            'transactions' => 'Transactions',
            'average' => 'Average Amount'
        ]);
        
        // Add categories
        foreach ($categories as $category) {
            $total = $category->Type == 'Income' ? $totalIncome : $totalExpense;
            $percentage = $total > 0 ? ($category->total_amount / $total) * 100 : 0;
            
            $exportData->push([
                'type' => 'CATEGORY',
                'category' => $category->CategoryName,
                'category_type' => $category->Type,
                'total_amount' => $category->total_amount,
                'percentage' => $percentage,
                'transactions' => $category->transaction_count,
                'average' => $category->average_amount
            ]);
        }
        
        // Add summary
        $exportData->push([
            'type' => 'SUMMARY',
            'category' => 'TOTAL INCOME',
            'category_type' => '',
            'total_amount' => $totalIncome,
            'percentage' => $grandTotal > 0 ? ($totalIncome / $grandTotal) * 100 : 0,
            'transactions' => '',
            'average' => ''
        ]);
        
        $exportData->push([
            'type' => 'SUMMARY',
            'category' => 'TOTAL EXPENSE',
            'category_type' => '',
            'total_amount' => $totalExpense,
            'percentage' => $grandTotal > 0 ? ($totalExpense / $grandTotal) * 100 : 0,
            'transactions' => '',
            'average' => ''
        ]);
        
        $exportData->push([
            'type' => 'SUMMARY',
            'category' => 'GRAND TOTAL',
            'category_type' => '',
            'total_amount' => $grandTotal,
            'percentage' => 100,
            'transactions' => $categories->sum('transaction_count'),
            'average' => $categories->avg('average_amount') ?: 0
        ]);
        
        return $exportData;
    }
    
    public function headings(): array
    {
        return [
            'Type',
            'Category',
            'Category Type',
            'Total Amount (₹)',
            'Percentage (%)',
            'No. of Transactions',
            'Average Amount (₹)'
        ];
    }
    
    public function map($row): array
    {
        return [
            $row['type'] ?? '',
            $row['category'] ?? '',
            $row['category_type'] ?? '',
            isset($row['total_amount']) && is_numeric($row['total_amount']) 
                ? '₹' . number_format($row['total_amount'], 2) 
                : '',
            isset($row['percentage']) && is_numeric($row['percentage']) 
                ? number_format($row['percentage'], 2) . '%' 
                : '',
            $row['transactions'] ?? '',
            isset($row['average']) && is_numeric($row['average']) 
                ? '₹' . number_format($row['average'], 2) 
                : ''
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFE0E0E0']
                ]
            ],
            
            // Style summary rows
            function($row) {
                return $row['type'] == 'SUMMARY';
            } => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFF0F0F0']
                ]
            ],
            
            // Style income rows
            function($row) {
                return $row['category_type'] == 'Income';
            } => [
                'font' => ['color' => ['argb' => 'FF006600']]
            ],
            
            // Style expense rows
            function($row) {
                return $row['category_type'] == 'Expense';
            } => [
                'font' => ['color' => ['argb' => 'FFCC0000']]
            ],
            
            // Column widths
            'A' => ['width' => 15],
            'B' => ['width' => 25],
            'C' => ['width' => 15],
            'D' => ['width' => 15],
            'E' => ['width' => 15],
            'F' => ['width' => 15],
            'G' => ['width' => 15],
        ];
    }
    
    public function title(): string
    {
        $start = Carbon::parse($this->startDate)->format('d-M-Y');
        $end = Carbon::parse($this->endDate)->format('d-M-Y');
        return "Category_Report_{$start}_to_{$end}";
    }
}