<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=todolist;charset=utf8mb4',
    'root',
    'VOTRE_MOT_DE_PASSE',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
