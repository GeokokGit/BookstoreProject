<?php session_start(); ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Social Media - Βιβλιοπωλείο το Κεντρί</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<header>
    <img src="images/logo.png" alt="Λογότυπο Το Κεντρί" style="max-width: 150px; display: block; margin: 0 auto 15px auto; border-radius: 50%;">
    <h1>Καλώς ήρθατε στο Βιβλιοπωλείο το Κεντρί</h1>
    <nav>
        <ul>
            <li><a href="index.php">Αρχική / Προϊόντα</a></li>
            <li><a href="about.php">About us</a></li>
            <li><a href="links.php">Socials</a></li>
            <li><a href="contact.php">Επικοινωνία</a></li>
        </ul>
    </nav>
    <div style="background-color: #ff9933; padding: 10px; margin-top: 15px; border-radius: 5px; color: #fff; font-weight: bold;">
        <?php
        if (isset($_SESSION['user_name'])) {
            echo "Καλώς ήρθες, " . $_SESSION['user_name'] . "! | ";
            echo "<a href='cart.php' style='color: #fff; text-decoration: underline;'>🛒 Το Καλάθι μου (" . (isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0) . ")</a> | ";
            echo "<a href='logout.php' style='color: #fff; text-decoration: underline;'>Αποσύνδεση</a>";
        } else {
            echo "<a href='login.php' style='color: #fff; text-decoration: underline;'>Είσοδος</a> | <a href='signup.php' style='color: #fff; text-decoration: underline;'>Εγγραφή Νέου Πελάτη</a>";
        }
        ?>
    </div>
</header>

<main>
    <section class="social">
        <h2>Ακολουθήστε μας στα Social: </h2>
        <ul>
            <li><a href="https://www.facebook.com/tokentribooks/"><i class="fa-brands fa-facebook"></i>Facebook</a></li>
            <li><a href="https://www.instagram.com/tokentribooks/"><i class="fa-brands fa-instagram"></i>Instagram</a></li>
            <li><a href="https://x.com/tokentribooks/"><i class="fa-brands fa-x-twitter"></i>Twitter</a></li>
        </ul>
    </section>
</main>

<footer>
    <p>&copy; 2026 Βιβλιοπωλείο το Κεντρί </p>
</footer>
</body>
</html>