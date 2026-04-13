-- TABLA 1: equipos_laboratorio
CREATE TABLE equipos_laboratorio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_serie VARCHAR(50) UNIQUE,
    nombre_equipo VARCHAR(100),
    tipo ENUM('Computadora', 'Proyector', 'Servidor', 'Redes'),
    fecha_adquisicion DATE,
    estado_operativo TINYINT(1)
);

-- TABLA 2: eventos_academicos
CREATE TABLE eventos_academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo_evento VARCHAR(150),
    descripcion TEXT,
    fecha_evento DATETIME,
    modalidad ENUM('Presencial', 'Virtual', 'Híbrido'),
    cupo_maximo INT
);