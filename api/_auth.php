<?php
require_once __DIR__ . '/_db.php';

function require_login($pdo) {
  $u = $_SERVER['PHP_AUTH_USER'] ?? '';
  $p = $_SERVER['PHP_AUTH_PW'] ?? '';
  $st = $pdo->prepare('SELECT * FROM users WHERE username = ? AND password = ?');
  $st->execute([$u, $p]);
  $user = $st->fetch();
  if (!$user) respond(401, ['error' => 'Login required']);
  return $user;
}

function require_admin($user) {
  if ($user['role'] !== 'admin') respond(403, ['error' => 'Librarian only']);
}
