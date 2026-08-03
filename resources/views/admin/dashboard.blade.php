<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>

<body>

<h1>Admin Dashboard</h1>


<div>
    <h3>Categories</h3>
    <p>{{ $stats['categories'] }}</p>
</div>


<div>
    <h3>Products</h3>
    <p>{{ $stats['products'] }}</p>
</div>


<div>
    <h3>Inventory Value</h3>
    <p>
        {{ number_format($stats['inventory_value']) }} VNĐ
    </p>
</div>


</body>
</html>