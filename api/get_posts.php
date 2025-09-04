<?php
require '../config.php';

header("Content-Type: application/json; charset=UTF-8");

$posts = $pdo->query("SELECT id, slug, title, meta_desc, created_at 
                      FROM posts ORDER BY created_at DESC LIMIT 20")->fetchAll();

echo json_encode($posts);
