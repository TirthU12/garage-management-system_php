<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Customer Bookings</title>
    <link href="{{ asset('css/style_home.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .bookings-container {
            padding: 20px 40px;
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .bookings-table th, .bookings-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .bookings-table th {
            background-color: #f2f2f2;
        }

        .action-btn {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            color: white;
            text-decoration: none;
        }

        .edit-btn {
            background-color: #4CAF50; /* Green */
        }
    </style>
</head>
<body>
    <div class="nav">
        <img src="{{ asset('images/home_logo.png') }}" alt="Garage Logo" class="image1">
        <div style="color: white;" class="nav-items"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></div>
        <div class="nav-items">
            <button class="log" onclick="if(confirm('Are you sure you want to logout?')) { location.href='{{ route('logout') }}' }">
                Logout
            </button>
        </div>
    </div>

    <div class="bookings-container">
        <h1>All Customer Bookings</h1>

        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointments as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->service }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->time)->format('H:i') }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            @if ($item->status === 'Scheduled')
                                <a href="{{ route('appointment.markdone', $item->id) }}" class="action-btn edit-btn">Service Done</a>
                            @else
                                <p>No Action Needed</p>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
