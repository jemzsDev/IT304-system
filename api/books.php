<?php
require_once __DIR__ . '/_auth.php';
$user = require_login($pdo);

switch ($_SERVER['REQUEST_METHOD']) {
  case 'GET':
    respond(200, $pdo->query('SELECT * FROM books')->fetchAll());
  case 'POST':
    require_admin($user); // Rule 5
    $b = body();
    if (empty($b['title']) || empty($b['author'])) respond(422, ['error' => 'title and author required']);
    $st = $pdo->prepare("INSERT INTO books (title, author) VALUES (?, ?)");
    $st->execute([$b['title'], $b['author']]);
    respond(201, ['id' => $pdo->lastInsertId()]);
  default:
    respond(405, ['error' => 'Method not allowed']);
}
