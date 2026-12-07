USE agenda2023;

INSERT INTO users (name, email, password_hash)
VALUES (
  'Juanito Version Demo',
  'juan',
  '$2y$12$wbeCRYz9dR59/1YTVNTn2eSkMziQAwJCp9n/D/8D8.DFv56WsfoLO'
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password_hash = VALUES(password_hash);
