<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 60px 50px;
        }

        h2 {
            color: #333;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        p {
            color: #666;
            font-size: 20px;
            margin-bottom: 50px;
            font-weight: 500;
        }

        .dashboard-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 20px 35px;
            text-decoration: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }

        .btn-info {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(54, 209, 220, 0.4);
        }

        .btn-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(54, 209, 220, 0.6);
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 2px solid #f0f0f0;
        }

        .stat-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
        }

        .stat-card h3 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .stat-value {
            color: #667eea;
            font-size: 36px;
            font-weight: 700;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            padding: 25px 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            border-left: 5px solid #667eea;
        }

        .welcome-banner p {
            margin: 0;
            color: #333;
            font-size: 18px;
        }

        .section-title {
            color: #333;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>

        <div class="welcome-banner">
            <p>Welcome, {{ session('person_name') }}!</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="stat-value">{{ $totalBookings }}</div>
            </div>
            <div class="stat-card">
                <h3>Total Customers</h3>
                <div class="stat-value">{{ $totalCustomers }}</div>
            </div>
             <div class="stat-card">
                <h3>Total Seller</h3>
                <div class="stat-value">{{ $totalSeller }}</div>
            </div>
        </div>

        <h3 class="section-title">Quick Actions</h3>

        <div style="margin-top: 20px;">
            <div class="dashboard-links">
                <a href="{{ route('appointments.all') }}" class="btn btn-info">View All Bookings</a>

                <a href="{{ route('customers.all') }}" class="btn btn-info">View All Customers</a>

                <a href="{{ route('sellers.all') }}" class="btn btn-info">View All Seller</a>
                <a href="{{ route('admin.testrides.all') }}" class="btn btn-info">View All Test Drive's</a>
            </div>
        </div>
    </div>
</body>
</html>
