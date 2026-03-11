<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible=IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - GaragePro</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <!-- Header -->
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
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = "{{ route('login.form') }}";
            }
        }
    </script>

    <!-- Appointment Form -->
    <section class="book-appointment">
        <h1>Book an Appointment</h1>
        <p>Schedule your service appointment quickly and easily using the form below.</p>

        @if(session('success'))
            <div style="color: green; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('appointment.store') }}" method="POST" class="appointment-form">
            @csrf
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @error('name') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
                @error('email') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
                @error('phone') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="service">Select Service:</label>
                <select id="service" name="service" required>
                    <option value="Oil Change">Oil Change</option>
                    <option value="Tire Rotation">Tire Rotation</option>
                    <option value="Brake Inspection">Brake Inspection</option>
                    <option value="Engine Diagnostics">Engine Diagnostics</option>
                    <option value="Battery Replacement">Battery Replacement</option>
                    <option value="AC Repair">AC Repair</option>
                </select>
                @error('service') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="date">Preferred Date:</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}">
                @error('date') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="time">Preferred Time:</label>
                <input type="time" id="time" name="time" value="{{ old('time') }}">
                @error('time') <small style="color:red;">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn">Book Appointment</button>
        </form>
    </section>

    <footer class="footer">
        <p>&copy; 2024 Garage - All Rights Reserved.</p>
    </footer>
</body>

</html>