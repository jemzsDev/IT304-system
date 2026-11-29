cd ~/jamesr-system
cat > README.md <<'EOF'
# Library Book Borrowing System

## Problem
Our school library tracks borrowed books on paper. Books get lost, students borrow too many at once, and nobody knows who has overdue books. This system records every loan and enforces the borrowing rules automatically.

## Roles
- **Librarian:** adds books, approves borrowing, marks books as returned, views all loans.
- **Student:** logs in, views available books, borrows books, views their own loans.

## Resources
- **users:** id, username, password, full_name, role (admin/student)
- **books:** id, title, author, status (available/borrowed/lost)
- **loans:** id, book_id, user_id, borrowed_at, due_date, returned_at, status (active/returned/overdue)

## Rules
1. A book can only be borrowed if its status is available.
2. A student can have at most 3 active loans at once.
3. A student with an overdue loan cannot borrow another book.
4. The due date is automatically 7 days after borrowing.
5. Only the librarian can add books and mark returns.
6. Returning a book sets its status back to available.

## Key feature
The borrowing check (rules 1 to 3) must be verified in PHP, not only in React. React can be bypassed by calling the API directly (for example from Postman), so the server must be the final judge and reject invalid borrows with a 409 error.
EOF
ls# IT304-system
