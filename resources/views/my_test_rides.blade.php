<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Test Rides</title>
    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-top: 100px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .cancel-btn {
            background-color: #ff4d4f;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-btn:hover {
            background-color: #d9363e;
        }

        .status-pending {
            color: #ffa500;
            font-weight: bold;
        }

        .status-confirmed {
            color: #28a745;
            font-weight: bold;
        }

        .status-cancelled {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="nav">
        <img src="{{ asset('Images/home_logo.png') }}" alt="Home Logo" class="image1">
        <div style="color: white;" class="nav-items"><a href="{{ route('home') }}">Home</a></div>

        <div style="color: white;" class="nav-items">
            <a href="{{ route('appointments.my') }}" class="btn btn-primary">My Services Appointments</a>

        </div>
        <div style="color: white;" class="nav-items"><a href="{{ route("cars.all") }}">Cars</a></div>
        <div style="color: white;" class="nav-items"><a href="{{ route('test_ride.my') }}">My Test Drive's</a></div>
        <div class="nav-items">
            <button class="log" onclick="location.href='{{ route('logout') }}'">Logout</button>
        </div>

    </div>

    <h1>My Test Rides</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if($rides->isEmpty())
        <p style="text-align:center;">You have not booked any test rides yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Car</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rides as $ride)
                    <tr>
                        <td>{{ $ride->product->vehicle_name }}</td>
                        <td>{{ $ride->date }}</td>
                        <td>{{ $ride->time }}</td>
                        <td class="status-{{ strtolower($ride->status) }}">{{ $ride->status }}</td>
                        <td>
                            @if($ride->status != 'Cancelled')
                                <a href="{{ route('test_ride.cancel', $ride->id) }}" class="cancel-btn"
                                    onclick="return confirm('Are you sure you want to cancel this test ride?')">Cancel</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('products.all') }}">← Back to Cars</a>
</body>

</html>