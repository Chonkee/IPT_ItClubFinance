<!DOCTYPE html>
<html>
<head>
    <title>IT Club Financial Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: #1f2937; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat { background: #f3f4f6; padding: 20px; border-radius: 8px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e5e7eb; }
        .total { font-weight: bold; font-size: 1.2em; }
        .footer { margin-top: 50px; text-align: center; font-size: 0.9em; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>IT Club Financial Report</h1>
        <p>Academic Year: {{ $year }} | Generated: {{ now()->format('F d, Y') }}</p>
    </div>

    <div class="stats">
        <div class="stat">
            <h2 class="total">{{ number_format($collections, 2) }}</h2>
            <p>Total Collections</p>
        </div>
        <div class="stat">
            <h2 class="total">{{ number_format($expenses, 2) }}</h2>
            <p>Total Expenses</p>
        </div>
        <div class="stat">
            <h2 class="total">{{ number_format($balance, 2) }}</h2>
            <p>Net Balance</p>
        </div>
    </div>

    <h3>Recent Collections</h3>
    <table>
        <tr>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        @foreach($collections_list as $item)
        <tr>
            <td>{{ ucfirst($item->type) }}</td>
            <td>PHP {{ number_format($item->amount, 2) }}</td>
            <td>{{ $item->collected_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </table>

    <h3>Recent Expenses</h3>
    <table>
        <tr>
            <th>Category</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        @foreach($expenses_list as $item)
        <tr>
            <td>{{ ucfirst($item->category) }}</td>
            <td>PHP {{ number_format($item->amount, 2) }}</td>
            <td>{{ $item->expense_date }}</td>
        </tr>
        @endforeach
    </table>

    <div class="footer">
        IT Club Finance System | {{ now()->format('Y') }}
    </div>
</body>
</html>
