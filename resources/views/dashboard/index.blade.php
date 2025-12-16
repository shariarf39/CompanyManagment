<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FabTech.IT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2a3f54;
            --secondary: #e67e22;
            --accent: #3498db;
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
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .header-left h1 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .header-left p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .nav {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .nav a {
            text-decoration: none;
            color: white;
            background: var(--primary);
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav a:hover {
            background: #1a2533;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .nav a i {
            font-size: 1.1rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card h2 {
            color: var(--primary);
            font-size: 1.3rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border);
        }
        
        .quick-actions ul {
            list-style: none;
            padding: 0;
        }
        
        .quick-actions li {
            margin-bottom: 12px;
        }
        
        .quick-actions a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .quick-actions a:hover {
            background: var(--light-bg);
            color: var(--primary);
            padding-left: 15px;
        }
        
        .quick-actions i {
            color: var(--secondary);
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: var(--light-bg);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: var(--text-light);
            font-size: 0.85rem;
        }
        
        .admin-section {
            background: rgba(230, 126, 34, 0.1);
            border-left: 4px solid var(--secondary);
            padding: 20px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 40px;
        }
        
        .admin-section h2 {
            color: var(--secondary);
            font-size: 1.4rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-section ul {
            list-style: none;
            padding: 0;
        }
        
        .admin-section li {
            margin-bottom: 12px;
        }
        
        .admin-section a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .admin-section a:hover {
            background: rgba(42, 63, 84, 0.1);
        }
        
        .admin-section i {
            color: var(--secondary);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .nav {
                flex-direction: column;
                gap: 10px;
            }
            
            .nav a {
                width: 100%;
                justify-content: center;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="container">
    <header>
        <div class="header-left">
            <h1>FabTech.IT Admin Dashboard</h1>
            <p>Manage your business operations efficiently</p>
        </div>
        <div class="user-profile">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <div style="font-size:0.8rem; color:var(--text-light)">{{ auth()->user()->is_admin ? 'Admin' : 'Staff' }}</div>
            </div>
        </div>
    </header>
    
    <nav class="nav">
        <a href="/employees"><i class="fas fa-users"></i> Employees</a>
        <a href="/attendance"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="/invoices"><i class="fas fa-receipt"></i> POS/Invoices</a>
        <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
    
    @if(auth()->user()->is_admin)
    <div class="admin-section">
        <h2><i class="fas fa-lock"></i> Admin Access</h2>
        <ul>
            <li><a href="/employees"><i class="fas fa-user-cog"></i> Manage Employees (Delete/Update)</a></li>
            <li><a href="/invoices"><i class="fas fa-file-invoice-dollar"></i> Manage Invoices (Delete/Print)</a></li>
            <li><a href="#"><i class="fas fa-user-shield"></i> User Management (coming soon)</a></li>
        </ul>
    </div>
    @endif
    
    <div class="dashboard-grid">
        <div class="card quick-actions">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <ul>
                <li><a href="/employees"><i class="fas fa-user-plus"></i> Add New Employee</a></li>
                <li><a href="/attendance"><i class="fas fa-clock"></i> Check Today's Attendance</a></li>
                <li><a href="/invoices/create"><i class="fas fa-plus-circle"></i> Create New Invoice</a></li>
                <li><a href="/invoices"><i class="fas fa-search"></i> View Recent Invoices</a></li>
            </ul>
        </div>
        
      
    </div>
</div>
</body>
</html>