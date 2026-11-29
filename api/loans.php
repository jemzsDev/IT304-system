<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_rules.php';
$user = require_login($pdo);

switch ($_SERVER['REQUEST_METHOD']) {
  case 'GET':
    if ($user['role'] === 'admin') {
      respond(200, $pdo->query('SELECT * FROM loans')->fetchAll());
    }
    $st = $pdo->prepare('SELECT * FROM loans WHERE user_id = ?');
    $st->execute([$user['id']]);
    respond(200, $st->fetchAll());

  case 'POST': // borrow
    $b = body();
    if (empty($b['book_id'])) respond(422, ['error' => 'book_id required']);
    $err = check_borrow($pdo, $user['id'], $b['book_id']);
    if ($err === 'NOT_FOUND') respond(404, ['error' => 'Book not found']);
    if ($err) respond(409, ['error' => $err]);
    $pdo->beginTransaction();
    $st = $pdo->prepare("INSERT INTO loans (book_id, user_id, borrowed_at, due_date) VALUES (?, ?, CURDATE(), ?)");
    $st->execute([$b['book_id'], $user['id'], due_date()]);
    $pdo->prepare("UPDATE books SET status = 'borrowed' WHERE id = ?")->execute([$b['book_id']]);
    $pdo->commit();
    respond(201, ['message' => 'Borrowed', 'due_date' => due_date()]);

  case 'PUT': // return (Rule 5 and 6)
    require_admin($user);
    $b = body();
    $st = $pdo->prepare("SELECT * FROM loans WHERE id = ? AND returned_at IS NULL");
    $st->execute([$b['loan_id'] ?? 0]);
    $loan = $st->fetch();
    if (!$loan) respond(404, ['error' => 'Active loan not found']);
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE loans SET returned_at = CURDATE(), status = 'returned' WHERE id = ?")->execute([$loan['id']]);
    $pdo->prepare("UPDATE books SET status = 'available' WHERE id = ?")->execute([$loan['book_id']]);
    $pdo->commit();
    respond(200, ['message' => 'Returned']);

  default:
    respond(405, ['error' => 'Method not allowed']);
}
