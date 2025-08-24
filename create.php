<?php 

include 'connectDB.php'; 

if (isset($_POST['create'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $role = $_POST['role'] ?? 'user';

  // Check if email already exists
  $check_query = "SELECT id FROM user WHERE email = '$email'";
  $check_result = mysqli_query($conn, $check_query);

  if (mysqli_num_rows($check_result) > 0) {
    echo '<script>alert("Email is already used"); window.location.href = "signup.php";</script>';
    exit();
  }

  $query = "INSERT INTO user VALUES (null, '$username', '$email', '$password', '$role')";
  $result = mysqli_query($conn, $query);

  if (!$result) {
    echo '<script>alert("Account Not Created"); window.location.href = "signup.php";</script>';
  } else {
    echo '<script>alert("Account Successfully Created"); window.location.href = "index.php";</script>';
  }
}


?>

