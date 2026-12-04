<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="{{asset('css/bootstrap.css')}}" rel="stylesheet">
    <style>
        
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">🏛️ Конференции.РФ</a>
            @if(session('user_id'))
                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="text-white"><i class="bi bi-person-circle"></i> {{ session('user_name') }}</span>
                    @if(session('user_role') === 'admin')
                        <a href="{{ route('admin.index') }}" class="btn btn-outline-light btn-sm">Админ-панель</a>
                    @endif
                    <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Выход</a>
                </div>
            @endif
        </div>
    </nav>
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <script src="{{asset('js/bootstrap.js')}}"></script>
</body>
</html>