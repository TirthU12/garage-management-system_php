<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome To Our Garage</title>

    <link rel="stylesheet" href="{{ asset('css/style_home.css') }}">
    <link rel="shortcut icon" href="{{ asset('Images/home_logo.png') }}" type="image/x-icon">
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

    <div class="main">
        <div class="content">
            <h1>Best Car Repair & Maintenance</h1>
            <h2>One-Click Away Services Are Here!</h2>
            <p style="font-size: 20px;">Get better savings plus trusted car repair mechanics.</p>

            <button onclick="location.href='{{ route('appointment.form') }}'">Book an Appointment</button>
        </div>

        <div class="content2">
            <img src="{{ asset('Images/workers.png') }}" alt="Workers" style="width: 100%; height: auto;">
        </div>
    </div>

    <section>
        <p>Car Repair & Services</p>
    </section>

    <section class="section2">
        <div class="centered"><img src="{{ asset('Images/periodicservices1.jpg') }}"
                alt="Periodic Services"><br><span>Periodic Services</span></div>
        <div class="centered"><img src="{{ asset('Images/batteries3.jpg') }}" alt="Batteries"><br><span>Batteries</span>
        </div>
        <div class="centered"><img src="{{ asset('Images/acservicerepair5.jpg') }}" alt="AC Services"><br><span>AC
                Services</span></div>
        <div class="centered"><img src="{{ asset('Images/dentingpainting2.jpg') }}"
                alt="Denting Painting"><br><span>Denting Painting</span></div>
        <div class="centered"><img src="{{ asset('Images/Engine_Decarbonization.png') }}"
                alt="Engine Decarbonization"><br><span>Engine Decarbonization</span></div>
        <div class="centered"><img src="{{ asset('Images/detailingservices8.jpg') }}"
                alt="Detailing Services"><br><span>Detailing Services</span></div>
        <div class="centered"><img src="{{ asset('Images/insuranceclaims7.jpg') }}"
                alt="Insurance Claims"><br><span>Insurance Claims</span></div>
        <div class="centered"><img src="{{ asset('Images/tyreswheels6.jpg') }}" alt="Tyres And Wheels"><br><span>Tyres
                And Wheels</span></div>
        <div class="centered"><img src="{{ asset('Images/windshieldglass10.jpg') }}"
                alt="Windshield And Glass"><br><span>Windshield And Glass</span></div>
        <div class="centered"><img src="{{ asset('Images/lightsfitments11.jpg') }}"
                alt="Lights Fitments"><br><span>Lights Fitments</span></div>
        <div class="centered"><img src="{{ asset('Images/customservices9.jpg') }}"
                alt="Custom Services"><br><span>Custom Services</span></div>
        <div class="centered"><img src="{{ asset('Images/carspacleaning4.jpg') }}"
                alt="Car Spa And Cleaning"><br><span>Car Spa And Cleaning</span></div>
    </section>

    <div class="static">
        <h2 style="font-weight: bold; font-size: 36px;">Book Reliable and Certified Car Garage Near Me with MMC Garage,
            Save Money</h2>
        <p style="font-size: 20px; text-align: justify; line-height: 1.5;">
            Providing quality, convenient and cost-effective car repair and maintenance services near your location is
            one of the primary objectives of MMC Garage.
            We are redefining the way of getting your car repaired and offer you a hassle-free experience...
        </p>
    </div>

    <section class="brand">
        <p>Brands We Serve</p>
    </section>

    <div class="logo">
        <div class="logo_car"><img src="{{ asset('Images/LandRover.png') }}" alt="Land Rover"></div>
        <div class="logo_car"><img src="{{ asset('Images/Mercedes.png') }}" alt="Mercedes"></div>
        <div class="logo_car"><img src="{{ asset('Images/download.jpg') }}" alt="Download"></div>
        <div class="logo_car"><img src="{{ asset('Images/Skoda_New.png') }}" alt="Skoda"></div>
        <div class="logo_car"><img src="{{ asset('Images/toyota.png') }}" alt="Toyota"></div>
        <div class="logo_car"><img src="{{ asset('Images/Volkswagen_New.png') }}" alt="Volkswagen"></div>
        <div class="logo_car"><img src="{{ asset('Images/Nissan_Old.png') }}" alt="Nissan"></div>
        <div class="logo_car"><img src="{{ asset('Images/ferrari2.png') }}" alt="Ferrari"></div>
        <div class="logo_car"><img src="{{ asset('Images/lamborghini.png') }}" alt="Lamborghini"></div>
        <div class="logo_car"><img src="{{ asset('Images/porsche.jpg') }}" alt="Porsche"></div>
        <div class="logo_car"><img src="{{ asset('Images/jaguar.png') }}" alt="Jaguar"></div>
        <div class="logo_car"><img src="{{ asset('Images/rolls_royce.jpg') }}" alt="Rolls Royce"></div>
    </div>

    <div class="ser_name">
        <p>Before & After Photos</p>
    </div>

    <div class="service">
        <div class="photo"><img src="{{ asset('Images/car-wash-before-after.jpg') }}" alt="Before After 1"></div>
        <div class="photo"><img src="{{ asset('Images/car-door-before-after-washing-260nw-1707575944.webp') }}"
                alt="Before After 2"></div>
        <div class="photo"><img src="{{ asset('Images/CarInt.jpg') }}" alt="Before After 3"></div>
        <div class="photo"><img src="{{ asset('Images/before-after-car-cleaning-sedan.jpg') }}" alt="Before After 4">
        </div>
    </div>

    <div class="gallary">
        <p></p>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Garage - All Rights Reserved.</p>
    </footer>

</body>
</html>