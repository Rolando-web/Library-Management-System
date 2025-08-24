<?php include './connectDB.php';

 $queryread = "SELECL * FROM user";
 $result = mysqli_query($conn, $queryread);

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./input.css" />
  <link rel="stylesheet" href="./output.css" />
  <title>Admin Dashboard</title>
</head>
<body>
  <div class="w-screen h-screen bg-amber-100 grid lg:grid-cols-[340px_1fr]">
    <!-- Sidebar -->
    <aside class="bg-[#ff6f61] flex flex-col justify-between py-8 px-6 rounded-tr-2xl rounded-br-2xl shadow-lg">
      <div>
        <div class="flex flex-col items-center mb-10">

          <span class="text-white text-2xl font-bold">Admin</span>
        </div>
        <nav class="flex flex-col gap-4">
          <button class="w-full bg-white text-[#ff6f61] font-semibold py-2 rounded hover:bg-orange-100 transition">Add Books</button>
          <button class="w-full bg-white text-[#ff6f61] font-semibold py-2 rounded hover:bg-orange-100 transition">View Books</button>
          <button class="w-full bg-white text-[#ff6f61] font-semibold py-2 rounded hover:bg-orange-100 transition">Manage Users</button>
        </nav>
      </div>
      <div class="flex items-center gap-2 mt-10">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke="white" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/>
          <rect x="3" y="4" width="4" height="16" rx="2" stroke="white" stroke-width="2" fill="none"/>
        </svg>
        <span class="text-white">Log Out</span>
      </div>
    </aside>
    <!-- Main Content -->
    <main class="p-8">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-[#ff6f61] uppercase">Admin Manage Users</h1>
        <button class="bg-[#ff6f61] text-white font-semibold px-4 py-2 rounded hover:bg-orange-600 transition flex items-center gap-2">
          <!-- Plus icon -->
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke="white" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Create Data
        </button>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow">
          <thead>
            <tr class="bg-[#ff6f61] text-white">
              <th class="py-2 px-4 text-left">ID</th>
              <th class="py-2 px-4 text-left">Username</th>
              <th class="py-2 px-4 text-left">Email</th>
              <th class="py-2 px-4 text-left">Password</th>
              <th class="py-2 px-4 text-left">Role</th>
              <th class="py-2 px-4 text-left">Action</th>
            </tr>
          </thead>
          <tbody>
            <!-- Example rows -->
             <?php while($row = mysqli_fetch_array($result)) {
            <tr class="border-b">
              <td class="py-2 px-4">001</td>
              <td class="py-2 px-4">Rolando</td>
              <td class="py-2 px-4">Luayon</td>
              <td class="py-2 px-4">Luayon123</td>
              <td class="py-2 px-4">03-18-2025</td>
              <td class="py-2 px-4 flex gap-2">
                <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">Edit</button>
                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Delete</button>
              </td>
            </tr>
             }?>
            <!-- Add more rows as needed -->
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>