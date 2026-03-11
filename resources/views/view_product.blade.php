<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products</title>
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

        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .data-table th {
            background-color: #f2f2f2;
        }

        img.product-image {
            width: 100px;
            height: 60px;
            object-fit: cover;
        }

        .btn-back {
            margin-bottom: 20px;
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #5a67d8;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ route('seller.dashboard') }}" class="btn-back">Back to Dashboard</a>
        <div class="nav-items">
            <button class="log" onclick="location.href='{{ route('logout') }}'">Logout</button>
        </div>

        <h1>My Products</h1>

        @if ($products->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Vehicle Name</th>
                        <th>Kms Run</th>
                        <th>Owner</th>
                        <th>Years</th>
                        <th>Price</th>
                        <th>Number Plate</th>
                        <th>RC Book Number</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <img class="product-image" src="data:image/jpeg;base64,{{ base64_encode($product->image) }}"
                                    alt="Vehicle Image">
                            </td>
                            <td>{{ $product->vehicle_name }}</td>
                            <td>{{ $product->kms_run }}</td>
                            <td>{{ $product->owner }}</td>
                            <td>{{ $product->years }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->number_plate }}</td>
                            <td>{{ $product->rc_book_number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No products added yet.</p>
        @endif
    </div>
</body>

</html>