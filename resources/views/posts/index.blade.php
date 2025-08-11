<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Posts</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <h1>Hola</h1>
    <h2>Hola</h2>
    <div class="container mx-auto py-12">
        <x-alert type="danger">
            <x-slot name="title">
                Titulo de prueba
            </x-slot>
            Texto de prueba.
        </x-alert>
    </div>
</body>

</html>
