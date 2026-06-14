<?php
session_start();
include '../koneksi.php';

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admin
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) == 1){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: menu.php");
        exit;

    }else{

        echo "
        <script>
            alert('Username atau Password salah');
        </script>
        ";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:400px;">

    <h2 class="mb-4">Login Admin</h2>

    <form method="POST">

        <input
        type="text"
        name="username"
        class="form-control mb-3"
        placeholder="Username"
        required>

        <input
        type="password"
        name="password"
        class="form-control mb-3"
        placeholder="Password"
        required>

        <button
        type="submit"
        name="login"
        class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>