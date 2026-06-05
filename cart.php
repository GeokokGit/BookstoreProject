<?php
session_start();
include 'db.php';


if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$checkout_success = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout'])) {
    unset($_SESSION['cart']); // Αδειάζουμε το καλάθι
    $checkout_success = "Η παραγγελία σας ολοκληρώθηκε με επιτυχία! Σας ευχαριστούμε για την προτίμηση.";
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Το Καλάθι μου - Βιβλιοπωλείο το Κεντρί</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Το 🛒 Καλάθι Αγορών σας</h1>
    <nav>
        <ul>
            <li><a href="index.php">Συνέχεια Αγορών</a></li>
        </ul>
    </nav>
</header>
<main>
    <section style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        
        <?php
        if (!empty($checkout_success)) {
           
            echo "<div style='background-color: #d4edda; color: #155724; padding: 20px; border-radius: 5px; text-align: center; font-weight: bold; font-size: 18px;'>$checkout_success</div>";
            echo "<br><div style='text-align: center;'><a href='index.php'><button style='width: 50%;'>Επιστροφή στην Αρχική</button></a></div>";
        } else {
            echo "<h2 style='border-bottom: 2px solid #b3d1e6; padding-bottom: 10px;'>Η Παραγγελία σας</h2>";
            $total_price = 0;

            if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                echo "<ul style='list-style: none; padding: 0;'>";
                foreach ($_SESSION['cart'] as $book_id) {
                    $book_id = (int)$book_id; 
                    $sql = "SELECT title, price FROM books WHERE id = $book_id";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($row = mysqli_fetch_assoc($result)) {
                        echo "<li style='padding: 10px 0; border-bottom: 1px dashed #ccc; font-size: 18px; color: #2f5d77;'>";
                        echo "📖 " . $row['title'];
                        echo "<span style='float: right; color: #5c9bc0; font-weight: bold;'>" . $row['price'] . " €</span>";
                        echo "</li>";
                        $total_price += $row['price'];
                    }
                }
                echo "</ul>";
                
                echo "<h3 style='text-align: right; margin-top: 20px; color: #1a4055;'>Σύνολο Πληρωμής: <span style='color: #5c9bc0; font-size: 24px;'>" . number_format($total_price, 2) . " €</span></h3>";
                
                // Το κουμπί τώρα είναι μέσα σε φόρμα για να στείλει το αίτημα
                echo "<form method='POST' action='cart.php' style='background: transparent; box-shadow: none; padding: 0;'>";
                echo "<button type='submit' name='checkout' style='width: 100%; font-size: 18px;'>Ολοκλήρωση Παραγγελίας</button>";
                echo "</form>";
            } else {
                echo "<p style='text-align: center; color: #777; font-style: italic;'>Το καλάθι σας είναι άδειο. Προσθέστε κάποιο βιβλίο από τον κατάλογο!</p>";
            }
        }
        ?>
    </section>
</main>
<footer>
    <p>&copy; 2026 Βιβλιοπωλείο το Κεντρί </p>
</footer>
</body>
</html>