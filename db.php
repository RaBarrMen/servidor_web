<?php
$pdo = new PDO('mysql:host=localhost;dbname=miapp_db;charset=utf8mb4', 'miapp', '123');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
