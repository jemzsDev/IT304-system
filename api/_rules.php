<?php
// Rules 1-3 from README. Returns null if OK, or an error message.
function check_borrow($pdo, $user_id, $book_id) {
  $st = $pdo->prepare('SELECT status FROM books WHERE id = ?');
  $st->execute([$book_id]);
  $book = $st->fetch();
  if (!$book) return 'NOT_FOUND';

  // Rule 1: book must be available
  if ($book['status'] !== 'available') return 'Book is not available';

  // Rule 2: max 3 active loans
  $st = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE user_id = ? AND returned_at IS NULL");
  $st->execute([$user_id]);
  if ($st->fetchColumn() >= 3) return 'Borrow limit reached (max 3 active loans)';

  // Rule 3: no overdue loans
  $st = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE user_id = ? AND returned_at IS NULL AND (status = 'overdue' OR due_date < CURDATE())");
  $st->execute([$user_id]);
  if ($st->fetchColumn() > 0) return 'You have an overdue book';

  return null;
}

// Rule 4: due date is 7 days after borrowing
function due_date() {
  return date('Y-m-d', strtotime('+7 days'));
}
