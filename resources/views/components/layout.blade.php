
<!DOCTYPE html>
<html lang='en'>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>{{ $title ?? 'Task Manager' }}</title>
    <link rel='stylesheet' href='main.css'>
</head>
<header>
    <h1>{{$header ?? '' }}</h1>
</header>
<body class="bg-[#FF7800]">
    {{ $slot }}
</body>

</html>