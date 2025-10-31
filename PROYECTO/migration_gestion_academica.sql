-- Migración para Sistema de Gestión Académica
-- Fecha: 2025-01-16

-- Tabla para consolidados de estudiantes
CREATE TABLE IF NOT EXISTS consolidados_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    periodo VARCHAR(50) NOT NULL,
    nota1 DECIMAL(3,1) NOT NULL,
    nota2 DECIMAL(3,1) NOT NULL,
    nota3 DECIMAL(3,1) NOT NULL,
    promedio DECIMAL(3,1) GENERATED ALWAYS AS ((nota1 + nota2 + nota3) / 3) STORED,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estudiante_periodo (estudiante_id, periodo),
    INDEX idx_maestro (maestro_id),
    INDEX idx_fecha_registro (fecha_registro)
);

-- Tabla para recomendaciones de estudiantes
CREATE TABLE IF NOT EXISTS recomendaciones_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    tipo ENUM('academica', 'comportamental', 'personal', 'extracurricular') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    prioridad ENUM('baja', 'media', 'alta') DEFAULT 'media',
    estado ENUM('activa', 'en_proceso', 'completada', 'cancelada') DEFAULT 'activa',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_maestro (maestro_id),
    INDEX idx_tipo_prioridad (tipo, prioridad),
    INDEX idx_estado (estado)
);

-- Tabla para anotaciones de estudiantes
CREATE TABLE IF NOT EXISTS anotaciones_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    tipo ENUM('positiva', 'negativa', 'informativa') NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_incidente DATE NOT NULL,
    severidad ENUM('baja', 'media', 'alta') NULL,
    acciones_tomadas TEXT NULL,
    requiere_seguimiento BOOLEAN DEFAULT FALSE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_maestro (maestro_id),
    INDEX idx_tipo_severidad (tipo, severidad),
    INDEX idx_fecha_incidente (fecha_incidente),
    INDEX idx_seguimiento (requiere_seguimiento)
);

-- Tabla para llegadas tarde
CREATE TABLE IF NOT EXISTS llegadas_tarde (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_reporta_id INT NOT NULL,
    fecha_llegada DATE NOT NULL,
    hora_llegada TIME NOT NULL,
    hora_inicio_clase TIME NOT NULL,
    minutos_tarde INT GENERATED ALWAYS AS (TIME_TO_SEC(TIMEDIFF(hora_llegada, hora_inicio_clase)) / 60) STORED,
    materia VARCHAR(100) NOT NULL,
    motivo_reportado VARCHAR(500) NULL,
    justificacion_aceptada BOOLEAN DEFAULT FALSE,
    observaciones TEXT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_maestro (maestro_reporta_id),
    INDEX idx_fecha_llegada (fecha_llegada),
    INDEX idx_minutos_tarde (minutos_tarde)
);

-- Tabla para horas de labor social
CREATE TABLE IF NOT EXISTS horas_labor_social (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_supervisor_id INT NOT NULL,
    actividad VARCHAR(200) NOT NULL,
    descripcion_actividad TEXT NOT NULL,
    lugar_actividad VARCHAR(200) NOT NULL,
    fecha_actividad DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    horas_completadas DECIMAL(4,2) NOT NULL,
    estado ENUM('registrada', 'validada', 'rechazada') DEFAULT 'registrada',
    observaciones_maestro TEXT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_maestro (maestro_supervisor_id),
    INDEX idx_fecha_actividad (fecha_actividad),
    INDEX idx_estado (estado)
);

-- Tabla para seguimiento académico general
CREATE TABLE IF NOT EXISTS seguimiento_academico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    tipo_seguimiento ENUM('consolidado', 'recomendacion', 'anotacion', 'llegada_tarde', 'labor_social') NOT NULL,
    referencia_id INT NOT NULL,
    observaciones_adicionales TEXT NULL,
    fecha_seguimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_maestro (maestro_id),
    INDEX idx_tipo_referencia (tipo_seguimiento, referencia_id)
);

-- Crear tablas básicas si no existen
CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    grado VARCHAR(20) NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS maestros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo
INSERT IGNORE INTO estudiantes (cedula, nombre, apellido, grado) VALUES
('1234567890', 'Juan', 'Pérez', '10A'),
('0987654321', 'María', 'González', '11B'),
('1122334455', 'Carlos', 'Rodríguez', '9C');

INSERT IGNORE INTO maestros (cedula, nombre, apellido, especialidad) VALUES
('9876543210', 'Ana', 'Martínez', 'Matemáticas'),
('5432167890', 'Luis', 'García', 'Español'),
('1357924680', 'Carmen', 'López', 'Ciencias');

-- Insertar algunos datos de ejemplo para las nuevas tablas
INSERT IGNORE INTO consolidados_estudiantes (estudiante_id, maestro_id, periodo, nota1, nota2, nota3, observaciones) VALUES
(1, 1, '2025-1', 4.5, 4.2, 4.8, 'Excelente desempeño en matemáticas'),
(2, 2, '2025-1', 3.8, 4.0, 3.9, 'Buen rendimiento, puede mejorar en participación'),
(3, 3, '2025-1', 4.1, 4.3, 4.0, 'Estudiante aplicado y responsable');

INSERT IGNORE INTO recomendaciones_estudiantes (estudiante_id, maestro_id, tipo, titulo, descripcion, prioridad) VALUES
(1, 1, 'academica', 'Participar en olimpiadas matemáticas', 'El estudiante muestra gran aptitud para las matemáticas y debería participar en competencias', 'alta'),
(2, 2, 'comportamental', 'Mejorar participación en clase', 'Incentivar la participación activa durante las clases de español', 'media');

INSERT IGNORE INTO anotaciones_estudiantes (estudiante_id, maestro_id, tipo, categoria, titulo, descripcion, fecha_incidente, severidad) VALUES
(1, 1, 'positiva', 'Académico', 'Excelente presentación', 'Realizó una presentación excepcional sobre geometría', CURDATE(), NULL),
(3, 3, 'negativa', 'Comportamiento', 'Llegada tarde reiterada', 'Tercera llegada tarde en la semana', CURDATE(), 'media');

INSERT IGNORE INTO llegadas_tarde (estudiante_id, maestro_reporta_id, fecha_llegada, hora_llegada, hora_inicio_clase, materia, motivo_reportado, justificacion_aceptada) VALUES
(3, 3, CURDATE(), '07:15:00', '07:00:00', 'Ciencias Naturales', 'Problemas de transporte', FALSE);

INSERT IGNORE INTO horas_labor_social (estudiante_id, maestro_supervisor_id, actividad, descripcion_actividad, lugar_actividad, fecha_actividad, hora_inicio, hora_fin, horas_completadas, estado) VALUES
(2, 2, 'Limpieza de jardines', 'Mantenimiento y limpieza de las áreas verdes del colegio', 'Jardines del colegio', CURDATE(), '08:00:00', '12:00:00', 4.00, 'validada');