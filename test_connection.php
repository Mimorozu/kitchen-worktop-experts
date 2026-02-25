<?php
require_once 'includes/db_connect.php';

if ($conn) {
    echo "Database connection successful!";
} else {
    echo "Database connection failed.";
}
?>