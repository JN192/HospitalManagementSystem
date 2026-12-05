<?php
require_once __DIR__ . '/../models/Dashboard.php';

unset($_SESSION['temporary_passwords']);

$summary = Dashboard::getSummary();

require_once __DIR__ . '/../views/dashboard.php';
