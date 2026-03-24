<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center px-4 bg-slate-950 text-slate-100">
    <div class="glass-card max-w-xl w-full p-8 text-center">
        <h1 class="text-3xl font-bold mb-3">Maintenance In Progress</h1>
        <p class="text-sm text-slate-300">
            {{ $exception?->getMessage() ?: 'The application is temporarily unavailable while we apply updates.' }}
        </p>
    </div>
</body>
</html>
