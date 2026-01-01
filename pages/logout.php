<?php
require_once('../includes/db.php');

unset($_SESSION['user']);
set_flash('info', 'You have been logged out.');
redirect('home.php');
?>
