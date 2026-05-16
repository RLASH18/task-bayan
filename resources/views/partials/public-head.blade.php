<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ filled($title ?? null) ? $title.' - '.config('app.name', 'TaskBayan') : config('app.name', 'TaskBayan') }}</title>
<link rel="icon" href="{{ asset('img/task-bayan.ico') }}" type="image/x-icon">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|plus-jakarta-sans:600,700,800" rel="stylesheet" />

@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
    body {
        font-family: 'Inter', sans-serif;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .dark ::-webkit-scrollbar-thumb {
        background: #334155;
    }
</style>
