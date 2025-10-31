-- Crear tabla de solicitudes de recuperación de contraseña
CREATE TABLE IF NOT EXISTS `password_reset_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_tipo` ENUM('estudiante','maestro','acudiente','coordinadora','rector','psicologo','personal') NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `email_oficial` varchar(100) NOT NULL,
  `estado` ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
  `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `procesado_en` TIMESTAMP NULL DEFAULT NULL,
  `observacion_admin` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;