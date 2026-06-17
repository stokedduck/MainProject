<?php
session_start();
$login = false;
$showError = false;
$check_status = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include('connection.php');
  $username = $_POST['name'];
  $password = $_POST['pass'];

  $stmt = $mysqli->prepare("SELECT * FROM tbl_users WHERE name = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result_status = $stmt->get_result();
  $status_num = $result_status->num_rows;

  if ($status_num > 0) {
    $user = $result_status->fetch_assoc();

    if ($user['status'] === 'Approved') {
      if (password_verify($password, $user['password'])) {
        $login = true;
        $_SESSION['loggedIn'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['login_message'] = 'Congratulations! You are logged in!';
        header("Location: dashboard.php");
        exit();
      } else {
        $showError = "Invalid credentials!";
      }
    } else {
      $check_status = "You are not approved for login!";
    }
  } else {
    $showError = "Invalid credentials!";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Store Management System</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

  <style>
    body {
      background: linear-gradient(135deg, #141e30, #243b55);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
      animation: fadeIn 1s ease-in-out;
    }

    .card-header {
      background: linear-gradient(90deg, #007bff, #6610f2);
      text-align: center;
      color: #fff;
      padding: 25px;
    }

    .card-header h1 {
      font-size: 28px;
      font-weight: 600;
    }

    .form-control {
      border-radius: 8px;
      padding: 12px;
    }

    .btn-primary {
      background: linear-gradient(90deg, #007bff, #6610f2);
      border: none;
      border-radius: 8px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #6610f2, #007bff);
      box-shadow: 0 0 12px rgba(102, 16, 242, 0.6);
    }

    .text-link a {
      color: #007bff;
      transition: 0.3s;
    }

    .text-link a:hover {
      color: #6610f2;
      text-decoration: none;
    }

    .show-pass {
      color: #555;
      font-size: 14px;
    }

    .alert {
      border-radius: 10px;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>
  <div class="container col-md-4">

    <?php
    if ($login) {
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Success!</strong> You are logged in successfully!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
    }
    if ($showError) {
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> ' . $showError . '
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
    }
    if ($check_status) {
      echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Warning!</strong> ' . $check_status . '
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
    }
    if (isset($_SESSION['updateSuccessfully'])) {
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Success!</strong> ' . $_SESSION['updateSuccessfully'] . '
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
    }
    ?>

    <div class="card">
      <div class="card-header">
        <h1><i class="fa fa-lock"></i> Login</h1>
      </div>
      <div class="card-body p-4">
        <form action="login.php" method="post">
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter username" name="name" required>
          </div>
          <div class="form-group position-relative">
            <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="pass"
              required>
            <small class="show-pass d-block mt-3">
              <input type="checkbox" onclick="myFunction()"> Show Password
            </small>
          </div>
          <div class="form-group text-right mb-3">
            <a href="forgotPassword.php" class="text-link">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-primary btn-block py-2">Login</button>
          <p class="text-center mt-3 mb-0 text-link">Not a User? <a href="register.php"><b>Register Now</b></a></p><br>
        </form>
        <a href="http://localhost/MainProject/RSMS/" class="text-link">Back to Home</a>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    function myFunction() {
      var x = document.getElementById("exampleInputPassword1");
      x.type = (x.type === "password") ? "text" : "password";
    }
  </script>

</body>

</html>