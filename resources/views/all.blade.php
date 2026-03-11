<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - GaragePro</title>
    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">
    <style>
        .bookings-container {
            padding: 20px 40px;
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .bookings-table th,
        .bookings-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .bookings-table th {
            background-color: #f2f2f2;
        }

        .no-bookings {
            text-align: center;
            margin-top: 50px;
        }

        .action-btn {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }

        .cancel-btn {
            background-color: #f44336;
            color: white;
        }

        .action-btn:hover {
            opacity: 0.8;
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


    <script>
        function logout() {
            if (confirm("Are You Sure.\nYou Want To Logout?")) {
                window.location.href = "{{ route('logout') }}";
            }
        }
    </script>

    <div class="bookings-container">
        <h1>My Bookings</h1>

        @if($appointments->count())
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $item)
                        <tr>
                            <td>{{ $item->service }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</td>
                            <td>{{ $item->time }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->phone }}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                @if($item->status == 'Scheduled')
                                    <a href="{{ route('appointment.edit', $item->id) }}" class="action-btn edit-btn">Edit</a>
                                    <a href="{{ route('appointment.cancel', $item->id) }}" class="action-btn cancel-btn"
                                        onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                                @else
                                    <p>No Action Needed</p>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-bookings">
                <p>You have no scheduled appointments.</p>
                <p><a href="{{ route('appointment.form') }}">Click here to book a new appointment.</a></p>
            </div>
        @endif
    </div>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} - Garage - All Rights Reserved.</p>
    </footer>
</body>

</html>