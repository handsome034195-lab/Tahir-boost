<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{font-family:Arial;background:#f5f7fa;padding:20px}
        .box{max-width:500px;margin:auto;background:white;padding:25px;border-radius:12px}
        h2{margin-bottom:20px}
        label{display:block;margin-top:15px;font-weight:bold}
        input{width:100%;box-sizing:border-box;padding:12px;margin-top:6px;border:1px solid #ccc;border-radius:6px}
        button{width:100%;margin-top:20px;padding:13px;background:#16a34a;color:white;border:0;border-radius:6px;font-size:16px}
        .error{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px;margin-bottom:15px}
        .success{background:#dcfce7;color:#166534;padding:10px;border-radius:6px;margin-bottom:15px}
    </style>
</head>
<body>
<div class="box">

<h2>Create Order</h2>

@if(session('error'))
<div class="error">{{ session('error') }}</div>
@endif

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="error">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<form method="POST" action="{{ route('orders.store') }}">
@csrf

<label>Service</label>
<select name="service" required>
    <option value="">Select Service</option>

    @foreach($services as $service)
        <option value="{{ $service->id }}"
            {{ old('service') == $service->id ? 'selected' : '' }}>
            {{ $service->name }}
        </option>
    @endforeach
</select>
<label>Link</label>
<input type="url" name="link" value="{{ old('link') }}" required>

<label>Quantity</label>
<input type="number" name="quantity" value="{{ old('quantity') }}" min="1" required>

<label>Price</label>
<input type="number" name="price" value="{{ old('price') }}" min="1" step="0.01" required>

<button type="submit">Create Order</button>

</form>
</div>
</body>
</html>
