<?php
$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include('connection.php');

    $username = trim($_POST['u_name']);
    $email = trim($_POST['u_email']);
    $password = $_POST['u_password'];
    $r_password = $_POST['r_password'];

    // VALIDATION
    if (empty($username)) {
        $showError = "Username cannot be empty.";
    } elseif (strlen($username) < 5) {
        $showError = "Username must be at least 5 characters long.";
    } elseif (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
        $showError = "Username can only contain letters, numbers, underscores and hyphens.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $showError = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $showError = "Password must be at least 8 characters long.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $showError = "Password must include at least one uppercase letter.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $showError = "Password must include at least one lowercase letter.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $showError = "Password must include at least one number.";
    } elseif ($password !== $r_password) {
        $showError = "Passwords do not match.";
    } else {

        // CHECK DUPLICATE
        $sql = "SELECT * FROM tbl_users WHERE name = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $exists = $stmt->get_result();

        if ($exists->num_rows > 0) {
            $showError = "Username already exists.";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO tbl_users (name, password, created_at, email) VALUES (?, ?, CURRENT_TIMESTAMP, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("sss", $username, $hashed, $email);

            try {
                if ($stmt->execute()) {
                    $showAlert = true;
                } else {
                    $showError = "Error: Could not register user.";
                }
            } catch (mysqli_sql_exception $e) {
                $showError = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register User | Store Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Added -->

    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

    <!-- YOUR CSS IS NOT CHANGED -->
    <style>
        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            animation: fadeIn 1s ease-in-out;
        }

        .card-header {
            background: linear-gradient(90deg, #007bff, #6610f2);
            color: #fff;
            text-align: center;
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

        <!-- SUCCESS ALERT -->
        <?php if ($showAlert): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your account has been created.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- ERROR ALERT -->
        <?php if ($showError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Warning!</strong> <?= $showError ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <div class="card">
            <div class="card-header">
                <h1><i class="fa fa-user-plus"></i> Create Account</h1>
            </div>

            <div class="card-body p-4">
                <form action="register.php" method="POST">
                    <div class="form-group mb-3">
                        <input type="text" class="form-control form-control-lg" placeholder="Username" name="u_name"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="email" class="form-control form-control-lg" placeholder="Email" name="u_email"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="password" class="form-control form-control-lg pwd" placeholder="Password"
                            name="u_password" required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="password" class="form-control form-control-lg pwd" placeholder="Repeat Password"
                            name="r_password" required>
                    </div>

                    <div class="form-group mb-3">
                        <input type="checkbox" class="reveal"> Show Password
                    </div>

                    <button type="submit" class="btn btn-primary col-12 py-2">Register</button>

                    <div class="text-center mt-3">
                        <p class="text-muted mb-0">
                            Already have an account? <a href="login.php" class="auth-link">Login here</a>
                        </p>
                    </div>
                </form>
                <a href="http://localhost/MainProject/RSMS/" class="text-link">Back to Home</a>
            </div>
        </div>
    </div>


    <!-- FIXED SHOW-PASSWORD JS -->
    <script>
        $(".reveal").on('click', function () {
            let type = $(".pwd").attr('type') === 'password' ? 'text' : 'password';
            $(".pwd").attr('type', type);
        });
    </script>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>