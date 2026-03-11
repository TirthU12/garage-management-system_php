<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width" />
    <title>Seller Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); /* Seller gradient */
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
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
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
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(246, 211, 101, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(246, 211, 101, 0.6);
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
            background: linear-gradient(135deg, #fef9c3 0%, #fcd34d 100%);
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
            color: #f59e0b;
            font-size: 36px;
            font-weight: 700;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #f6d36515 0%, #fda08515 100%);
            padding: 25px 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            border-left: 5px solid #f6d365;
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
            border-bottom: 3px solid #f6d365;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Seller Dashboard</h2>

        <div class="welcome-banner">
            <p>Welcome, {{ session('person_name') }}!</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Products</h3>
               
                <div class="stat-value">{{ $totalProducts }}</div>
            </div>
            <div class="stat-card">
                <h3>Products Sold</h3>
                <div class="stat-value">{{ $productsSold }}</div>
            </div>
        </div>

        <h3 class="section-title">Quick Actions</h3>

        <div style="margin-top: 20px;">
            <div class="dashboard-links">
               <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>

                <a href="{{ route('seller.products') }}" class="btn btn-primary">View Products</a>

            </div>
        </div>
    </div>
</body>
</html>
