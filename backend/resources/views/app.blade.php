<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        try {
            if (localStorage.getItem('jobconnect-theme') === 'dark') {
                document.documentElement.dataset.theme = 'dark'
            }
        } catch {}
    </script>
    @viteReactRefresh
    @vite('src/app.jsx')
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
