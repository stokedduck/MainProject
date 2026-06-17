<?php
session_start();

// DB credentials.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'retail_db');

// Establish database connection.
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
} catch (PDOException $e) {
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
        $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);
        $sql = "SELECT email FROM tbl_users WHERE email=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();

        if ($query->rowCount() > 0) {
            $con = "UPDATE tbl_users SET Password=:newpassword WHERE email=:email";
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
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password Recovery | Store Management System</title>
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
            font-size: 26px;
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
        }

        .btn-success {
            background: linear-gradient(90deg, #28a745, #20c997);
            border: none;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-success:hover {
            background: linear-gradient(90deg, #20c997, #28a745);
            box-shadow: 0 0 12px rgba(40, 167, 69, 0.6);
        }

        .btn-primary {
            background: linear-gradient(90deg, #007bff, #6610f2);
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #6610f2, #007bff);
            box-shadow: 0 0 12px rgba(102, 16, 242, 0.6);
        }

        .auth-link {
            color: #007bff;
            transition: 0.3s;
        }

        .auth-link:hover {
            color: #6610f2;
            text-decoration: none;
        }

        .reveal {
            cursor: pointer;
            font-size: 14px;
            color: #555;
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
        <div class="card">
            <div class="card-header">
                <h1><i class="fa fa-key"></i> Recover Password</h1>
            </div>
            <div class="card-body p-4">
                <form method="post" action="forgotPassword.php" name="chngpwd" onsubmit="return valid();">
                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="Email Address" name="email" required>
                    </div>
                    <div class="form-group">
                        <input class="form-control pwd" type="password" name="newpassword" placeholder="New Password"
                            required>
                    </div>
                    <div class="form-group">
                        <input class="form-control pwd" type="password" name="confirmpassword"
                            placeholder="Confirm Password" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="checkbox" class="reveal">&nbsp;Show Password
                    </div>
                    <button class="btn btn-success btn-block py-2" name="submit" type="submit">Reset Password</button>
                    <div class="text-center mt-3">
                        <a href="login.php" class="auth-link"><i class="fa fa-sign-in-alt"></i> Back to Login</a>
                    </div>
                    <div class="mt-3">
                        <a href="login.php" class="btn btn-primary btn-block">Back Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        $(".reveal").on('click', function () {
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