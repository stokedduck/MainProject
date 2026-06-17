<?php
session_start(); // Start session

$login = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include('connection.php');

    $username = $_POST['name'];
    $password = $_POST['password'];

  
    $stmt = $mysqli->prepare("SELECT password FROM tbl_admin WHERE name = ? ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

      
        if (password_verify($password, $hashed_password)) {
            $login = true;
            $_SESSION['loggedIn'] = true;
            $_SESSION['username'] = $username;

            $_SESSION['login_message'] = 'Congratulations! You are logged in!';
            header("Location: http://localhost/MainProject/RSMS/admin_page/admin.php");
            exit();
        } else {

            $showError = "Invalid password.";
        }
    } else {
  
        $showError = "Invalid username or your account is not approved.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Font Awesome CSS -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
</head>
<body class="bg-dark">
<div class="container col-12 col-sm-6 col-md-3 mt-4">

<?php 
if ($login) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> You are logged in.
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>';
}

if ($showError) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error!</strong> '.$showError.'
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>';
}

if (isset($_SESSION['updateSuccessfully'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> '.$_SESSION['updateSuccessfully'].'
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>';
}
?>

    <div class="card bg-light">
        <div class="card-header bg-secondary text-white text-center">
            <h1 class="card-title">Admin Login</h1>
        </div>
        <div class="card-body">
            <!-- Login form -->
            <form action="admin_loginPage.php" method="post">
                <div class="form-group">
                    <input type="text" class="form-control" id="name" placeholder="Enter username" name="name" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password" required>
                </div>
                
                <div class="form-group">
                    <div class="my-2 d-flex justify-content-between align-items-center">
                        <input type="checkbox" onclick="myFunction()">Show Password
                        <div class="form-check">
                        </div>
                    <a href="admin_forgotPassword.php" class="auth-link text-black">Forgot password?</a>
                  </div>
                  </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
function myFunction() {
  var x = document.getElementById("exampleInputPassword1");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>
</body>
</html>
