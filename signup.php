<?php
session_start();
include 'db.php';

$success_message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO customers (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

    
    try {
        mysqli_query($conn, $sql);
        $success_message = "Η εγγραφή σας ολοκληρώθηκε με επιτυχία! Μπορείτε πλέον να συνδεθείτε στον λογαριασμό σας.";
    } catch (mysqli_sql_exception $e) {
        $error = "Το email χρησιμοποιείται ήδη. Δοκιμάστε κάποιο άλλο.";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Εγγραφή - Βιβλιοπωλείο το Κεντρί</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Δημιουργία Λογαριασμού</h1>
    <nav><ul><li><a href="index.php">Επιστροφή στην Αρχική</a></li></ul></nav>
</header>
<main>
    <section style="text-align: center;">
        <?php 
        if (!empty($success_message)) {
            echo "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; max-width: 400px; margin: 20px auto; font-weight: bold;'>$success_message</div>";
            echo "<a href='login.php'><button style='max-width: 400px; width: 100%;'>Μετάβαση στη Σύνδεση</button></a>";
        } else {
            echo "<h2 style='color: #1a4055;'>Γίνετε μέλος στο Βιβλιοπωλείο μας</h2>";
            
           
            if(!empty($error)) { 
                echo "<p style='color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; font-weight: bold;'>$error</p>"; 
            }
            
            echo '<form method="POST" action="signup.php">
                <label>Όνομα Χρήστη:</label><input type="text" name="username" required>
                <label>Email:</label><input type="email" name="email" required>
                <label>Κωδικός Πρόσβασης:</label><input type="password" name="password" required>
                <button type="submit" style="width: 100%; margin-top: 15px;">Εγγραφή Πελάτη</button>
            </form>';
        }
        ?>
    </section>
</main>
<footer><p>&copy; 2026 Βιβλιοπωλείο το Κεντρί</p></footer>
</body>
</html>