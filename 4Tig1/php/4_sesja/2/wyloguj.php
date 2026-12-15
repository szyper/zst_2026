<?php
    session_name('ZST_SESJA');
    session_start();

    $_SESSION = [];

    session_destroy();

    header('Location: index.php');
    exit();

?>