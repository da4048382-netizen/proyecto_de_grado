-- Migración para crear tablas de informes académicos, servicio social y recuperación de contraseñas
-- Fecha: 2025-01-16

-- Tabla para informes académicos de estudiantes
CREATE TABLE `informes_academicos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `maestro_id` int(11) NOT NULL,
  `materia` varchar(100) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `rendimiento_academico` text NOT NULL,
  `llegadas_tarde` int(11) DEFAULT 0,
  `observaciones_tardanzas` text,
  `recomendaciones` text NOT NULL,
  `consolidado_notas` text NOT NULL,
  `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `maestro_id` (`maestro_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla para registro de servicio social
CREATE TABLE `servicio_social` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `institucion` varchar(200) NOT NULL,
  `supervisor_institucion` varchar(100) NOT NULL,
  `telefono_supervisor` varchar(20) NOT NULL,
  `correo_supervisor` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `horas_requeridas` int(11) NOT NULL DEFAULT 80,
  `horas_completadas` int(11) DEFAULT 0,
  `actividades_realizadas` text,
  `evaluacion_supervisor` text,
  `estado` enum('pendiente', 'en_proceso', 'completado', 'cancelado') DEFAULT 'pendiente',
  `observaciones` text,
  `fecha_registro` timestamp DEFAULT CURRENT_TIMESTAMP,
  `registrado_por` int(11) NOT NULL, -- ID del administrador que registró
  PRIMARY KEY (`id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `registrado_por` (`registrado_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla para solicitudes de recuperación de contraseña
CREATE TABLE `solicitudes_password` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_tipo` enum('estudiante', 'maestro', 'acudiente', 'coordinadora', 'rector', 'psicologo', 'personal') NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `cedula_usuario` varchar(20) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `correo_usuario` varchar(100) NOT NULL,
  `motivo_solicitud` text NOT NULL,
  `estado` enum('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
  `nueva_password` varchar(50),
  `fecha_solicitud` timestamp DEFAULT CURRENT_TIMESTAMP,
  `fecha_respuesta` timestamp NULL,
  `respondido_por` int(11), -- ID del administrador que respondió
  `observaciones_admin` text,
  PRIMARY KEY (`id`),
  KEY `usuario_tipo_id` (`usuario_tipo`, `usuario_id`),
  KEY `respondido_por` (`respondido_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla para notificaciones del sistema
CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_tipo` enum('estudiante', 'maestro', 'acudiente', 'coordinadora', 'rector', 'psicologo', 'personal', 'administrador') NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('info', 'warning', 'success', 'error') DEFAULT 'info',
  `leida` boolean DEFAULT FALSE,
  `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `usuario_tipo_id` (`usuario_tipo`, `usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Agregar restricciones de clave foránea
ALTER TABLE `informes_academicos`
  ADD CONSTRAINT `informes_academicos_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `informes_academicos_ibfk_2` FOREIGN KEY (`maestro_id`) REFERENCES `maestros` (`ID`) ON DELETE CASCADE;

ALTER TABLE `servicio_social`
  ADD CONSTRAINT `servicio_social_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `servicio_social_ibfk_2` FOREIGN KEY (`registrado_por`) REFERENCES `administradores` (`ID`) ON DELETE CASCADE;

ALTER TABLE `solicitudes_password`
  ADD CONSTRAINT `solicitudes_password_ibfk_1` FOREIGN KEY (`respondido_por`) REFERENCES `administradores` (`ID`) ON DELETE SET NULL;