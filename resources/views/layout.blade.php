<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @yield('titulo', 'Meu Site')
    </title>
</head>
<body>
    <header>
        <a href="{{Route('home')}}">Home</a> | <a href="{{Route('servico')}}">Serviços</a> | <a href="{{Route('contato')}}">Contato</a>
    </header>
    <hr>
    <main>
        @yield ('content')
    </main>
    <hr>
    <footer>
        @includeWhen($mostrarRodape ?? false, 'footer')
    </footer>
</body>
</html> 