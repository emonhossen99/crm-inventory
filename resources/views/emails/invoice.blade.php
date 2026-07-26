<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }

        .invoice-card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
        }

        .header {
            background: #1e293b;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

    </style>
</head>
<body>
    <div class="invoice-card">
        <div class="header">
            <h2>Invoice #{{ $sale->id }}</h2>
        </div>
        <p>Hi <strong>{{ $sale->customer->name }}</strong>,</p>
        <p>Thank you for your purchase! Here is your transaction summary:</p>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Total Amount Paid: ${{ number_format($sale->total_amount, 2) }}</h3>
        <p>Branch Location: {{ $sale->branch->name }}</p>
    </div>
</body>
</html>
