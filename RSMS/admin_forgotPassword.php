<?php
session_start();

// DB credentials.
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','retail_db');
// Establish database connection.
try
{
$dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $newpassword = $_POST['newpassword'];

    // Password validation
    if (strlen($newpassword) < 8) {
        echo "<script>alert('Password must be at least 8 characters long');</script>";
    } elseif (!preg_match('/[A-Z]/', $newpassword)) {
        echo "<script>alert('Password must contain at least one uppercase letter');</script>";
    } elseif (!preg_match('/[a-z]/', $newpassword)) {
        echo "<script>alert('Password must contain at least one lowercase letter');</script>";
    } elseif (!preg_match('/[0-9]/', $newpassword)) {
        echo "<script>alert('Password must contain at least one number');</script>";
    } elseif (!preg_match('/[\W_]/', $newpassword)) {
        echo "<script>alert('Password must contain at least one special character');</script>";
    } else {
        // Hash the password using password_hash
        $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);

        // Check if email exists in the database
        $sql = "SELECT email FROM tbl_admin WHERE email=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() > 0) {
            // Update the password in the database
            $con = "UPDATE tbl_admin SET password=:newpassword WHERE email=:email";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $hashed_password, PDO::PARAM_STR);
            $chngpwd1->execute();

            echo "<script>alert('Your Password has been successfully changed');</script>";
        } else {
            echo "<script>alert('Email ID is invalid!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recover Password</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

    <script type="text/javascript">
    function valid() {
        var newPassword = document.chngpwd.newpassword.value;
        var confirmPassword = document.chngpwd.confirmpassword.value;
        
        if (newPassword != confirmPassword) {
            alert("New Password and Confirm Password do not match!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>
<body class="bg-dark">
<div class="container col-12 col-sm-6 col-md-3 mt-4">
    <div class="card bg-light">
        <div class="card-header bg-secondary text-white text-center">
            <h1 class="card-title">Recover Password</h1>
        </div>
        <div class="card-body">
            <!-- login form registration -->
            <form class="pt-3" id="login" method="post" action="admin_forgotPassword.php" name="chngpwd" onsubmit="return valid();">
                  <div class="form-group">
                    <input type="email" class="form-control form-control-lg" placeholder="Email Address" required="true" name="email">
                  </div>
                 
                  <div class="form-group">
                    <input class="form-control form-control-lg pwd" type="password" name="newpassword" placeholder="New Password" required="true"/>
                  </div>

                  <div class="form-group">
                   <input class="form-control form-control-lg pwd" type="password" name="confirmpassword" placeholder="Confirm Password" required="true" />
                  </div>
                  <div class="form-group">
                    <input type="checkbox" class="reveal">&nbsp;Show Password
                    </div>
                  <div class="mt-3">
                    <button class="btn btn-success btn-block loginbtn" name="submit" type="submit">Reset</button>
                  </div>
                  
                  <div class="my-2 d-flex justify-content-between align-items-center">
                    <a href="login.php" class="auth-link text-black">Sign In</a>
                  </div>

                  <div class="mb-2">
                    <a href="admin_loginPage.php" class="btn btn-block btn-primary">Back Home</a>
                  </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(".reveal").on('click',function() {
    var $pwd = $(".pwd");
    if ($pwd.attr('type') === 'password') {
        $pwd.attr('type', 'text');
    } else {
        $pwd.attr('type', 'password');
    }
});
</script>
</body>
</html>
