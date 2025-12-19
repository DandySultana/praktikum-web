<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-md px-6 py-8">
      <h1 class="text-2xl font-bold mb-10">My Dashboard</h1>

      <nav class="space-y-3">
        <a href="#" class="block px-4 py-2 rounded-lg bg-blue-600 text-white">Dashboard</a>
        <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200">Profile</a>
  <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200">Settings</a>
        <form method="POST" action="{{ route('logout')}}">
            @csrf
            <button>Logout</button>
        </form>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">

      <!-- HEADER -->
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold">Dashboard</h2>
        <div class="bg-white px-4 py-2 rounded-lg shadow">
          <span class="text-gray-600">Halo, User</span>
        </div>
      </div>

      <!-- CARD STATS -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow">
          <h3 class="text-gray-500">Total Users</h3>
          <p class="text-3xl font-bold mt-2">1,245</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
          <h3 class="text-gray-500">Active Sessions</h3>
          <p class="text-3xl font-bold mt-2">342</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
          <h3 class="text-gray-500">New Messages</h3>
          <p class="text-3xl font-bold mt-2">27</p>
        </div>
      </div>

      <!-- TABLE SECTION -->
      <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-bold mb-4">Recent Users</h3>

        <div class="overflow-x-auto">
          <table class="w-full border">
            <thead class="bg-gray-100">
              <tr>
                <th class="p-3 border">ID</th>
                <th class="p-3 border">Name</th>
                <th class="p-3 border">Email</th>
                <th class="p-3 border">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="p-3 border">1</td>
                <td class="p-3 border">Ali Saputra</td>
                <td class="p-3 border">ali@example.com</td>
                <td class="p-3 border text-green-600 font-semibold">Active</td>
              </tr>
              <tr>
                <td class="p-3 border">2</td>
                <td class="p-3 border">Dandy</td>
                <td class="p-3 border">dandy@example.com</td>
                <td class="p-3 border text-red-600 font-semibold">Inactive</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>

    </main>

  </div>

</body>
</html>
