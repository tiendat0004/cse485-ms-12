<!DOCTYPE html>
<html>

<head>
    <title>Create Category</title>
</head>


<body>

<h1>Thêm danh mục</h1>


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



<form method="POST" action="/admin/categories">

@csrf


<label>
Tên danh mục:
</label>

<br>

<input 
type="text"
name="name"
value="{{ old('name') }}">


<br><br>


<label>
Mô tả:
</label>

<br>

<textarea 
name="description">{{ old('description') }}</textarea>


<br><br>


<button type="submit">
Lưu
</button>


<a href="/admin/categories">
Quay lại
</a>


</form>


</body>

</html>