<?php
session_start();

if (isset($_GET['taal']) && $_GET['taal'] == 'en') {
    $_SESSION['taal'] = 'en';
} else {
    $_SESSION['taal'] = 'nl';
}

if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: index.php');
}
exit;
