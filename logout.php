<?php
require __DIR__ . '/auth.php';
adventureworks_logout();
header('Location: login.php');
exit;
