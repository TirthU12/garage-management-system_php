<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Test Rides - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        padding: 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    table th, table td {
        padding: 12px 15px;
        text-align: center;
    }

    table th {
        background-color: #007bff;
        color: #fff;
        font-weight: bold;
    }

    table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    table tr:hover {
        background-color: #e6f0ff;
        transition: 0.3s;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        transition: 0.3s;
    }

    .btn:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
    <div class="nav">
        <img src="{{ asset('images/home_logo.png') }}" alt="Garage Logo" class="image1">
        <div style="color: white;" class="nav-items">
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
        </div>
        <div class="nav-items">
            <button class="log" onclick="location.href='{{ route('logout') }}'">Logout</button>
        </div>
    </div>
    <h1>All Test Rides (Admin View)</h1>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
               
                <th>Customer Name</th>
                <th>Product Name</th>
                <th>Date</th>
                <th>Time</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($testRides as $ride)
                <tr>
                    <td>{{ $ride->person->name }}</td>
                    <td>{{ $ride->product->vehicle_name }}</td>
                    <td>{{ $ride->date }}</td>
                    <td>{{ $ride->time }}</td>
                   
                </tr>
            @endforeach
        </tbody>
    </table>

    
</body>
</html>
