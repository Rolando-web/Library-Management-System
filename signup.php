<?php include 'create.php'; 






?>

    
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./input.css" />
    <link rel="stylesheet" href="./output.css" />
    <title>Sign Up | Library Management System</title>
  </head>
  <body >
    <div
      class="w-screen h-screen bg-[url('./blob-scene-haikei.svg')] bg-no-repeat bg-center bg-cover flex items-center justify-center"
    >
      <div
        class="bg-white rounded-lg shadow-lg flex w-full max-w-4xl min-h-[400px]"
      >
        <!-- Left Column -->
        <div
          class="flex-1 flex items-center justify-center bg-amber-300 rounded-l-lg"
        >
          <h1
            class="text-4xl md:text-5xl font-extrabold text-orange-600 text-center px-4"
          >
            Library<br />Management<br />System
          </h1>
        </div>
        <!-- Right Column (Sign Up Form) -->
        <div class="flex-1 flex items-center justify-center p-8">
          <div class="w-full max-w-sm">
            <h2 class="text-2xl font-bold mb-6 text-center text-amber-700">
              Sign Up
            </h2>
            <form action="/Library_management_system/src/create.php" method="POST" >
              <div class="mb-4">
                <label class="block text-amber-700 mb-2" for="username"
                  >Username</label
                >
                <input
                  class="w-full px-3 py-2 border border-amber-300 rounded focus:outline-none focus:ring-2 focus:ring-amber-400"
                  type="text"
                  id="username"
                  name="username"
                  required
                />
              </div>
              <div class="mb-4">
                <label class="block text-amber-700 mb-2" for="email"
                  >Email</label
                >
                <input
                  class="w-full px-3 py-2 border border-amber-300 rounded focus:outline-none focus:ring-2 focus:ring-amber-400"
                  type="email"
                  id="email"
                  name="email"
                  required
                />
              </div>
              <div class="mb-4">
                <label class="block text-amber-700 mb-2" for="password"
                  >Password</label
                >
                <input
                  class="w-full px-3 py-2 border border-amber-300 rounded focus:outline-none focus:ring-2 focus:ring-amber-400"
                  type="password"
                  id="password"
                  name="password"
                  required
                />
              </div>
              <input
                type="submit"
                name="create"
                value="Sign Up"
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 rounded transition duration-200"
              ></input>
              <p class="text-center mt-4">
                Already have an account?
                <a href="http://localhost/Library_management_system/src/index.php" class="text-[#0966fe] hover:underline"
                  >Log In</a
                >
              </p>
            </form>
          </div>    
        </div>
      </div>
    </div>
  </body>
</html>
