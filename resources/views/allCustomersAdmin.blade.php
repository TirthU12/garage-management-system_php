<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width" />
    <title>All Customers</title>
    <link href="{{ asset('css/style_home.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .container {
            padding: 20px 40px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .data-table th {
            background-color: #f2f2f2;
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

    <div class="container">
        <h1>All Registered Customers</h1>

        @if ($customers->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No customers found.</p>
        @endif
    </div>
</body>
</html>
