<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<body  class="d-flex flex-column min-vh-100">
    <header class="bg-dark text-white p-3">

        @include('partials.navbar')
    </header>
    <div>
        <main class="container my-4 flex-fill">
            @yield('content')
        </main>
    </div>
    <footer  class="bg-dark text-white text-center py-3 mt-auto">
    @include('partials.footer')
    </footer>
</body>
</body>
</html>
