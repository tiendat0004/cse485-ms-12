<!DOCTYPE html>
<html>

<head>
    <title>Products</title>
</head>


<body>


<h1>Product List</h1>


@if(session('success'))

<p style="color:green">
    {{ session('success') }}
</p>

@endif



<a href="/admin/products/create">
    + Thêm sản phẩm
</a>


<br><br>



<table border="1" cellpadding="10">


<tr>

    <th>ID</th>

    <th>Name</th>

    <th>Category</th>

    <th>SKU</th>

    <th>Price</th>

    <th>Qty</th>

    <th>Action</th>

</tr>




@foreach($products as $product)


<tr>


<td>
{{ $product->id }}
</td>


<td>
{{ $product->name }}
</td>


<td>
{{ $product->category?->name }}
</td>


<td>
{{ $product->sku }}
</td>


<td>
{{ $product->price }}
</td>


<td>
{{ $product->qty }}
</td>



<td>


<a href="/admin/products/{{ $product->id }}/edit">
    Sửa
</a>



|



<form method="POST"
action="/admin/products/{{ $product->id }}"
style="display:inline">


@csrf

@method('DELETE')


<button onclick="return confirm('Xóa sản phẩm này?')">

Xóa

</button>


</form>



</td>



</tr>


@endforeach



</table>


<br>


{{ $products->links() }}



</body>

</html>