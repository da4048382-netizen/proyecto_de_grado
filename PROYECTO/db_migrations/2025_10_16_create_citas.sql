-- Tabla de gestión de citas
CREATE TABLE IF NOT EXISTS `citas` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `solicitante_documento` VARCHAR(50) NOT NULL,
  `solicitante_nombre` VARCHAR(100) NOT NULL,
  `solicitante_apellidos` VARCHAR(100) NOT NULL,
  `solicitante_rol` VARCHAR(30) NOT NULL,
  `destinatario_documento` VARCHAR(50) NOT NULL,
  `destinatario_rol` VARCHAR(30) NOT NULL,
  `motivo` TEXT NOT NULL,
  `estado` ENUM('pendiente','aprobada','rechazada','reprogramada') NOT NULL DEFAULT 'pendiente',
  `fecha_programada` VARCHAR(40) NULL,
  `fecha_solicitud` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`solicitante_documento`),
  INDEX (`destinatario_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;