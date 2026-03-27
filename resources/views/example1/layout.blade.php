<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Example1: CRUD Orders</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 1000px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 10px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .topbar a { text-decoration: none; color: #2c3e50; margin-right: 14px; }
        .title { margin: 0; }
        .alert { background: #eafaf1; color: #186a3b; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .btn { padding: 8px 12px; border-radius: 8px; border: 1px solid #d0d7de; background: #fff; cursor: pointer; text-decoration: none; color: #222; display: inline-block; }
        .btn-primary { background: #2d6cdf; border-color: #2d6cdf; color: #fff; }
        .btn-danger { background: #c0392b; border-color: #c0392b; color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 10px 8px; text-align: left; vertical-align: top; }
        th { background: #f8fafc; }
        form.inline { display: inline; }
        .field { margin-bottom: 14px; }
        .field label { display: block; margin-bottom: 6px; font-weight: 600; }
        .field input, .field select, .field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 8px 10px;
            border: 1px solid #d0d7de;
            border-radius: 8px;
        }
        .errors { background: #fdecec; color: #922b21; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .actions { display: flex; gap: 8px; }
        .pagination { margin-top: 16px; display: flex; gap: 12px; align-items: center; }
    </style>
</head>
<body>
<main class="container">
    <div class="topbar">
        <h1 class="title">Example1: CRUD Orders</h1>
        <nav>
            <a href="{{ route('example1.orders.index') }}">Список</a>
            <a href="{{ route('example1.orders.create') }}">Создать заказ</a>
        </nav>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Проверьте введенные данные:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
