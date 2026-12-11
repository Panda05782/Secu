CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100),
  password VARCHAR(100),
  role VARCHAR(20)
);
INSERT INTO users (email, password, role) VALUES
('admin@acme-be.local','S3cur3P@ss!','admin'),
('compta@acme-be.local','Welcome2026','user');

CREATE TABLE secrets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content VARCHAR(255)
);
INSERT INTO secrets (content) VALUES ('FLAG{acces_direct_db_sans_least_privilege}');
