<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - GaragePro</title>
    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">
    <style>
        .book-appointment {
            max-width: 600px;
            margin: 60px auto 100px auto;
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .book-appointment h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus, select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
            outline: none;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .book-appointment a {
            display: inline-block;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .book-appointment a:hover {
            color: #388E3C;
        }
    </style>
</head>
<body>
    <div class="nav">
        <img src="{{ asset('Images/home_logo.png') }}" alt="" class="image1">
        <div style="color: white;" class="nav-items"><a href="#">Home</a></div>
        <div style="color: white;" class="nav-items"><a href="#">Our Team</a></div>
        <div style="color: white;" class="nav-items"><a href="#">Our Services</a></div>
        <div style="color: white;" class="nav-items"><a href="#">About Us</a></div>
        <div style="color: white;" class="nav-items"><a href="{{ route('appointments.all') }}">My Bookings</a></div>
        <div class="nav-items"><button class="log" onclick="logout()">Logout</button></div>
    </div>

    <script>
        function logout() {
            if (confirm("Are You Sure.\nYou Want To Logout?")) {
                window.location.href = "{{ route('logout') }}";
            }
        }
    </script>

    <div class="book-appointment">
        <h2>Edit Appointment</h2>

        <form method="POST" action="{{ route('appointment.update', $appointment->id) }}">
            @csrf
            @method('PUT')

            <input type="hidden" name="user_id" value="{{ session('person_id') }}">

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $appointment->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $appointment->email) }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $appointment->phone) }}" required>
            </div>

            <div class="form-group">
                <label for="service">Service</label>
                <select id="service" name="service" required>
                    @php
                        $services = ['Oil Change','Tire Rotation','Brake Inspection','Engine Diagnostics','Battery Replacement','AC Repair'];
                    @endphp
                    @foreach($services as $service)
                        <option value="{{ $service }}" {{ $appointment->service == $service ? 'selected' : '' }}>{{ $service }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="{{ old('date', $appointment->date) }}" required>
            </div>

            <div class="form-group">
                <label for="time">Time</label>
                <input type="time" id="time" name="time" value="{{ old('time', $appointment->time) }}" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>

        <div>
            <a href="{{ route('appointments.all') }}">Back to My Bookings</a>
        </div>
    </div>
</body>
</html>
