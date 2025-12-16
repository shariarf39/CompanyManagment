<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All View - FabTech.IT</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6fa; margin: 0; }
        .container { max-width: 1200px; margin: 40px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 2px 12px #ccc; }
        h1 { color: #2a3f54; margin-bottom: 30px; }
        section { margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #eaeaea; padding: 10px; text-align: left; }
        th { background: #f4f6fa; color: #2a3f54; }
        .nav { margin-bottom: 30px; }
        .nav a { text-decoration: none; color: #fff; background: #2a3f54; padding: 10px 24px; border-radius: 6px; font-weight: 500; margin-right: 10px; }
        .nav a:hover { background: #1a2533; }
    </style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="/dashboard">Dashboard</a>
        <a href="/employees">Employees</a>
        <a href="/attendance">Attendance</a>
        <a href="/invoices">Invoices</a>
        <a href="/logout" style="background:#e74c3c;">Logout</a>
    </div>
    <h1>All View</h1>
    <section>
        <h2>Employees</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th></tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr><td>{{ $employee->id }}</td><td>{{ $employee->name }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>
    <section>
        <h2>Attendance</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Employee</th><th>Check In</th><th>Check Out</th></tr>
            </thead>
            <tbody>
                @foreach($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->id }}</td>
                    <td>{{ $attendance->employee->name ?? '' }}</td>
                    <td>{{ $attendance->check_in }}</td>
                    <td>{{ $attendance->check_out }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>
    <section>
        <h2>Invoices</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Company</th><th>Customer</th><th>Items</th><th>Total Cost</th></tr>
            </thead>
            <tbody>
                @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->id }}</td>
                    <td>{{ $invoice->company_name }}</td>
                    <td>{{ $invoice->customer_name }}</td>
                    <td>{{ is_string($invoice->items) ? implode(', ', json_decode($invoice->items, true) ?? []) : $invoice->items }}</td>
                    <td>{{ $invoice->total_cost }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>
</body>
</html>
