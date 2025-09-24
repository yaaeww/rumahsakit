<?php
error_reporting(0);
session_start();
include_once("library/koneksi.php");

if (isset($_POST["login"])) {
    $user = $_POST["user"];
    $pass = md5($_POST["pass"]);

    if ($user != "" && $pass != "") {
        $stmt = $conn->prepare("SELECT * FROM login WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $user, $pass);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        if ($data) {
            $_SESSION["user"] = $data["username"];
            $_SESSION["pass"] = $data["password"];

            echo "<div class='alert alert-success alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert'>&times;</button>
                    Login berhasil! Mengalihkan...
                  </div>";

            echo '<script type="text/javascript">window.location.href="admin/index.php";</script>';
            exit();
        } else {
            echo "<div class='alert alert-warning alert-dismissable'>
                    <button type='button' class='close' data-dismiss='alert'>&times;</button>
                    <b>Username atau password salah!</b>
                  </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Guthul SIRS | Login Page</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/login.css" />
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <div class="container">
        <div class="text-center">
            <img src="img/logo.png" id="logoimg" alt="Logo" />
        </div>
        <div class="tab-content">
            <div id="login" class="tab-pane active">
                <form action="" method="post" class="form-signin">
                    <p class="text-muted text-center btn-block btn btn-primary btn-rect">
                        Masukkan Username dan Password
                    </p>
                    <input type="text" name="user" placeholder="Username" class="form-control" required autofocus />
                    <input type="password" name="pass" placeholder="Password" class="form-control" required />
                    <input type="submit" name="login" value="Login" class="btn btn-info" />
                    <input type="reset" value="Reset" class="btn btn-danger" />
                </form>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="js/jquery-2.0.3.min.js"></script>
    <script src="js/bootstrap.js"></script>
</body>

</html>