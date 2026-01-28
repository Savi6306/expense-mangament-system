<!DOCTYPE html>
<html>
<head>
    <title>Debug Report</title>
</head>
<body>
    <h1>Expense Report Debug</h1>
    
    <h2>Query Parameters:</h2>
    <p>Month: {{ request('month') ?? 'Not set' }}</p>
    <p>From: {{ request('from') ?? 'Not set' }}</p>
    <p>To: {{ request('to') ?? 'Not set' }}</p>
    
    <h2>Expenses Found: {{ $expenses->total() }}</h2>
    
    @if($expenses->total() > 0)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->id }}</td>
                <td>{{ $expense->user->name ?? 'N/A' }}</td>
                <td>₹{{ $expense->amount }}</td>
                <td>{{ $expense->status }}</td>
                <td>{{ $expense->expense_date }}</td>
            </tr>
            @endforeach
        </table>
    @else
        <p style="color: red;">No expenses found! Check database.</p>
    @endif
</body>
</html>