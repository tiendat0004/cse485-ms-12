<!DOCTYPE html>
<html>

<head>
    <title>Category List</title>
</head>


<body>


<h1>Category List</h1>


@if(session('success'))

<p style="color:green">
    {{ session('success') }}
</p>

@endif


@if(session('error'))

<p style="color:red">
    {{ session('error') }}
</p>

@endif



<a href="/admin/categories/create">
    + Thêm danh mục
</a>


<br><br>



<table border="1" cellpadding="10">


<tr>

    <th>ID</th>

    <th>Name</th>

    <th>Description</th>

    <th>Products Count</th>

    <th>Action</th>

</tr>




@foreach($categories as $category)


<tr>


    <td>
        {{ $category->id }}
    </td>


    <td>
        {{ $category->name }}
    </td>


    <td>
        {{ $category->description }}
    </td>


    <td>
        {{ $category->products_count }}
    </td>


    <td>


        <a href="/admin/categories/{{ $category->id }}/edit">
            Sửa
        </a>


        |


        <form method="POST"
              action="/admin/categories/{{ $category->id }}"
              style="display:inline">


            @csrf

            @method('DELETE')


            <button
                onclick="return confirm('Xóa category này?')">

                Xóa

            </button>


        </form>


    </td>


</tr>


@endforeach



</table>



<br>

{{ $categories->links() }}



</body>

</html>