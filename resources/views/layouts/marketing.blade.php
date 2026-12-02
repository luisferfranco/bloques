<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b0f17">

  <title>{{ $title ?? 'Blocks | Marketing digital automotriz' }}</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>
<body class="min-h-screen bg-[var(--marketing-background)] font-sans text-[var(--marketing-foreground)] antialiased">

  <x-marketing.navbar />

  <main>
    {{ $slot }}
  </main>

  @livewireScripts
</body>
</html>
