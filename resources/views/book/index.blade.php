<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Book Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6610f2);
            font-family: 'Poppins', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin-top: 50px;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #007bff;
            font-weight: bold;
        }

        .btn-primary {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: #fff;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6610f2, #007bff);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-radius: 10px;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        table thead {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
        }

        table th,
        table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 2px solid #e9ecef;
        }

        table tbody tr {
            background: #f8f9fa;
        }

        table tbody tr:hover {
            background: #e9ecef;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: #fff;
            border-radius: 30px;
            padding: 8px 16px;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #e55353);
            color: #fff;
            border-radius: 30px;
            padding: 8px 16px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Book Management</h1>
        <a href="{{ route('book.create') }}" class="btn btn-primary mb-3">Add New Book</a>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Price (Rp)</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}"
                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->author }}</td>
                    <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        <a href="{{ route('book.edit', $book->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('book.destroy', $book->id) }}" method="POST" style="display:inline;"
                            onsubmit="return confirm('Yakin hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
