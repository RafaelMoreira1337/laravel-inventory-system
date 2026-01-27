<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <!-- Garante compatibilidade com dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Título da página -->
    <title>Inventário</title>

    <!-- Carrega os ficheiros compilados pelo Vite (CSS e JS, incluindo Bootstrap e jQuery) -->
    @vite(['resources/js/app.js'])
</head>

<body class="p-4">
    <div class="container">

        <!-- Alerta para confirmar que o Bootstrap está a funcionar -->
        <div class="alert alert-success">
            Bootstrap OK ✅
        </div>

        <!-- Botão para testar se o jQuery está ativo -->
        <button id="btn" class="btn btn-primary">Testar jQuery</button>
    </div>

    <script>
        // Espera que o DOM esteja totalmente carregado
        document.addEventListener('DOMContentLoaded', function () {

            // Associa um evento de clique ao botão com id="btn"
            $('#btn').on('click', function () {

                // Mostra um alerta para confirmar que o jQuery funciona
                alert('jQuery OK ✅');
            });
        });
    </script>
</body>
</html>
