<!DOCTYPE html>
<html>

<head>
    <title>Edit Category</title>
</head>

<body>

<h1>Sửa Category</h1>


<form method="POST"
action="/admin/categories/{{ $category->id }}">

@csrf
@method('PUT')


Tên:

<br>

<input 
type="text"
name="name"
value="{{ old('name',$category->name) }}">


<br><br>


Mô tả:

<br>

<textarea name="description">{{ old('description',$category->description) }}</textarea>


<br><br>


<button>
Lưu
</button>


</form>


</body>

</html>