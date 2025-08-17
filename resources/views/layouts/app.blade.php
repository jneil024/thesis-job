<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Job Hunting Cabuyao</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header { background: #333; color: white; padding: 10px 20px; }
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; }
        nav ul li { margin-right: 20px; }
        nav ul li a { color: white; text-decoration: none; }
        nav ul li a:hover { text-decoration: underline; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content {
            display: none; position: absolute; background-color: white; min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2); z-index: 1;
        }
        .dropdown-content a {
            color: black; padding: 12px 16px; text-decoration: none; display: block;
        }
        .dropdown-content a:hover { background-color: #ddd; }
        .dropdown:hover .dropdown-content { display: block; }
    </style>
</head>
<body>

    @include('layouts.header')

    <main style="padding: 20px;">
        @yield('content')
    </main>

</body>
</html>
