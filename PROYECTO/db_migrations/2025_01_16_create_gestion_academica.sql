-- Migración para crear tablas del sistema de gestión académica
-- Fecha: 2025-01-16
-- Descripción: Tablas para consolidados, recomendaciones, anotaciones, llegadas tarde y horas de labor social

-- Tabla para consolidados de estudiantes
CREATE TABLE IF NOT EXISTS consolidados_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    periodo VARCHAR(20) NOT NULL,
    materia VARCHAR(100) NOT NULL,
    nota_periodo1 DECIMAL(3,1) DEFAULT NULL,
    nota_periodo2 DECIMAL(3,1) DEFAULT NULL,
    nota_periodo3 DECIMAL(3,1) DEFAULT NULL,
    nota_periodo4 DECIMAL(3,1) DEFAULT NULL,
    nota_final DECIMAL(3,1) DEFAULT NULL,
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_periodo (estudiante_id, periodo),
    INDEX idx_maestro_materia (maestro_id, materia)
);

-- Tabla para recomendaciones de estudiantes
CREATE TABLE IF NOT EXISTS recomendaciones_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    tipo_recomendacion ENUM('academica', 'comportamental', 'general') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    prioridad ENUM('baja', 'media', 'alta') DEFAULT 'media',
    estado ENUM('activa', 'en_progreso', 'completada', 'cancelada') DEFAULT 'activa',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_tipo (estudiante_id, tipo_recomendacion),
    INDEX idx_maestro_fecha (maestro_id, fecha_creacion)
);

-- Tabla para anotaciones de estudiantes
CREATE TABLE IF NOT EXISTS anotaciones_estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    tipo_anotacion ENUM('positiva', 'negativa', 'neutral') NOT NULL,
    categoria ENUM('academico', 'disciplinario', 'participacion', 'asistencia', 'otro') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_incidente DATE NOT NULL,
    gravedad ENUM('leve', 'moderada', 'grave') DEFAULT 'leve',
    acciones_tomadas TEXT,
    requiere_seguimiento BOOLEAN DEFAULT FALSE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_fecha (estudiante_id, fecha_incidente),
    INDEX idx_maestro_categoria (maestro_id, categoria),
    INDEX idx_tipo_gravedad (tipo_anotacion, gravedad)
);

-- Tabla para registro de llegadas tarde
CREATE TABLE IF NOT EXISTS llegadas_tarde (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    fecha_llegada_tarde DATE NOT NULL,
    hora_llegada TIME NOT NULL,
    hora_inicio_clase TIME NOT NULL,
    minutos_tarde INT NOT NULL,
    materia VARCHAR(100),
    motivo_reportado VARCHAR(500),
    justificacion_aceptada BOOLEAN DEFAULT FALSE,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_fecha (estudiante_id, fecha_llegada_tarde),
    INDEX idx_maestro_materia (maestro_id, materia),
    INDEX idx_fecha_llegada (fecha_llegada_tarde)
);

-- Tabla para registro de horas de labor social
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
    observaciones_maestro TEXT,
    evidencia_url VARCHAR(500),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_validacion TIMESTAMP NULL,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_supervisor_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_fecha (estudiante_id, fecha_actividad),
    INDEX idx_maestro_estado (maestro_supervisor_id, estado),
    INDEX idx_fecha_actividad (fecha_actividad)
);

-- Tabla para seguimiento de progreso académico
CREATE TABLE IF NOT EXISTS seguimiento_academico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    maestro_id INT NOT NULL,
    periodo_academico VARCHAR(20) NOT NULL,
    promedio_general DECIMAL(3,1),
    materias_perdidas INT DEFAULT 0,
    materias_ganadas INT DEFAULT 0,
    total_materias INT DEFAULT 0,
    observaciones_generales TEXT,
    recomendaciones_mejora TEXT,
    fecha_evaluacion DATE NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(ID) ON DELETE CASCADE,
    FOREIGN KEY (maestro_id) REFERENCES maestros(ID) ON DELETE CASCADE,
    INDEX idx_estudiante_periodo (estudiante_id, periodo_academico),
    INDEX idx_fecha_evaluacion (fecha_evaluacion)
);

-- Insertar datos de ejemplo para pruebas
INSERT INTO consolidados_estudiantes (estudiante_id, maestro_id, periodo, materia, nota_periodo1, nota_periodo2, nota_periodo3, nota_periodo4, nota_final, observaciones) VALUES
(1, 1, '2025-1', 'Matemáticas', 4.2, 3.8, 4.0, 4.1, 4.0, 'Estudiante con buen rendimiento, necesita reforzar álgebra'),
(18, 1, '2025-1', 'Matemáticas', 3.5, 3.2, 3.8, 3.6, 3.5, 'Requiere apoyo adicional en geometría'),
(1, 2, '2025-1', 'Español', 4.5, 4.3, 4.4, 4.6, 4.4, 'Excelente comprensión lectora y expresión escrita');

INSERT INTO recomendaciones_estudiantes (estudiante_id, maestro_id, tipo_recomendacion, titulo, descripcion, prioridad, estado) VALUES
(1, 1, 'academica', 'Reforzar conceptos de álgebra', 'Se recomienda práctica adicional en ecuaciones lineales y cuadráticas', 'media', 'activa'),
(18, 1, 'comportamental', 'Mejorar participación en clase', 'Incentivar la participación activa durante las explicaciones', 'baja', 'activa'),
(1, 2, 'general', 'Potenciar habilidades de liderazgo', 'El estudiante muestra capacidades de liderazgo que pueden desarrollarse', 'alta', 'en_progreso');

INSERT INTO anotaciones_estudiantes (estudiante_id, maestro_id, tipo_anotacion, categoria, titulo, descripcion, fecha_incidente, gravedad, acciones_tomadas, requiere_seguimiento) VALUES
(1, 1, 'positiva', 'participacion', 'Excelente participación', 'Participó activamente en la resolución de problemas matemáticos', '2025-01-15', 'leve', 'Reconocimiento público', FALSE),
(18, 1, 'negativa', 'disciplinario', 'Interrupción en clase', 'Interrumpió la explicación del tema con conversaciones', '2025-01-14', 'leve', 'Llamado de atención verbal', TRUE),
(1, 2, 'positiva', 'academico', 'Trabajo excepcional', 'Entregó ensayo con análisis profundo y creatividad', '2025-01-13', 'leve', 'Felicitación escrita', FALSE);

INSERT INTO llegadas_tarde (estudiante_id, maestro_id, fecha_llegada_tarde, hora_llegada, hora_inicio_clase, minutos_tarde, materia, motivo_reportado, justificacion_aceptada, observaciones) VALUES
(18, 1, '2025-01-15', '07:15:00', '07:00:00', 15, 'Matemáticas', 'Problemas de transporte público', TRUE, 'Justificación válida, se le permitió ingresar'),
(1, 2, '2025-01-14', '08:10:00', '08:00:00', 10, 'Español', 'Se quedó dormido', FALSE, 'Tercera vez en el mes, se debe hacer seguimiento'),
(18, 2, '2025-01-13', '08:05:00', '08:00:00', 5, 'Español', 'Ayudó a compañero accidentado', TRUE, 'Acción solidaria justificada');

INSERT INTO horas_labor_social (estudiante_id, maestro_supervisor_id, actividad, descripcion_actividad, lugar_actividad, fecha_actividad, hora_inicio, hora_fin, horas_completadas, estado, observaciones_maestro) VALUES
(1, 1, 'Limpieza de aulas', 'Organización y limpieza de salones de clase', 'Aulas del segundo piso', '2025-01-15', '14:00:00', '16:00:00', 2.00, 'validada', 'Trabajo realizado con dedicación y responsabilidad'),
(18, 2, 'Apoyo en biblioteca', 'Organización de libros y apoyo a estudiantes menores', 'Biblioteca institucional', '2025-01-14', '15:00:00', '17:30:00', 2.50, 'validada', 'Excelente actitud de servicio'),
(1, 1, 'Mantenimiento de jardines', 'Cuidado de plantas y limpieza de zonas verdes', 'Jardines frontales', '2025-01-13', '13:00:00', '15:00:00', 2.00, 'registrada', 'Pendiente de validación');

-- Crear índices adicionales para optimizar consultas
CREATE INDEX idx_consolidados_periodo_materia ON consolidados_estudiantes(periodo, materia);
CREATE INDEX idx_recomendaciones_estado_prioridad ON recomendaciones_estudiantes(estado, prioridad);
CREATE INDEX idx_anotaciones_fecha_tipo ON anotaciones_estudiantes(fecha_incidente, tipo_anotacion);
CREATE INDEX idx_labor_social_horas ON horas_labor_social(horas_completadas, estado);