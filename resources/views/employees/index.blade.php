<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management | FabTech.IT</title>
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2c3e50;
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --success: #2ecc71;
            --text: #34495e;
            --text-light: #7f8c8d;
            --border: #ecf0f1;
            --bg: #f8f9fa;
            --white: #ffffff;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg);
            margin: 0;
            color: var(--text);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            background: var(--white);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
        }
        
        .nav-links a {
            color: var(--text);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .nav-links a.logout {
            color: var(--danger);
        }
        
        .nav-links a.logout:hover {
            color: var(--danger-dark);
        }
        
        h1 {
            color: var(--secondary);
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 28px;
        }
        
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 15px;
            transition: border 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            border: none;
            font-size: 15px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }
        
        .btn-danger:hover {
            background-color: var(--danger-dark);
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: var(--secondary);
            color: var(--white);
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover td {
            background-color: rgba(52, 152, 219, 0.05);
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .form-inline {
            display: inline;
            margin: 0;
            padding: 0;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 15px;
            }
            
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .nav-links {
                flex-direction: column;
                gap: 10px;
                width: 100%;
            }
            
            .actions {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <nav>
        <div class="brand">
            <h1 style="margin: 0; font-size: 24px;">FabTech.IT</h1>
        </div>
        <div class="nav-links">
            <a href="/dashboard">Dashboard</a>
            <a href="/employees" style="color: var(--primary);">Employees</a>
            <a href="/attendance">Attendance</a>
            <a href="/invoices">Invoices</a>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </nav>

    <h1>Employee Management</h1>
    
    <!-- Success message placeholder -->
    <!-- <div class="alert alert-success">
        Employee added successfully!
    </div> -->
    
    <div class="card">
        <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: var(--secondary);">Add New Employee</h2>
        <form method="POST" action="/employees">
            @csrf
            <div class="form-group">
                <label for="name">Employee Name</label>
                <input type="text" id="name" name="name" placeholder="Enter employee name" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Employee</button>
        </form>
    </div>
    
    <div class="card">
        <h2 style="margin-top: 0; margin-bottom: 20px; font-size: 20px; color: var(--secondary);">Employee List</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td class="actions">
                        <form method="POST" action="/attendance/check-in" class="form-inline">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <button type="submit" class="btn btn-primary btn-sm">Check In</button>
                        </form>
                        <form method="POST" action="/employees/{{ $employee->id }}/delete" class="form-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>