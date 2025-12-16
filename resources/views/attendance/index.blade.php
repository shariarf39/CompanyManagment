<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - FabTech.IT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #2a3f54;
            --secondary: #e67e22;
            --light-bg: #f8fafc;
            --border: #e2e8f0;
            --text: #334155;
            --text-light: #64748b;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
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

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header h1 {
            color: var(--primary);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1 i {
            color: var(--secondary);
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #1a2533;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background: var(--secondary);
        }

        .btn-secondary:hover {
            background: #d35400;
        }

        .attendance-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .attendance-table thead {
            background: var(--primary);
            color: white;
        }

        .attendance-table th {
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }

        .attendance-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }

        .attendance-table tbody tr:last-child td {
            border-bottom: none;
        }

        .attendance-table tbody tr:hover {
            background: rgba(42, 63, 84, 0.03);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-present {
            background: rgba(39, 174, 96, 0.1);
            color: var(--success);
        }

        .status-absent {
            background: rgba(231, 76, 60, 0.1);
            color: var(--danger);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .action-btn i {
            font-size: 0.9rem;
        }

        .btn-checkout {
            background: rgba(230, 126, 34, 0.1);
            color: var(--secondary);
            border: 1px solid rgba(230, 126, 34, 0.3);
        }

        .btn-checkout:hover {
            background: rgba(230, 126, 34, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--border);
            margin-bottom: 20px;
        }

        .empty-state p {
            margin-top: 10px;
        }

        .filter-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .date-filter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .date-filter input {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                width: 100%;
                justify-content: space-between;
            }

            .attendance-table {
                display: block;
                overflow-x: auto;
            }

            .filter-controls {
                flex-direction: column;
                align-items: flex-start;
            }

            .date-filter {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-calendar-check"></i> Attendance Management</h1>
        <div class="header-actions">
            <a href="/employees" class="btn btn-secondary">
                <i class="fas fa-plus"></i> New Entry
            </a>
            <a href="/dashboard" class="btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="filter-controls">
        <form method="GET" action="/attendance" class="date-filter" style="display:flex; align-items:center; gap:10px;">
            <input type="date" name="date" value="{{ request('date') }}">
            <button type="submit" class="btn">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
        <div>
            <span>Total Records: {{ count($attendances) }}</span>
        </div>
    </div>

    @if(count($attendances) > 0)
    <table class="attendance-table">
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Employee Name</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
            <tr>
                <td>{{ $attendance->employee_id }}</td>
                <td>{{ $attendance->employee->name ?? 'N/A' }}</td>
                <td>{{ $attendance->check_in ? date('M j, Y g:i A', strtotime($attendance->check_in)) : '---' }}</td>
                <td>{{ $attendance->check_out ? date('M j, Y g:i A', strtotime($attendance->check_out)) : '---' }}</td>
                <td>
                    @if($attendance->check_out)
                    <span class="status-badge status-present">Completed</span>
                    @else
                    <span class="status-badge status-absent">Active</span>
                    @endif
                </td>
                <td>
                    @if(!$attendance->check_out)
                    <form method="POST" action="/attendance/check-out" style="display:inline;">
                        @csrf
                        <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">
                        <button type="submit" class="action-btn btn-checkout">
                            <i class="fas fa-sign-out-alt"></i> Check Out
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <h3>No Attendance Records Found</h3>
        <p>There are no attendance records for the selected date.</p>
        <a href="/attendance/create" class="btn">
            <i class="fas fa-plus"></i> Create New Entry
        </a>
    </div>
    @endif
</div>
</body>
</html>