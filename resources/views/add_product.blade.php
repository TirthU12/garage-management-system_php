<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="{{ asset('css/style_home.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .product-form {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .product-form h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #36d1dc;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background-color: #5b86e5;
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
    <a href="{{ route('seller.dashboard') }}" class="btn-back">Back to Dashboard</a>
    <div class="nav-items">
        <button class="log" onclick="location.href='{{ route('logout') }}'">Logout</button>
    </div>
    <div class="product-form">

        <h2>Add New Product</h2>


        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="image">Vehicle Image</label>
                <input type="file" name="image" id="image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label for="vehicle_name">Vehicle Name</label>
                <input type="text" name="vehicle_name" id="vehicle_name" required>
            </div>

            <div class="form-group">
                <label for="kms_run">Kms Run</label>
                <input type="number" name="kms_run" id="kms_run" required>
            </div>

            <div class="form-group">
                <label for="owner">Owner</label>
                <select name="owner" id="owner" required>
                    <option value="1st owner">1st Owner</option>
                    <option value="2nd owner">2nd Owner</option>
                </select>
            </div>

            <div class="form-group">
                <label for="years">Years</label>
                <input type="number" name="years" id="years" required>
            </div>

            <div class="form-group">
                <label for="price">Price (₹)</label>
                <input type="number" name="price" id="price" required>
            </div>

            <div class="form-group">
                <label for="number_plate">Number Plate</label>
                <input type="text" name="number_plate" id="number_plate" required>
            </div>

            <div class="form-group">
                <label for="rc_book_number">RC Book Number</label>
                <input type="text" name="rc_book_number" id="rc_book_number" required>
            </div>

            <input type="hidden" name="seller_id" value="{{ session('person_id') }}">

            <div class="form-group">
                <button type="submit" class="btn-submit">Add Product</button>
            </div>
        </form>
    </div>

</body>

</html>