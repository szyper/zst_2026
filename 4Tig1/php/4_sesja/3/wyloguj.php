<?php
    session_start();
    unset($_SESSION['warsztaty']);
    session_destroy();
    header('Location: index.php');
    exit();
?>