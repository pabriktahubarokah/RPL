<head>
    <title>Login Sistem Inventaris</title>

    <style>
        body {
    background-color: #f1f5f9;
    font-family: Arial, Helvetica, sans-serif;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* Kita jadikan semua elemen satu kolom */
body {
    flex-direction: column;
}

/* Judul di atas */
h2 {
    text-align: center;
    color: #1e3a8a;
    margin-bottom: 20px;
}

/* Error message */
p {
    text-align: center;
    font-size: 14px;
    margin-bottom: 15px;
}

/* Form pas di tengah */
form {
    background-color: #ffffff;
    padding: 30px 35px;
    border-radius: 12px;
    width: 380px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

/* Input */
input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
}

input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    background-color: #1e3a8a;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background-color: #2563eb;
}


    </style>

</head>
<?php
session_start();
include('config/koneksi.php');

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // 🔴 WAJIB md5

    $q = mysqli_query($conn, "
        SELECT * FROM usersss 
        WHERE username='$username' 
        AND password='$password'
        LIMIT 1
    ");

    if (mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // REDIRECT SESUAI ROLE
        switch ($user['role']) {
            case 'tu':
                header("Location: dashboard/tu/index.php");
                break;
            case 'waka':
                header("Location: dashboard/waka/index.php");
                break;
            case 'bendahara':
                header("Location: dashboard/bendahara/index.php");
                break;
            case 'kepsek':
                header("Location: dashboard/kepsek/index.php");
                break;
            case 'operator':
                header("Location: dashboard/operator/index.php");
                break;
            default:
                $error = "Role tidak dikenali";
        }
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Inventaris</title>
</head>
<body>

<h2>🔐 Login Sistem Inventaris</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form method="post">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

</body>
</html>
