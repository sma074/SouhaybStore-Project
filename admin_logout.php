<?php
require 'config.php';
unset($_SESSION['is_admin']);
header('Location: admin_login.php');
exit;