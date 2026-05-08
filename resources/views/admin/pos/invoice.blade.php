<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', monospace; 
            font-size: 12px;
            padding: 20px;
            max-width: 80mm;
            margin: 0 auto;
        }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; margin-bottom: 4px; }
        .header p { font-size: 10px; color: #666; }
        
        .invoice-info { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
        }
        .invoice-info div { font-size: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; padding: 4px 0; border-bottom: 1px solid #000; }
        td { padding: 4px 0; }
        .text-right { text-align: right; }
        
        .totals { 
            border-top: 1px solid #000; 
            padding-top: 10px; 
        }
        .totals div { 
            display: flex; 
            justify-content: space-between; 
            padding: 2px 0;
        }
        .totals .total { 
            font-size: 14px; 
            font-weight: bold; 
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            margin-top: 4px;
        }
        
        .footer { 
            text-align: center; 
            margin-top: 20px; 
            padding-top: 10px;
            border-top: 1px dashed #ccc;
            font-size: 10px;
        }
        
        .paid-stamp {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            font-size: 48px;
            color: rgba(0, 184, 148, 0.3);
            border: 4px solid rgba(0, 184, 148, 0.3);
            padding: 10px 20px;
            font-weight: bold;
        }
        
        .payment-info { margin-top: 15px; font-size: 10px; }
        .payment-info div { padding: 2px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $outlet->name ?? 'JenQ Restro' }}</h1>
        <p>{{ $outlet->address ?? '' }}</p>
        <p>{{ $outlet->phone ?? '' }}</p>
    </div>
    
    <div class="invoice-info">
        <div>
            <strong>Invoice #: {{ $order->order_number }}</strong><br>
            Date: {{ $order->order_date ? date('d-m-Y h:i A', strtotime($order->order_date)) : date('d-m-Y h:i A') }}
        </div>
        <div style="text-align: right;">
            Table: {{ $table->table_number ?? '-' }}<br>
            Type: {{ ucfirst($order->order_type) }}
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->item_name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right">{{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="totals">
        <div>
            <span>Subtotal</span>
            <span>£{{ number_format($order->subtotal, 2) }}</span>
        </div>
        <div>
            <span>Tax ({{ $order->tax_rate ?? 18 }}%)</span>
            <span>£{{ number_format($order->tax_amount, 2) }}</span>
        </div>
        @if($order->discount_amount > 0)
        <div style="color: #E74C3C;">
            <span>Discount</span>
            <span>-£{{ number_format($order->discount_amount, 2) }}</span>
        </div>
        @endif
        <div class="total">
            <span>TOTAL</span>
            <span>£{{ number_format($order->total, 2) }}</span>
        </div>
    </div>
    
    @if($payments->count() > 0)
    <div class="payment-info">
        <strong>Payment Details:</strong>
        @foreach($payments as $payment)
        <div>{{ ucfirst($payment->payment_method) }}: £{{ number_format($payment->amount, 2) }}</div>
        @endforeach
    </div>
    @endif
    
    <div class="footer">
        <p>Thank you for dining with us!</p>
        <p>GSTIN: {{ $outlet->gstin ?? 'XXXXXX' }}</p>
    </div>
    
    @if($order->payment_status === 'paid')
    <div class="paid-stamp">PAID</div>
    @endif
</body>
</html>