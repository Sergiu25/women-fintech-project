<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Women in FinTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('members.index') }}">
            Women in FinTech
        </a>
        <div class="btn-group">
            <a class="btn btn-outline-light" href="{{ route('events.index') }}">
                Events
            </a>

            <a class="btn btn-outline-light" href="{{ route('members.create') }}">
                Add Member
            </a>
        </div>


    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
