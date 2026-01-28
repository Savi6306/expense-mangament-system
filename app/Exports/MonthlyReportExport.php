<?php
// app/Exports/MonthlyReportExport.php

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

class MonthlyReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $month;
    protected $year;
    protected $userId;
    
    public function __construct($month, $year, $userId = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->userId = $userId;
    }
    
    public function collection()
    {
        $startDate = Carbon::createFromDate($this->year, $this->month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($this->year, $this->month, 1)->endOfMonth();
        
        $query = Transaction::with('category')
            ->whereBetween('Date', [$startDate, $endDate]);
            
        if ($this->userId) {
            $query->where('UserID', $this->userId);
        }
        
        $transactions = $query->orderBy('Date', 'desc')->get();
        
        // Transform data
        $exportData = collect();
        
        // Add header row
        $exportData->push([
            'type' => 'HEADER',
            'date' => 'Date',
            'category' => 'Category',
            'description' => 'Description',
            'transaction_type' => 'Type',
            'amount' => 'Amount',
            'payment_method' => 'Payment Method'
        ]);
        
        // Add transactions
        foreach ($transactions as $transaction) {
            $exportData->push([
                'type' => 'TRANSACTION',
                'date' => Carbon::parse($transaction->Date)->format('d-M-Y'),
                'category' => $transaction->category->CategoryName ?? 'Unknown',
                'description' => $transaction->Description ?? '',
                'transaction_type' => $transaction->Type,
                'amount' => $transaction->Amount,
                'payment_method' => $transaction->PaymentMethod ?? 'N/A'
            ]);
        }
        
        // Add summary section
        $totalIncome = $transactions->where('Type', 'Income')->sum('Amount');
        $totalExpense = $transactions->where('Type', 'Expense')->sum('Amount');
        $netBalance = $totalIncome - $totalExpense;
        
        $exportData->push([
            'type' => 'SUMMARY',
            'date' => '',
            'category' => 'TOTAL INCOME',
            'description' => '',
            'transaction_type' => '',
            'amount' => $totalIncome,
            'payment_method' => ''
        ]);
        
        $exportData->push([
            'type' => 'SUMMARY',
            'date' => '',
            'category' => 'TOTAL EXPENSE',
            'description' => '',
            'transaction_type' => '',
            'amount' => $totalExpense,
            'payment_method' => ''
        ]);
        
        $exportData->push([
            'type' => 'SUMMARY',
            'date' => '',
            'category' => 'NET BALANCE',
            'description' => '',
            'transaction_type' => '',
            'amount' => $netBalance,
            'payment_method' => ''
        ]);
        
        $exportData->push([
            'type' => 'SUMMARY',
            'date' => '',
            'category' => 'TOTAL TRANSACTIONS',
            'description' => '',
            'transaction_type' => '',
            'amount' => $transactions->count(),
            'payment_method' => ''
        ]);
        
        return $exportData;
    }
    
    public function headings(): array
    {
        return [
            'Type',
            'Date',
            'Category',
            'Description',
            'Transaction Type',
            'Amount (₹)',
            'Payment Method'
        ];
    }
    
    public function map($row): array
    {
        // Format amount based on type
        $amount = '';
        if (isset($row['amount']) && is_numeric($row['amount'])) {
            $amount = '₹' . number_format($row['amount'], 2);
        } elseif (isset($row['amount'])) {
            $amount = $row['amount'];
        }
        
        return [
            $row['type'] ?? '',
            $row['date'] ?? '',
            $row['category'] ?? '',
            $row['description'] ?? '',
            $row['transaction_type'] ?? '',
            $amount,
            $row['payment_method'] ?? ''
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row (headers)
            1 => [
                'font' => ['bold' => true, 'size' => 12],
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
            
            // Style income amounts (green)
            function($row) {
                return $row['transaction_type'] == 'Income';
            } => [
                'font' => ['color' => ['argb' => 'FF006600']]
            ],
            
            // Style expense amounts (red)
            function($row) {
                return $row['transaction_type'] == 'Expense';
            } => [
                'font' => ['color' => ['argb' => 'FFCC0000']]
            ],
            
            // Set column widths
            'A' => ['width' => 15],
            'B' => ['width' => 15],
            'C' => ['width' => 20],
            'D' => ['width' => 30],
            'E' => ['width' => 15],
            'F' => ['width' => 15],
            'G' => ['width' => 20],
        ];
    }
    
    public function title(): string
    {
        $monthName = Carbon::createFromDate($this->year, $this->month, 1)->format('F');
        return "{$monthName}_{$this->year}";
    }
}