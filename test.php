<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
include __DIR__ . '/db.php';

echo "Connected successfully!";
?>
