CREATE DATABASE IF NOT EXISTS sesiones CHARACTER SET utf8mb4;
USE sesiones;
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(60) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('admin','socio','normal') NOT NULL
);
DELIMITER //
CREATE TRIGGER un_admin_insert BEFORE INSERT ON usuarios FOR EACH ROW
BEGIN
    IF NEW.tipo = 'admin' AND EXISTS (SELECT 1 FROM usuarios WHERE tipo = 'admin') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo puede existir un administrador';
    END IF;
END//
CREATE TRIGGER un_admin_update BEFORE UPDATE ON usuarios FOR EACH ROW
BEGIN
    IF NEW.tipo = 'admin' AND OLD.tipo <> 'admin' AND EXISTS (SELECT 1 FROM usuarios WHERE tipo = 'admin') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo puede existir un administrador';
    END IF;
END//
DELIMITER ;
