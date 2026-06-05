<?php
session_start(); 

session_unset();
session_destroy();


echo "<script>
        alert('Αποσυνδεθήκατε με επιτυχία! Ελπίζουμε να σας ξαναδούμε σύντομα.');
        window.location.href = 'index.php';
      </script>";
exit();
?>