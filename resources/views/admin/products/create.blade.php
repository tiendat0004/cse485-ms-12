<!DOCTYPE html>
<html>

<head>
    <title>Create Product</title>
</head>


<body>


<h1>
Thêm sản phẩm
</h1>



@if($errors->any())

<div style="color:red">

<ul>

@foreach($errors->all() as $error)

<li>
{{ $error }}
</li>

@endforeach

</ul>

</div>

@endif




<form method="POST"
action="/admin/products">


@csrf



<label>
Category
</label>

<br>


<select name="category_id">


<option value="">
-- Chọn category --
</option>


@foreach($categories as $category)


<option value="{{ $category->id }}"
{{ old('category_id') == $category->id ? 'selected' : '' }}>


{{ $category->name }}


</option>


@endforeach


</select>



<br><br>


<label>
SKU
</label>

<br>


<input 
type="text"
name="sku"
value="{{ old('sku') }}">



<br><br>



<label>
Name
</label>

<br>


<input
type="text"
name="name"
value="{{ old('name') }}">



<br><br>



<label>
Price
</label>

<br>


<input
type="number"
name="price"
value="{{ old('price') }}">



<br><br>



<label>
Qty
</label>

<br>


<input
type="number"
name="qty"
value="{{ old('qty') }}">



<br><br>



<label>
Description
</label>

<br>


<textarea name="description">{{ old('description') }}</textarea>



<br><br>



<button type="submit">

Lưu sản phẩm

</button>


<a href="/admin/products">

Quay lại

</a>



</form>


</body>

</html>