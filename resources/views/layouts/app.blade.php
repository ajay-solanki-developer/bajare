<!DOCTYPE html>
<html>

<head>
    <title>My Laravel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 15px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            flex-grow: 1;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4 class="text-center py-3">My App</h4>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('settings') }}">Settings</a>
        <a href="{{ route('profile') }}">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-100 text-start" style="border: none;">Logout</button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>

</html>
