<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>All Invoices</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 13px;
            color: #333;
            background: #f9f9f9;
            margin: 0;
            padding: 20px;
        }

        .invoice-box {
            width: 800px;
            margin: 20px auto;
            padding: 25px 30px;
            background: #fff;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            page-break-after: always;
        }

        .invoice-box:last-child {
            page-break-after: auto;
        }

        .header {
            margin-bottom: 25px;
            text-align: center;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            color: #007BFF;
        }

        .header p {
            margin: 3px 0;
            font-size: 14px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
        }

        table thead tr {
            background: #007BFF;
            color: #fff;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px 12px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        tbody tr:hover {
            background: #f1f7ff;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
            text-align: right;
            margin-top: 20px;
            color: #007BFF;
        }

        /* Print styling */
        @media print {
            body {
                background: #fff;
            }
            .invoice-box {
                box-shadow: none;
                border-radius: 0;
                width: 100%;
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.onload()">
    <div class="invoice-box">
        <div class="header">
            <h2>Invoice #{{ $sales->id }}</h2>
            <p><strong>Date:</strong> {{ $sales->created_at }}</p>
            <p><strong>Customer:</strong> {{ $sales->customer->name }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">Product</th>
                    <th style="width: 20%;">Qty</th>
                    <th style="width: 20%;">Price</th>
                    <th style="width: 20%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sales->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}</td>
                          <td>{{ $item->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">
            Grand Total: {{ $sales->total }}
        </p>
    </div>

    <script>
        // Auto trigger PDF print when the page loads
        window.onload = function () {
            window.print();
        }
    </script>
</body>
</html>
