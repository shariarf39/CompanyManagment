<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS/Invoices - FabTech.IT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --primary-light: #34495e;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-bg: #f5f7fa;
            --card-bg: #ffffff;
            --border-color: #e0e0e0;
            --text-dark: #2c3e50;
            --text-medium: #5d6d7e;
            --text-light: #95a5a6;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
            line-height: 1.6;
            font-size: 14px;
        }

        .container {
            max-width: 1280px;
            margin: 20px auto;
            padding: 0 20px;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            color: var(--secondary-color);
            font-size: 24px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
            letter-spacing: -0.5px;
        }

        .logo-subtext {
            font-size: 12px;
            color: var(--text-light);
            margin-left: 8px;
            font-weight: 400;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .user-name {
            font-weight: 500;
            color: var(--text-dark);
        }

        /* Card Styles */
        .card {
            background-color: var(--card-bg);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i {
            color: var(--secondary-color);
        }

        .card-body {
            padding: 24px;
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
        }

        .summary-card.revenue {
            border-top: 4px solid var(--success-color);
        }

        .summary-card.cost {
            border-top: 4px solid var(--accent-color);
        }

        .summary-card.net {
            border-top: 4px solid var(--secondary-color);
        }

        .summary-title {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .summary-amount {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .summary-description {
            font-size: 12px;
            color: var(--text-light);
            margin-top: auto;
        }

        /* Form Styles */
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-medium);
            font-size: 13px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            font-size: 14px;
            transition: var(--transition);
            background-color: var(--card-bg);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 13px;
            gap: 6px;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-danger {
            background-color: var(--accent-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-warning {
            background-color: var(--warning-color);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e67e22;
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: #219653;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-medium);
        }

        .btn-outline:hover {
            background-color: var(--light-bg);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            background-color: var(--card-bg);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            text-align: left;
        }

        .table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-medium);
            font-size: 13px;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover td {
            background-color: rgba(52, 152, 219, 0.05);
        }

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background-color: rgba(39, 174, 96, 0.1);
            color: var(--success-color);
        }

        .badge-warning {
            background-color: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }

        .badge-danger {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--accent-color);
        }

        .badge-info {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--secondary-color);
        }

        /* List Styles */
        .item-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .item-list li {
            padding: 4px 0;
            font-size: 13px;
            color: var(--text-medium);
        }

        /* Action Buttons */
        .actions {
            display: flex;
            gap: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-icon {
            font-size: 48px;
            color: var(--text-light);
            margin-bottom: 16px;
        }

        .empty-text {
            color: var(--text-light);
            margin-bottom: 16px;
        }

        /* Utility Classes */
        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-success {
            color: var(--success-color);
        }

        .text-danger {
            color: var(--accent-color);
        }

        .text-warning {
            color: var(--warning-color);
        }

        .no-print {
            display: block;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            .print-section, .print-section * {
                visibility: visible;
            }
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                padding-bottom: 15px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .form-group {
                min-width: 100%;
            }
            
            .actions {
                flex-wrap: wrap;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <header class="header fade-in">
            <div class="logo">
                <i class="fas fa-cash-register logo-icon"></i>
                <div>
                    <span class="logo-text">FabTech.IT</span>
                    <span class="logo-subtext">POS System</span>
                </div>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span class="user-name">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <!-- Financial Summary Cards -->
        <div class="summary-cards fade-in">
            <div class="summary-card revenue">
                <div class="summary-title">
                    <i class="fas fa-money-bill-wave"></i>
                    Total Revenue
                </div>
                <div class="summary-amount text-success">
                  ৳{{ number_format($invoices->whereIn('transaction_type', ['Revenue', 'revenue'])->sum('total_cost'), 2) }}

                </div>
                <div class="summary-description">
                    Sum of all revenue invoices
                </div>
            </div>
            
            <div class="summary-card cost">
                <div class="summary-title">
                    <i class="fas fa-receipt"></i>
                    Total Costs
                </div>
                <div class="summary-amount text-danger">
                    ৳{{ number_format($invoices->where('transaction_type', 'cost')->sum('total_cost'), 2) }}
                </div>
                <div class="summary-description">
                    Sum of all cost invoices
                </div>
            </div>
            
            <div class="summary-card net">
                <div class="summary-title">
                    <i class="fas fa-calculator"></i>
                    Net Balance
                </div>
                <div class="summary-amount">
                    @php
                       $revenue = $invoices->filter(function ($invoice) {
    return strtolower($invoice->transaction_type) === 'revenue';
})->sum('total_cost');

$cost = $invoices->filter(function ($invoice) {
    return strtolower($invoice->transaction_type) === 'cost';
})->sum('total_cost');

$net = $revenue - $cost;

                    @endphp
                    ৳{{ number_format($net, 2) }}
                    <span style="font-size: 14px; color: {{ $net >= 0 ? 'var(--success-color)' : 'var(--accent-color)' }}">
                        ({{ $net >= 0 ? '+' : '' }}{{ number_format(($net / ($revenue ?: 1)) * 100, 2) }}%)
                    </span>
                </div>
                <div class="summary-description">
                    Revenue minus costs
                </div>
            </div>
        </div>

        <!-- Create Invoice Card -->
        <div class="card fade-in">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-file-invoice"></i>
                    Create New Invoice
                </h2>
            </div>
            <div class="card-body">
                <form method="POST" action="/invoices">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="Enter customer name" required>
                        </div>
                        <div class="form-group">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Enter company name">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_email" class="form-label">Customer Email</label>
                            <input type="email" id="customer_email" name="customer_email" class="form-control" placeholder="Enter email">
                        </div>
                        <div class="form-group">
                            <label for="customer_phone" class="form-label">Customer Phone</label>
                            <input type="text" id="customer_phone" name="customer_phone" class="form-control" placeholder="Enter phone number">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="items" class="form-label">Item Description</label>
                            <input type="text" id="items" name="items[]" class="form-control" placeholder="Enter item description" required>
                        </div>
                        <div class="form-group">
                            <label for="total_cost" class="form-label">Total Amount (৳)</label>
                            <input type="number" step="0.01" id="total_cost" name="total_cost" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label for="transaction_type" class="form-label">Transaction Type</label>
                            <select id="transaction_type" name="transaction_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="cost">Cost</option>
                                <option value="revenue">Revenue</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row" style="justify-content: flex-end; margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Invoices Table Card -->
        <div class="card fade-in">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-list"></i>
                    Invoice Records
                </h2>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice ID</th>
                                <th>Company</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Items</th>
                                <th class="text-right">Amount</th>
                                <th>Type</th>
                                <th class="no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($invoices) > 0)
                                @foreach($invoices as $invoice)
                                <tr>
                                    <td>#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $invoice->company_name ?? '—' }}</td>
                                    <td>{{ $invoice->customer_name }}</td>
                                    <td>
                                        @if($invoice->customer_email || $invoice->customer_phone)
                                            <div style="font-size: 12px; line-height: 1.4;">
                                                @if($invoice->customer_email)
                                                    <div><i class="fas fa-envelope" style="color: var(--text-light); margin-right: 4px;"></i> {{ $invoice->customer_email }}</div>
                                                @endif
                                                @if($invoice->customer_phone)
                                                    <div><i class="fas fa-phone" style="color: var(--text-light); margin-right: 4px;"></i> {{ $invoice->customer_phone }}</div>
                                                @endif
                                            </div>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <ul class="item-list">
                                            @foreach(json_decode($invoice->items, true) ?? [] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-right">{{ number_format($invoice->total_cost, 2) }} ৳</td>
                                    <td>
                                        @if(strtolower($invoice->transaction_type) === 'revenue')
                                            <span class="badge badge-success">Revenue</span>
                                        @else
                                            <span class="badge badge-info">Cost</span>
                                        @endif
                                    </td>
                                    <td class="no-print">
                                        <div class="actions">
                                            <a href="/invoices/{{ $invoice->id }}/print" target="_blank" class="btn btn-outline btn-sm">
                                                <i class="fas fa-print"></i> Print
                                            </a>
                                            @if(auth()->user()->is_admin)
                                                <a href="/invoices/{{ $invoice->id }}/edit" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form method="POST" action="/invoices/{{ $invoice->id }}/delete" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fas fa-file-invoice"></i>
                                            </div>
                                            <h3 class="empty-text">No invoices found</h3>
                                            <p>Create your first invoice using the form above</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>