<?php

session_start();


include 'db.php';


if (isset($_POST['add_to_cart'])) {
    $book_id = $_POST['book_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    array_push($_SESSION['cart'], $book_id);
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Βιβλιοπωλείο το Κεντρί - Αρχική</title>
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
    
    <div style="background-color: #c47425; padding: 10px; margin-top: 15px; border-radius: 5px; color: #fff; font-weight: bold;">
        <?php
        if (isset($_SESSION['user_name'])) {
            echo "Καλώς ήρθες, " . $_SESSION['user_name'] . "! | ";
            echo "<a href='logout.php' style='color: #fff; text-decoration: underline;'>Αποσύνδεση</a>";
        } else {
            echo "<a href='login.php' style='color: #fff; text-decoration: underline;'>Είσοδος</a> | ";
            echo "<a href='signup.php' style='color: #fff; text-decoration: underline;'>Εγγραφή Νέου Πελάτη</a>";
        }
        ?>
    </div>
</header>

<main>
    <section class="latest" style="text-align: center; margin-bottom: 30px;">
        <h2>Ο Κατάλογός Μας</h2>
        <p>Ανακαλύψτε τις τελευταίες εκδόσεις και τα κορυφαία βιβλία μας!</p>
    </section>

    <?php
    $sql = "SELECT * FROM books";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)) {
        echo '<section class="product">';
        echo '<img src="' . $row['image'] . '" alt="' . $row['title'] . '" class="product-image">';
        
        echo '<div class="product-details">';
        echo '<h2>' . $row['title'] . '</h2>';
        echo '<p>Κατηγορία: ' . $row['category'] . '</p>';
        echo '<p style="color: #a55e18; font-weight: bold; font-size: 18px;">Τιμή: ' . $row['price'] . '€</p>';
        
        // ΛΟΓΙΚΗ ΚΟΥΜΠΙΟΥ ΜΕ ΣΦΑΛΜΑ
        if (isset($_SESSION['user_name'])) {
            // Αν είναι συνδεδεμένος: Κανονικό κουμπί προσθήκης
            echo "<form method='POST' action='index.php' style='margin: 0; padding: 0;'>";
            echo "<input type='hidden' name='book_id' value='" . $row['id'] . "'>";
            echo "<button type='submit' name='add_to_cart' style='margin-top: 10px;'>🛒 Προσθήκη στο καλάθι</button>";
            echo "</form>";
        } else {
            // Αν ΔΕΝ είναι συνδεδεμένος: Εμφάνιση Κουμπιού που πετάει Σφάλμα (Alert)
            echo "<button type='button' onclick=\"alert('ΣΦΑΛΜΑ: Πρέπει να είστε συνδεδεμένοι για να αγοράσετε αυτό το βιβλίο!');\" style='margin-top: 10px; background-color: #888; color: #fff;'>🛒 Προσθήκη στο καλάθι</button>";
        }

        echo '</div>';
        echo '</section>';
    }
    ?>
</main>

<footer>
    <p>&copy; 2026 Βιβλιοπωλείο το Κεντρί </p>
</footer>
</body>
</html>