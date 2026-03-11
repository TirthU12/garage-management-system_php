<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">
    <link rel="shortcut icon" href="{{ asset('Images/home_logo.png') }}" type="image/x-icon">
    <title>All Cars</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .car-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .car-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }

        .car-card:hover {
            transform: translateY(-5px);
        }

        .car-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #eee;
        }

        .car-info {
            padding: 15px;
        }

        .car-info h2 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #007bff;
        }

        .car-info p {
            margin: 5px 0;
            color: #555;
        }

        .book-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: #007bff;
            color: white;
            padding: 10px;
            text-decoration: none;
            font-weight: bold;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .book-btn:hover {
            background: #0056b3;
        }

        .alert {
            text-align: center;
            margin: 15px auto;
            width: 60%;
            padding: 12px;
            border-radius: 5px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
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


    {{-- Success or error messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <h1>Available Cars for Test Ride</h1>

    <div class="car-list">
        @foreach($products as $car)
            <div class="car-card">
                @if($car->image)
                    <img src="data:image/jpeg;base64,{{ base64_encode($car->image) }}" alt="Car Image">
                @else
                    <img src="{{ asset('Images/default_car.jpg') }}" alt="Default Car">
                @endif

                <div class="car-info">
                    <h2>{{ $car->vehicle_name }}</h2>
                    <p><b>Kms Run:</b> {{ $car->kms_run }} km</p>
                    <p><b>Owner:</b> {{ $car->owner }}</p>
                    <p><b>Years Used:</b> {{ $car->years }}</p>
                    <p><b>Price:</b> ₹{{ number_format($car->price, 2) }}</p>
                </div>

                {{-- Book test ride button --}}
                <a href="{{ route('test_ride.create', $car->id) }}" class="book-btn">Book Test Ride</a>
            </div>
        @endforeach
    </div>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = "{{ url('/logout') }}";
            }
        }
    </script>
</body>

</html>