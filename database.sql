DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role ENUM('admin','student') NOT NULL DEFAULT 'student'
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  status ENUM('available','borrowed','lost') NOT NULL DEFAULT 'available'
);

CREATE TABLE loans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  user_id INT NOT NULL,
  borrowed_at DATE NOT NULL,
  due_date DATE NOT NULL,
  returned_at DATE NULL,
  status ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
  FOREIGN KEY (book_id) REFERENCES books(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (username, password, full_name, role) VALUES
('admin',     'admin@123',   'Head Librarian', 'admin'),
('2026-0001', 'student@123', 'Student One',    'student'),
('2026-0002', 'student@123', 'Student Two',    'student'),
('2026-0003', 'student@123', 'Student Three',  'student');

INSERT INTO books (title, author, status) VALUES
('Clean Code',                'Robert Martin',    'borrowed'),
('The Pragmatic Programmer',  'Andy Hunt',        'borrowed'),
('Database System Concepts',  'Silberschatz',     'borrowed'),
('Learning PHP',              'David Sklar',      'borrowed'),
('Noli Me Tangere',           'Jose Rizal',       'available'),
('El Filibusterismo',         'Jose Rizal',       'available'),
('Introduction to Algorithms','Cormen',           'lost'),
('Eloquent JavaScript',       'Marijn Haverbeke', 'available');

INSERT INTO loans (book_id, user_id, borrowed_at, due_date, status) VALUES
(1, 2, '2026-11-25', '2026-12-02', 'active'),
(2, 2, '2026-11-25', '2026-12-02', 'active'),
(3, 2, '2026-11-25', '2026-12-02', 'active'),
(4, 3, '2026-11-10', '2026-11-17', 'overdue');
