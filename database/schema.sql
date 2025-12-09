CREATE TABLE IF NOT EXISTS heroes (
    uuid CHAR(36) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    strength INT NOT NULL,
    agility INT NOT NULL,
    intelligence INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;