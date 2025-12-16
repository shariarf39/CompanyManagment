<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | Fabtech.IT</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #2a3f54;
            --secondary: #e67e22;
            --light-bg: #f8fafc;
            --border: #e2e8f0;
            --text: #334155;
            --text-light: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            color: var(--text);
            line-height: 1.6;
        }

        .invoice-wrapper {
            position: relative;
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .watermark {
            position: absolute;
            opacity: 0.1;
            font-size: 8rem;
            font-weight: 700;
            color: blue;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            z-index: 0;
            pointer-events: none;
            white-space: nowrap;
        }

        .invoice-container {
            position: relative;
            padding: 40px;
            z-index: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .company-info {
            flex: 1;
            min-width: 250px;
        }

        .company-info h2 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .company-info p {
            color: var(--text-light);
            font-size: 0.9rem;
            max-width: 300px;
        }

        .company-info a {
            color: var(--secondary);
            text-decoration: none;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            color: var(--primary);
            font-size: 2.2rem;
            margin-bottom: 5px;
        }

        .invoice-title p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
        }

        .paid {
            background: #16a34a;
        }

        .not-paid {
            background: #dc2626;
        }

        .client-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 30px;
        }

        .info-box {
            flex: 1;
            min-width: 200px;
        }

        .info-box h3 {
            color: var(--primary);
            font-size: 1.1rem;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid var(--border);
        }

        .info-item {
            margin-bottom: 8px;
            display: flex;
        }

        .info-item strong {
            min-width: 100px;
            display: inline-block;
            color: var(--text);
        }

        .info-item span {
            color: var(--text-light);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }

        thead {
            background: var(--primary);
        }

        th {
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .total-box {
            width: 300px;
            border-top: 2px solid var(--primary);
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .total-row.total {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
            margin-top: 10px;
        }

        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            gap: 50px;
        }

        .signature-box {
            text-align: center;
            flex: 1;
        }

        .signature-line {
            margin-top: 50px;
            border-top: 1px solid var(--border);
            padding-top: 5px;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        .status-badge {
        padding:6px 12px;
        border-radius:5px;
        font-weight:bold;
        font-size:0.9rem;
        
    }
    #payment_badge{
        color: white;
    }
    .status-paid { background:#4CAF50; color:white; }
    .status-notpaid { background:#F44336; color:white; }

        .print-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            display: block;
            margin: 0 auto 30px;
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            background: #1e2e42;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        @media print {
            body {
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .invoice-wrapper {
                margin: 0 auto;
                box-shadow: none;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Print Invoice</button>
    
    
<div class="print-btn" style="text-align:center; margin-bottom:15px;">
    <label for="payment_status">Select Payment Status: </label>
    <select id="payment_status">
        <option value="Paid">Paid</option>
        <option value="Not Paid" selected>Not Paid</option>
    </select>
</div>

    <div class="invoice-wrapper">
        <div class="watermark">FabTech.IT</div>

        <div class="invoice-container">
            <div class="header">
                <div class="company-info">
                    <h2>Fabtech.IT</h2>
                    <p>Turing Ideas Into Digital Reality</p>
                    <p><a href="https://fabtechit.com/" target="_blank">https://fabtechit.com/</a></p>
                </div>

                <div class="invoice-title">
                    <h1>INVOICE</h1>
                    <p>Date: {{ date('F j, Y', strtotime($invoice->created_at)) }}</p>
                    <p>Invoice #: {{ $invoice->invoice_number }}</p>
                    
                </div>
            </div>

            <div class="client-info">
                <div class="info-box">
                    <h3>Company Information</h3>
                    <div class="info-item"><strong>Address:</strong><span>RCWC+PV7, Kawlar Main Rd, Dhaka 1230, Bangladesh</span></div>
                    <div class="info-item"><strong>Phone:</strong><span>+8801873-523849</span></div>
                    <div class="info-item"><strong>Email:</strong><span>support@fabtechit.com, fabtechit8@gmail.com</span></div>
                </div>

                <div class="info-box">
                    <h3>Billed To</h3>
                    <div class="info-item"><strong>Name:</strong><span>{{ $invoice->customer_name }}</span></div>
                    <div class="info-item"><strong>Email:</strong><span>{{ $invoice->customer_email }}</span></div>
                    <div class="info-item"><strong>Phone:</strong><span>{{ $invoice->customer_phone }}</span></div>
                      <div class="info-item"><strong>Status:</strong><span id="payment_badge" class="status-badge status-notpaid">NOT PAID</span></div>
                    
                   
    </span>
                </div>
                
                
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $invoice->items }}</td>
                       <td>
    ৳{{ number_format($invoice->total_cost, 2) }}
    
</td>

                        
                    </tr>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-box">
                    <div class="total-row total">
                        <strong>Total Amount:</strong>
                        <span>৳{{ number_format($invoice->total_cost, 2) }} <span style="font-size:1.1em;">&#2547;</span></span>
                    </div>
                </div>
            </div>

            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line">Authorized Signature</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">Customer Signature</div>
                </div>
            </div>

            <div class="footer">
    <p>Thank you for your business! | Fabtech.IT</p>
    <p>Questions? Email: support@fabtechit.com | Call: +8801873-523849</p>
</div>

        </div>
    </div>
</body>
<script>
    const paymentSelect = document.getElementById('payment_status');
    const paymentBadge = document.getElementById('payment_badge');

    paymentSelect.addEventListener('change', function() {
        if(this.value === 'Paid'){
            paymentBadge.textContent = 'PAID';
            paymentBadge.classList.remove('status-notpaid');
            paymentBadge.classList.add('status-paid');
        } else {
            paymentBadge.textContent = 'NOT PAID';
            paymentBadge.classList.remove('status-paid');
            paymentBadge.classList.add('status-notpaid');
        }
    });
</script
</html>
