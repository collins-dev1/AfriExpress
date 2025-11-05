<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>Admin layout</h1>
    @yield('content')
    <div class="absolute right-0 mt-2 w-48 bg-white text-black rounded shadow-lg">
        <a href="#" class="block px-4 py-2 hover:bg-gray-200">Profile</a>

        @if (auth()->user()->userType === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-200">Admin
                Dashboard</a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-200">Logout</button>
        </form>
    </div>
</body>

</html>
