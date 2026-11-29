<?php
header('Content-Type: application/json');

$pdo = new PDO(
  'mysql:host=127.0.0.1;dbname=jamesrey_system;charset=utf8mb4',
  'root', '',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

function respond($code, $data) {
  http_response_code($code);
  echo json_encode($data);
  exit;
}

function body() {
  return json_decode(file_get_contents('php://input'), true) ?: [];
}
