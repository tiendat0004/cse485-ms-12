<!DOCTYPE html>
<html>

<head>
    <title>Edit Product</title>
</head>


<body>


<h1>Sửa sản phẩm</h1>



<form method="POST"
action="/admin/products/{{ $product->id }}">


@csrf

@method('PUT')



Category:

<br>

<select name="category_id">


@foreach($categories as $category)


<option value="{{ $category->id }}"

@if(old('category_id', $product->category_id) == $category->id)

selected

@endif

>

{{ $category->name }}

</option>


@endforeach


</select>


<br><br>



SKU:

<br>

<input 
type="text"
name="sku"
value="{{ old('sku',$product->sku) }}">


<br><br>



Name:

<br>

<input 
type="text"
name="name"
value="{{ old('name',$product->name) }}">


<br><br>



Price:

<br>

<input 
type="number"
name="price"
value="{{ old('price',$product->price) }}">


<br><br>



Qty:

<br>

<input 
type="number"
name="qty"
value="{{ old('qty',$product->qty) }}">


<br><br>



Description:

<br>

<textarea name="description">{{ old('description',$product->description) }}</textarea>


<br><br>



<button>
Lưu thay đổi
</button>


</form>


</body>

</html>