<?php
/**
 * Market Comparison - Logout
 */
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
