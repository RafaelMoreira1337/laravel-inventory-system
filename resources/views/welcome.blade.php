<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventário</title>

    @vite(['resources/js/app.js'])
</head>
<body class="p-4">
    <div class="container">
        <div class="alert alert-success">
            Bootstrap OK ✅
        </div>

        <button id="btn" class="btn btn-primary">Testar jQuery</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#btn').on('click', function () {
                alert('jQuery OK ✅');
            });
        });
    </script>
</body>
</html>
