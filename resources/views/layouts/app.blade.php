<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Biblioteca CRUD')</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-50">

    <x-navbar />

    <div class="container mx-auto px-4 mt-4">
        @yield('contenido')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>

    <script>
        // Auto-hide alerts after 4 seconds with fade effect
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.auto-dismiss');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 4000);
            });
        });
    </script>

</body>

</html>
