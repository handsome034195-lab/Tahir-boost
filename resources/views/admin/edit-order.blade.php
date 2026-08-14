<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
</head>
<body>

<h2>Edit Order</h2>

<form action="/orders/update/{{ $order->id }}" method="POST">
    @csrf

    <label>Service</label><br>
    <input type="text" name="service" value="{{ $order->service }}"><br><br>

    <label>Link</label><br>
    <input type="text" name="link" value="{{ $order->link }}"><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" value="{{ $order->quantity }}"><br><br>

    <label>Price</label><br>
    <input type="number" name="price" value="{{ $order->price }}"><br><br>

    <button type="submit">Update Order</button>
</form>

<br>
<a href="/orders">Back to Orders</a>

</body>
</html>
