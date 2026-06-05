<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM customers WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            
            $_SESSION['user_name'] = $row['username'];
            
            
            echo "<script>
                    alert('Επιτυχής σύνδεση! Καλώς ήρθατε στο Βιβλιοπωλείο Το Κεντρί.');
                    window.location.href = 'index.php';
                  </script>";
            exit();
        } else {
            $error = "Λάθος κωδικός πρόσβασης!";
        }
    } else {
        $error = "Δεν βρέθηκε λογαριασμός με αυτό το email.";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Είσοδος - Βιβλιοπωλείο το Κεντρί</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Σύνδεση Πελάτη</h1>
    <nav><ul><li><a href="index.php">Επιστροφή στην Αρχική</a></li></ul></nav>
</header>
<main>
    <section style="text-align: center;">
        <h2 style="color: #1a4055;">Καλώς ήρθατε ξανά!</h2>
        <?php if(!empty($error)) { echo "<p style='color: red; font-weight: bold;'>$error</p>"; } ?>
        
        <form method="POST" action="login.php">
            <label>Το Email σας:</label>
            <input type="email" name="email" required>
            
            <label>Ο Κωδικός σας:</label>
            <input type="password" name="password" required>
            
            <button type="submit" style="width: 100%; margin-top: 15px;">Είσοδος</button>
        </form>
    </section>
</main>
<footer><p>&copy; 2026 Βιβλιοπωλείο το Κεντρί</p></footer>
</body>
</html>