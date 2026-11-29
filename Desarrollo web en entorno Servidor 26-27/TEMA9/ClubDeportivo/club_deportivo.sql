CREATE DATABASE IF NOT EXISTS club_deportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE club_deportivo;

CREATE TABLE socio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Edad INT NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    `Teléfono` VARCHAR(20) NOT NULL,
    Foto VARCHAR(255) NOT NULL
);

CREATE TABLE servicio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    `Descripción` VARCHAR(150) NOT NULL,
    `Duración` INT NOT NULL,
    Precio DECIMAL(8, 2) NOT NULL
);

CREATE TABLE testimonio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Autor INT NOT NULL,
    Contenido TEXT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (Autor) REFERENCES socio(Id)
);

CREATE TABLE noticia (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Titulo VARCHAR(150) NOT NULL,
    Contenido TEXT NOT NULL,
    Imagen VARCHAR(255) NOT NULL,
    `Fecha publicación` DATE NOT NULL
);

CREATE TABLE citas (
    socio INT NOT NULL,
    servicio INT NOT NULL,
    Fecha DATE NOT NULL,
    Hora TIME NOT NULL,
    PRIMARY KEY(socio, Fecha, Hora),
    FOREIGN KEY(socio) REFERENCES socio(Id),
    FOREIGN KEY(servicio) REFERENCES servicio(Id)
);

INSERT INTO
    socio (Nombre, Edad, usuario, password, `Teléfono`, Foto)
VALUES
    (
        'Laura Ruiz',
        25,
        'laura',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
        '600000001',
        'imagenes/laura.jpg'
    ),
(
        'Pablo Martín',
        31,
        'pablo',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
        '600000002',
        'imagenes/pablo.jpg'
    ),
(
        'Ana López',
        22,
        'ana',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
        '600000003',
        'imagenes/ana.jpg'
    );

INSERT INTO
    servicio (`Descripción`, `Duración`, Precio)
VALUES
    ('Entrenamiento personal', 60, 25),
('Pilates', 45, 12),
('Fisioterapia', 30, 30);

INSERT INTO
    testimonio (Autor, Contenido, fecha)
VALUES
    (
        1,
        'Me gustan mucho las clases de pilates.',
        CURDATE()
    ),
(
        2,
        'Buen ambiente y buenos entrenadores.',
        CURDATE() - INTERVAL 2 DAY
    ),
(
        3,
        'Las instalaciones están muy bien.',
        CURDATE() - INTERVAL 3 DAY
    );

INSERT INTO
    noticia (Titulo, Contenido, Imagen, `Fecha publicación`)
VALUES
    (
        'Nuevas clases',
        'Este mes ampliamos las clases de pilates para que todos los socios puedan participar. Consulta los servicios disponibles en el club.',
        'imagenes/pilates.jpg',
        CURDATE() - INTERVAL 1 DAY
    ),
(
        'Horario del club',
        'El club abre de lunes a sábado. Consulta con nosotros los horarios de las actividades y reserva tu cita con antelación.',
        'imagenes/zonaPesas.jpg',
        CURDATE() - INTERVAL 2 DAY
    ),
(
        'Entrenamiento personal',
        'Ya puedes reservar sesiones individuales con nuestros entrenadores para mejorar tu condición física.',
        'imagenes/clases.jpg',
        CURDATE() - INTERVAL 3 DAY
    ),
(
        'Consejos deportivos',
        'Recuerda hidratarte y calentar antes de hacer ejercicio. Descansa entre sesiones de entrenamiento.',
        'imagenes/musculacion.jpg',
        CURDATE() - INTERVAL 4 DAY
    ),
(
        'Próximas actividades',
        'Pronto tendremos nuevas actividades para los socios del club.',
        'imagenes/actividades.jpg',
        CURDATE() + INTERVAL 7 DAY
    );

INSERT INTO
    citas
VALUES
    (1, 1, CURDATE(), '10:00'),
(2, 2, CURDATE() + INTERVAL 2 DAY, '11:00'),
(3, 3, CURDATE() - INTERVAL 2 DAY, '12:00');