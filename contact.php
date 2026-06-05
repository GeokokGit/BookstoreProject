<?php 
session_start(); 

$success_message = "";
$error_message = "";

// Ελέγχουμε αν πατήθηκε το κουμπί της φόρμας
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ΕΛΕΓΧΟΣ: Είναι ο χρήστης συνδεδεμένος;
    if (!isset($_SESSION['user_name'])) {
        // Αν ΔΕΝ είναι, του βγάζουμε κόκκινο μήνυμα σφάλματος
        $error_message = "ΣΦΑΛΜΑ: Πρέπει να είστε συνδεδεμένοι ως πελάτης για να μας στείλετε μήνυμα!";
    } else {
        // Αν ΕΙΝΑΙ συνδεδεμένος, προχωράει κανονικά
        $success_message = "Το μήνυμά σας στάλθηκε με επιτυχία! Θα επικοινωνήσουμε σύντομα μαζί σας.";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Επικοινωνία - Βιβλιοπωλείο το Κεντρί</title>
    <link rel="stylesheet" href="style.css">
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
            <li><a href="cart.php">🛒 Καλάθι (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
        </ul>
    </nav>
    
    <div style="background-color: #ff9933; padding: 10px; margin-top: 15px; border-radius: 5px; color: #fff; font-weight: bold;">
        <?php
        if (isset($_SESSION['user_name'])) {
            echo "Καλώς ήρθες, " . $_SESSION['user_name'] . "! | ";
            echo "<a href='logout.php' style='color: #fff; text-decoration: underline;'>Αποσύνδεση</a>";
        } else {
            echo "<a href='login.php' style='color: #fff; text-decoration: underline;'>Είσοδος</a> | <a href='signup.php' style='color: #fff; text-decoration: underline;'>Εγγραφή Νέου Πελάτη</a>";
        }
        ?>
    </div>
</header>

<main>
    <section class="contact" style="text-align: center; max-width: 500px; margin: 0 auto;">
        <h2 style="color: #35424a;">Επικοινωνήστε μαζί μας </h2> 
        <p>Τηλέφωνο: 2310275349</p>
        <p>Email: tokentribooks@gmail.com</p>
        <hr style="border: 1px solid #ccc; margin: 20px 0;">
        
        <?php 
        // Αν υπάρχει μήνυμα επιτυχίας (Πράσινο κουτί)
        if (!empty($success_message)) { 
            echo "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;'>$success_message</div>";
        } 
        // Αν υπάρχει μήνυμα σφάλματος (Κόκκινο κουτί)
        if (!empty($error_message)) { 
            echo "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;'>$error_message</div>";
        }
        ?>

        <form method="POST" action="contact.php">
            <label style="font-weight: bold;">Το Όνομά σας:</label><br>
            <input type="text" name="name" required><br><br>

            <label style="font-weight: bold;">Το Email σας:</label><br>
            <input type="email" name="email" required><br><br>
            
            <label style="font-weight: bold;">Το μήνυμά σας:</label><br>
            <textarea name="message" rows="5" required></textarea><br><br>
            
            <?php 
            // Έξυπνο Κουμπί: Αλλάζει συμπεριφορά αν δεν είσαι συνδεδεμένος
            if (!isset($_SESSION['user_name'])) {
                // Κουμπί που πετάει το σφάλμα κατευθείαν στην οθόνη (Alert)
                echo "<button type='button' onclick=\"alert('ΣΦΑΛΜΑ: Πρέπει να είστε συνδεδεμένοι ως πελάτης για να μας στείλετε μήνυμα!');\" style='width: 100%; background-color: #888;'>Αποστολή Μηνύματος</button>";
            } else {
                // Κανονικό κουμπί αποστολής (Submit)
                echo "<button type='submit' style='width: 100%;'>Αποστολή Μηνύματος</button>";
            }
            ?>
        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 Βιβλιοπωλείο το Κεντρί </p>
</footer>
</body>
</html>