<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100 min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-800 text-white p-6 space-y-6">
    <h2 class="text-xl font-bold">Admin Panel</h2>
    <nav class="flex flex-col space-y-2">
      <a href="{{ route('banners.index') }}" class="hover:bg-gray-700 p-2 rounded">Banners</a>
    </nav>
  </aside>

  <!-- Content -->
  <main class="flex-1 p-8">
    @yield('content')
  </main>

</body>
</html>
