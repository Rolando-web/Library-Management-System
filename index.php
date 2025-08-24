<?php 

  include 'connectDB.php'; 

   session_start();

  $error = '';
  

  if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim($_POST['password']);

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM user WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['email'] = $row['email'];
      $_SESSION['role'] = $row['role'];
      header("Location: Dashboard.php");
      exit();
    } else {
      $error = "Invalid email or password!";
      $error_class = "error";
    }
    $stmt->close();
  }





  

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./input.css" />
    <link rel="stylesheet" href="./output.css" />
    <title>Login | Library Management System</title>
  </head>
  <body>
    <div
      class="w-screen h-screen flex items-center justify-center"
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
        <!-- Right Column (Login Form) -->
        <div class="flex-1 flex items-center justify-center p-8">
          <div class="w-full max-w-sm">
            <h2 class="text-2xl font-bold mb-6 text-center text-amber-700">
              Login
            </h2>
            <p class="font-bold mb-6 text-center text-amber-700">
              Login quick and easyly
            </p>
            <?php if(!empty($error)): ?>
              <div class="mb-4 text-red-600 text-center font-semibold"><?php echo $error; ?></div>
           <?php endif; ?> 
            <form method="POST" action="">
              <div class="mb-4">
                <label class="block text-amber-700 mb-2" for="Email"
                  >Email</label
                >
                <input
                  class="w-full px-3 py-2 border border-amber-300 rounded focus:outline-none focus:ring-2 focus:ring-amber-400 <?=$error_class?>"
                  type="text"
                  id="email"
                  name="email"
                  placeholder="Enter your Email"
                  required
                />
              </div>
              <div class="mb-6">
                <label class="block text-amber-700 mb-2" for="password"
                  >Password</label
                >
                <input
                  class="w-full px-3 py-2 border border-amber-300 rounded focus:outline-none focus:ring-2 focus:ring-amber-400 <?=$error_class?>"
                  type="password"
                  id="password"
                  name="password"
                  placeholder="Enter your password"
                  required
                />
              </div>
              <button
                type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 rounded transition duration-200"
              >
                Log In
              </button>
              <p class="text-center mt-4">
                don't have an account?
                <a href="http://localhost/Library_management_system/src/signup.php" class="text-[#0966fe] hover:underline"
                  >Sign up
                </a>
              </p>
              <p
                class="hover:underline hover:cursor-pointer mb-6 text-center text-[#0966fe] pt-4"
              >
                Forget password?
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
