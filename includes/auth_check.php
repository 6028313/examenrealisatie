<?php

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol'])) {
    header('Location: login.php');
    exit;
}