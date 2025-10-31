-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-10-2025 a las 00:25:45
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `plataforma`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acudientes`
--

CREATE TABLE `acudientes` (
  `ID` int(11) NOT NULL,
  `cedula` int(15) DEFAULT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `correo` varchar(40) NOT NULL,
  `direccion` varchar(30) NOT NULL,
  `estudiantes` varchar(80) NOT NULL,
  `poblacion` varchar(50) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `acudientes`
--

INSERT INTO `acudientes` (`ID`, `cedula`, `nombre`, `apellidos`, `telefono`, `correo`, `direccion`, `estudiantes`, `poblacion`, `contrasena`, `foto`) VALUES
(1, 3435363, 'Maria', 'ruiz torres', '3218907654', 'mariaruiz@gmail.com', '', 'carlos lopez ruiz', 'mestizo', '123abc', ''),
(2, 5757627, 'andres', 'velasquez carmona', '3131353689', 'carandres@gmail.com', '', 'jose luis velasquez ramir', 'desplazado', '456678bc', ''),
(3, 565767897, 'Astrid liliana', 'Alcaraz Palacio', '3026337887', 'astrdalcaraz85@gmail.com', '', 'JOSE DAVID VASQUEZ ALCARAZ', 'desplazado', '232324abc', ''),
(4, 34354266, 'Jaime Alberto', 'Garzon lopera', '3222556688', 'jaime32424@gmail.com', '', 'Felipe Garzon ocampo', 'afrodescendiente', '353547jk', ''),
(5, 4534356, 'Juan', 'roman perez', '3145777854', 'romanJuan46@gmail.com', '', 'alejandra roman loaiza, santiago roman loaiza', 'mestizo', '56557678vb', ''),
(54, 64764, 'JUAN', 'TORRES LOPEZ', '31325278', 'JUAN@GMAIL.COM', '', 'ramon lopez', 'desplazado', '123', 'FOTO.jpg'),
(63, 54746778, 'carlos', 'roman LOPEZ', '31325278', 'roman@GMAIL.COM', 'CRA43_#7', 'ramon lopez', 'afrodescendiente', '123', 'FOTO.jpg'),
(67, 544774, 'carlos', 'roman LOPEZ', '31325278', 'roman@GMAIL.COM', '', 'ramon lopez', 'afrodescendiente', '2425', 'FOTO.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `ID` int(11) NOT NULL,
  `cedula` int(15) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` int(25) NOT NULL,
  `correo` varchar(25) NOT NULL,
  `horario` varchar(30) NOT NULL,
  `foto` longblob NOT NULL,
  `contrasena` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`ID`, `cedula`, `nombre`, `apellidos`, `telefono`, `correo`, `horario`, `foto`, `contrasena`) VALUES
(1, 32278817, 'Dori luz', 'Isaza ', 315635637, 'doriisa89@gmail.com', '8:00am- 1:30pm    -2:20pm-5:45', '', '123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `coordinadora`
--

CREATE TABLE `coordinadora` (
  `ID` int(11) NOT NULL,
  `cedula` int(15) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` int(25) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `horario` varchar(50) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `coordinadora`
--

INSERT INTO `coordinadora` (`ID`, `cedula`, `nombre`, `apellidos`, `telefono`, `correo`, `direccion`, `horario`, `estado`, `contrasena`, `foto`) VALUES
(1, 15378943, 'Francisco', 'Mejia  Martinez', 312243536, 'francismejia45@gmail.com', '', '8:00am- 1:30pm    -2:20pm-5:00pm', '', '4332526abc', ''),
(2, 45435526, 'antonio ', 'ramirez calderon', 313343525, 'antoniocal89@gmail.com', '', '9:00am- 2:00pm    -2:20pm-5:00pm', '', '6768899bnm', ''),
(29, 5435, 'carlos', 'roman LOPEZ', 31325278, 'carlos@gamil.com', 'CRA43_#7', '12PM -6PM', 'Trabajando', '123', 'FOTO.jpg'),
(33, 543637, 'carlos', 'roman LOPEZ', 31325278, 'carlos@gamil.com', 'CRA43_#7', '12PM -6PM', 'Trabajando', '123', 'FOTO.jpg'),
(61, 565363, 'carlos', 'roman LOPEZ', 31325278, 'carlos@gamil.com', 'CRA43_#7', '12PM -6PM', 'Trabajando', '123', 'FOTO.jpg'),
(68, 436563, 'luisa', 'gomez', 31516178, 'luisagomez@gmail.com', 'CRA43_#7', '12PM -6PM', 'Trabajando', '123', 'FOTO.jpg'),
(77, 5474648, 'antonio', 'alcaraz', 31325278, 'DA40@GAIL.COM', 'CRA43_#7', '12:00pm - 6:00pm', 'Trabajando', '123', 'FOTO.jpg'),
(79, 5446474, 'carmen', 'roman LOPEZ', 31325278, 'DA40@GAIL.COM', 'CRA43_#7', '12:00pm - 6:00pm', 'Trabajando', '123', 'FOTO.jpg'),
(97, 5373, 'luisa', 'gomez', 31516178, 'luisagomez@gmail.com', 'CRA43_#7', '12PM -6PM', 'Trabajando', '123', 'FOTO.jpg'),
(99, 5474674, 'antonio', 'alcaraz', 31325278, 'DA40@GAIL.COM', 'CRA43_#7', '12:00pm - 6:00pm', 'Trabajando', '123', 'FOTO.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`id`, `nombre`) VALUES
(1, '6°A'),
(2, '7°A'),
(3, '8°A'),
(4, '9°A'),
(5, '10°A'),
(6, '11°A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documento`
--

CREATE TABLE `documento` (
  `ID` int(11) NOT NULL,
  `cedula_ciudadania` int(11) NOT NULL,
  `tarjeta_identidad` int(11) NOT NULL,
  `permiso_temporal` int(11) NOT NULL,
  `registro_civil` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `ID` int(11) NOT NULL,
  `documento` varchar(30) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` int(11) NOT NULL,
  `correo` varchar(30) NOT NULL,
  `direccion` varchar(30) NOT NULL,
  `estrato` varchar(30) NOT NULL,
  `grado` varchar(25) NOT NULL,
  `matricula` varchar(25) NOT NULL,
  `registro` date NOT NULL,
  `acudiente` varchar(25) NOT NULL,
  `estado` varchar(25) NOT NULL,
  `poblacion` varchar(25) NOT NULL,
  `horario` varchar(25) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`ID`, `documento`, `nombre`, `apellidos`, `fecha_nacimiento`, `telefono`, `correo`, `direccion`, `estrato`, `grado`, `matricula`, `registro`, `acudiente`, `estado`, `poblacion`, `horario`, `contrasena`, `foto`) VALUES
(1, '4353636', 'Jose David', 'vasquez Alcaraz', '0000-00-00', 313344672, 'da4048345@gamil.com', 'CRA43_#7', '1', '11_01', '6151778888', '2025-06-08', 'Astrid liliana alcaraz pa', 'matriculado', 'desplazado', '12:00pm - 6:00pm', '123abc', '0'),
(18, '56447', 'JOSE', 'VASQUEZ', '2025-07-30', 2147483647, 'hol@gamil.com', 'CRA45', '3', '11', '64747', '2025-08-18', 'ASTRID', 'matriculado', 'desplazado', '12PM -6PM', '123', 'FOTO.jpg'),
(19, '546747', 'kevin', 'buritica', '2025-08-20', 2147483647, 'hol@gamil.com', 'cra23', '3', '10', '54674', '2025-08-19', 'antonio ', 'matriculado', 'mestizo', '12PM -6PM', '123', 'FOTO.jpg'),
(20, '546747', 'kevin', 'buritica', '2025-08-20', 2147483647, 'hol@gamil.com', 'cra23', '3', '10', '54674', '2025-08-19', 'antonio ', 'matriculado', 'desplazado', '12PM -6PM', '123', 'FOTO.jpg'),
(77, '54747', 'j', 'lopez caicedo', '2025-08-06', 43453536, 'JUAN@GMAIL.COM', 'CRA43_#7', '4', '8', '32425', '2025-08-07', 'carlos', 'matriculado', 'mestizo', '7pm-1pm', '123', 'FOTO.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `dia` enum('LUNES','MARTES','MIERCOLES','JUEVES','VIERNES') NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id`, `curso_id`, `dia`, `fecha`, `hora_inicio`, `hora_fin`, `descripcion`) VALUES
(1, 1, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(2, 2, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(3, 3, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(4, 4, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(5, 5, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(6, 6, 'LUNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(8, 1, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(9, 2, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(10, 3, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(11, 4, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(12, 5, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(13, 6, 'MARTES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(15, 1, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(16, 2, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(17, 3, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(18, 4, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(19, 5, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(20, 6, 'MIERCOLES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(22, 1, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(23, 2, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(24, 3, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(25, 4, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(26, 5, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(27, 6, 'JUEVES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(29, 1, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(30, 2, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(31, 3, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(32, 4, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(33, 5, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO'),
(34, 6, 'VIERNES', NULL, '14:45:00', '15:15:00', 'DESCANSO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `dia` enum('LUNES','MARTES','MIERCOLES','JUEVES','VIERNES') NOT NULL,
  `fecha` date DEFAULT NULL,
  `curso_id` int(11) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `materia_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `dia`, `fecha`, `curso_id`, `hora_inicio`, `hora_fin`, `materia_id`) VALUES
(1, 'LUNES', NULL, 1, '12:00:00', '12:55:00', 1),
(2, 'LUNES', NULL, 2, '12:00:00', '12:55:00', 2),
(3, 'LUNES', NULL, 3, '12:00:00', '12:55:00', 3),
(4, 'LUNES', NULL, 4, '12:00:00', '12:55:00', 4),
(5, 'LUNES', NULL, 5, '12:00:00', '12:55:00', 5),
(6, 'LUNES', NULL, 6, '12:00:00', '12:55:00', 8),
(7, 'LUNES', NULL, 1, '12:55:00', '13:50:00', 3),
(8, 'LUNES', NULL, 2, '12:55:00', '13:50:00', 1),
(9, 'LUNES', NULL, 3, '12:55:00', '13:50:00', 14),
(10, 'LUNES', NULL, 4, '12:55:00', '13:50:00', 2),
(11, 'LUNES', NULL, 5, '12:55:00', '13:50:00', 1),
(12, 'LUNES', NULL, 6, '12:55:00', '13:50:00', 13),
(13, 'LUNES', NULL, 1, '13:50:00', '14:45:00', 5),
(14, 'LUNES', NULL, 2, '13:50:00', '14:45:00', 12),
(15, 'LUNES', NULL, 3, '13:50:00', '14:45:00', 1),
(16, 'LUNES', NULL, 4, '13:50:00', '14:45:00', 11),
(17, 'LUNES', NULL, 5, '13:50:00', '14:45:00', 7),
(18, 'LUNES', NULL, 6, '13:50:00', '14:45:00', 9),
(19, 'LUNES', NULL, 1, '15:15:00', '16:10:00', 6),
(20, 'LUNES', NULL, 2, '15:15:00', '16:10:00', 9),
(21, 'LUNES', NULL, 3, '15:15:00', '16:10:00', 2),
(22, 'LUNES', NULL, 4, '15:15:00', '16:10:00', 3),
(23, 'LUNES', NULL, 5, '15:15:00', '16:10:00', 12),
(24, 'LUNES', NULL, 6, '15:15:00', '16:10:00', 10),
(25, 'LUNES', NULL, 1, '16:10:00', '17:05:00', 4),
(26, 'LUNES', NULL, 2, '16:10:00', '17:05:00', 14),
(27, 'LUNES', NULL, 3, '16:10:00', '17:05:00', 5),
(28, 'LUNES', NULL, 4, '16:10:00', '17:05:00', 6),
(29, 'LUNES', NULL, 5, '16:10:00', '17:05:00', 15),
(30, 'LUNES', NULL, 6, '16:10:00', '17:05:00', 1),
(31, 'LUNES', NULL, 1, '17:05:00', '18:00:00', 11),
(32, 'LUNES', NULL, 2, '17:05:00', '18:00:00', 7),
(33, 'LUNES', NULL, 3, '17:05:00', '18:00:00', 13),
(34, 'LUNES', NULL, 4, '17:05:00', '18:00:00', 9),
(35, 'LUNES', NULL, 5, '17:05:00', '18:00:00', 8),
(36, 'LUNES', NULL, 6, '17:05:00', '18:00:00', 2),
(38, 'MARTES', NULL, 2, '12:00:00', '12:55:00', 3),
(39, 'MARTES', NULL, 3, '12:00:00', '12:55:00', 1),
(40, 'MARTES', NULL, 4, '12:00:00', '12:55:00', 5),
(41, 'MARTES', NULL, 5, '12:00:00', '12:55:00', 4),
(42, 'MARTES', NULL, 6, '12:00:00', '12:55:00', 13),
(43, 'MARTES', NULL, 1, '12:55:00', '13:50:00', 14),
(44, 'MARTES', NULL, 2, '12:55:00', '13:50:00', 1),
(45, 'MARTES', NULL, 3, '12:55:00', '13:50:00', 2),
(46, 'MARTES', NULL, 4, '12:55:00', '13:50:00', 12),
(47, 'MARTES', NULL, 5, '12:55:00', '13:50:00', 3),
(48, 'MARTES', NULL, 6, '12:55:00', '13:50:00', 5),
(50, 'MARTES', NULL, 2, '13:50:00', '14:45:00', 9),
(51, 'MARTES', NULL, 3, '13:50:00', '14:45:00', 6),
(52, 'MARTES', NULL, 4, '13:50:00', '14:45:00', 1),
(53, 'MARTES', NULL, 5, '13:50:00', '14:45:00', 8),
(54, 'MARTES', NULL, 6, '13:50:00', '14:45:00', 15),
(56, 'MARTES', NULL, 2, '15:15:00', '16:10:00', 11),
(57, 'MARTES', NULL, 3, '15:15:00', '16:10:00', 4),
(58, 'MARTES', NULL, 4, '15:15:00', '16:10:00', 7),
(59, 'MARTES', NULL, 5, '15:15:00', '16:10:00', 2),
(60, 'MARTES', NULL, 6, '15:15:00', '16:10:00', 6),
(62, 'MARTES', NULL, 2, '16:10:00', '17:05:00', 13),
(63, 'MARTES', NULL, 3, '16:10:00', '17:05:00', 9),
(64, 'MARTES', NULL, 4, '16:10:00', '17:05:00', 14),
(65, 'MARTES', NULL, 5, '16:10:00', '17:05:00', 1),
(66, 'MARTES', NULL, 6, '16:10:00', '17:05:00', 12),
(68, 'MARTES', NULL, 2, '17:05:00', '18:00:00', 15),
(69, 'MARTES', NULL, 3, '17:05:00', '18:00:00', 8),
(70, 'MARTES', NULL, 4, '17:05:00', '18:00:00', 2),
(71, 'MARTES', NULL, 5, '17:05:00', '18:00:00', 11),
(72, 'MARTES', NULL, 6, '17:05:00', '18:00:00', 4),
(73, 'MIERCOLES', NULL, 1, '12:00:00', '12:55:00', 4),
(74, 'MIERCOLES', NULL, 2, '12:00:00', '12:55:00', 5),
(75, 'MIERCOLES', NULL, 3, '12:00:00', '12:55:00', 6),
(76, 'MIERCOLES', NULL, 4, '12:00:00', '12:55:00', 1),
(77, 'MIERCOLES', NULL, 5, '12:00:00', '12:55:00', 3),
(78, 'MIERCOLES', NULL, 6, '12:00:00', '12:55:00', 11),
(79, 'MIERCOLES', NULL, 1, '12:55:00', '13:50:00', 2),
(80, 'MIERCOLES', NULL, 2, '12:55:00', '13:50:00', 14),
(81, 'MIERCOLES', NULL, 3, '12:55:00', '13:50:00', 9),
(82, 'MIERCOLES', NULL, 4, '12:55:00', '13:50:00', 13),
(83, 'MIERCOLES', NULL, 5, '12:55:00', '13:50:00', 10),
(84, 'MIERCOLES', NULL, 6, '12:55:00', '13:50:00', 12),
(85, 'MIERCOLES', NULL, 1, '13:50:00', '14:45:00', 7),
(86, 'MIERCOLES', NULL, 2, '13:50:00', '14:45:00', 1),
(87, 'MIERCOLES', NULL, 3, '13:50:00', '14:45:00', 5),
(88, 'MIERCOLES', NULL, 4, '13:50:00', '14:45:00', 2),
(89, 'MIERCOLES', NULL, 5, '13:50:00', '14:45:00', 4),
(90, 'MIERCOLES', NULL, 6, '13:50:00', '14:45:00', 8),
(91, 'MIERCOLES', NULL, 1, '15:15:00', '16:10:00', 11),
(92, 'MIERCOLES', NULL, 2, '15:15:00', '16:10:00', 3),
(93, 'MIERCOLES', NULL, 3, '15:15:00', '16:10:00', 14),
(94, 'MIERCOLES', NULL, 4, '15:15:00', '16:10:00', 6),
(95, 'MIERCOLES', NULL, 5, '15:15:00', '16:10:00', 9),
(96, 'MIERCOLES', NULL, 6, '15:15:00', '16:10:00', 15),
(97, 'MIERCOLES', NULL, 1, '16:10:00', '17:05:00', 10),
(98, 'MIERCOLES', NULL, 2, '16:10:00', '17:05:00', 13),
(99, 'MIERCOLES', NULL, 3, '16:10:00', '17:05:00', 1),
(100, 'MIERCOLES', NULL, 4, '16:10:00', '17:05:00', 5),
(101, 'MIERCOLES', NULL, 5, '16:10:00', '17:05:00', 2),
(102, 'MIERCOLES', NULL, 6, '16:10:00', '17:05:00', 4),
(103, 'MIERCOLES', NULL, 1, '17:05:00', '18:00:00', 12),
(104, 'MIERCOLES', NULL, 2, '17:05:00', '18:00:00', 6),
(105, 'MIERCOLES', NULL, 3, '17:05:00', '18:00:00', 8),
(106, 'MIERCOLES', NULL, 4, '17:05:00', '18:00:00', 14),
(107, 'MIERCOLES', NULL, 5, '17:05:00', '18:00:00', 11),
(108, 'MIERCOLES', NULL, 6, '17:05:00', '18:00:00', 3),
(109, 'JUEVES', NULL, 1, '12:00:00', '12:55:00', 3),
(110, 'JUEVES', NULL, 2, '12:00:00', '12:55:00', 1),
(111, 'JUEVES', NULL, 3, '12:00:00', '12:55:00', 2),
(112, 'JUEVES', NULL, 4, '12:00:00', '12:55:00', 5),
(113, 'JUEVES', NULL, 5, '12:00:00', '12:55:00', 6),
(114, 'JUEVES', NULL, 6, '12:00:00', '12:55:00', 14),
(115, 'JUEVES', NULL, 1, '12:55:00', '13:50:00', 9),
(116, 'JUEVES', NULL, 2, '12:55:00', '13:50:00', 10),
(117, 'JUEVES', NULL, 3, '12:55:00', '13:50:00', 11),
(118, 'JUEVES', NULL, 4, '12:55:00', '13:50:00', 12),
(119, 'JUEVES', NULL, 5, '12:55:00', '13:50:00', 13),
(120, 'JUEVES', NULL, 6, '12:55:00', '13:50:00', 7),
(121, 'JUEVES', NULL, 1, '13:50:00', '14:45:00', 1),
(122, 'JUEVES', NULL, 2, '13:50:00', '14:45:00', 4),
(123, 'JUEVES', NULL, 3, '13:50:00', '14:45:00', 8),
(124, 'JUEVES', NULL, 4, '13:50:00', '14:45:00', 3),
(125, 'JUEVES', NULL, 5, '13:50:00', '14:45:00', 2),
(126, 'JUEVES', NULL, 6, '13:50:00', '14:45:00', 5),
(127, 'JUEVES', NULL, 1, '15:15:00', '16:10:00', 6),
(128, 'JUEVES', NULL, 2, '15:15:00', '16:10:00', 14),
(129, 'JUEVES', NULL, 3, '15:15:00', '16:10:00', 9),
(130, 'JUEVES', NULL, 4, '15:15:00', '16:10:00', 10),
(131, 'JUEVES', NULL, 5, '15:15:00', '16:10:00', 15),
(132, 'JUEVES', NULL, 6, '15:15:00', '16:10:00', 11),
(133, 'JUEVES', NULL, 1, '16:10:00', '17:05:00', 13),
(134, 'JUEVES', NULL, 2, '16:10:00', '17:05:00', 3),
(135, 'JUEVES', NULL, 3, '16:10:00', '17:05:00', 1),
(136, 'JUEVES', NULL, 4, '16:10:00', '17:05:00', 2),
(137, 'JUEVES', NULL, 5, '16:10:00', '17:05:00', 4),
(138, 'JUEVES', NULL, 6, '16:10:00', '17:05:00', 8),
(139, 'JUEVES', NULL, 1, '17:05:00', '18:00:00', 11),
(140, 'JUEVES', NULL, 2, '17:05:00', '18:00:00', 5),
(141, 'JUEVES', NULL, 3, '17:05:00', '18:00:00', 14),
(142, 'JUEVES', NULL, 4, '17:05:00', '18:00:00', 6),
(143, 'JUEVES', NULL, 5, '17:05:00', '18:00:00', 12),
(144, 'JUEVES', NULL, 6, '17:05:00', '18:00:00', 1),
(145, 'VIERNES', NULL, 1, '12:00:00', '12:55:00', 2),
(146, 'VIERNES', NULL, 2, '12:00:00', '12:55:00', 3),
(147, 'VIERNES', NULL, 3, '12:00:00', '12:55:00', 4),
(148, 'VIERNES', NULL, 4, '12:00:00', '12:55:00', 6),
(149, 'VIERNES', NULL, 5, '12:00:00', '12:55:00', 7),
(150, 'VIERNES', NULL, 6, '12:00:00', '12:55:00', 8),
(151, 'VIERNES', NULL, 1, '12:55:00', '13:50:00', 1),
(152, 'VIERNES', NULL, 2, '12:55:00', '13:50:00', 5),
(153, 'VIERNES', NULL, 3, '12:55:00', '13:50:00', 9),
(154, 'VIERNES', NULL, 4, '12:55:00', '13:50:00', 10),
(155, 'VIERNES', NULL, 5, '12:55:00', '13:50:00', 11),
(156, 'VIERNES', NULL, 6, '12:55:00', '13:50:00', 12),
(157, 'VIERNES', NULL, 1, '13:50:00', '14:45:00', 14),
(158, 'VIERNES', NULL, 2, '13:50:00', '14:45:00', 15),
(159, 'VIERNES', NULL, 3, '13:50:00', '14:45:00', 13),
(160, 'VIERNES', NULL, 4, '13:50:00', '14:45:00', 3),
(161, 'VIERNES', NULL, 5, '13:50:00', '14:45:00', 2),
(162, 'VIERNES', NULL, 6, '13:50:00', '14:45:00', 1),
(163, 'VIERNES', NULL, 1, '15:15:00', '16:10:00', 8),
(164, 'VIERNES', NULL, 2, '15:15:00', '16:10:00', 4),
(165, 'VIERNES', NULL, 3, '15:15:00', '16:10:00', 5),
(166, 'VIERNES', NULL, 4, '15:15:00', '16:10:00', 14),
(167, 'VIERNES', NULL, 5, '15:15:00', '16:10:00', 9),
(168, 'VIERNES', NULL, 6, '15:15:00', '16:10:00', 10),
(169, 'VIERNES', NULL, 1, '16:10:00', '17:05:00', 3),
(170, 'VIERNES', NULL, 2, '16:10:00', '17:05:00', 11),
(171, 'VIERNES', NULL, 3, '16:10:00', '17:05:00', 1),
(172, 'VIERNES', NULL, 4, '16:10:00', '17:05:00', 2),
(173, 'VIERNES', NULL, 5, '16:10:00', '17:05:00', 6),
(174, 'VIERNES', NULL, 6, '16:10:00', '17:05:00', 13),
(175, 'VIERNES', NULL, 1, '17:05:00', '18:00:00', 12),
(176, 'VIERNES', NULL, 2, '17:05:00', '18:00:00', 6),
(177, 'VIERNES', NULL, 3, '17:05:00', '18:00:00', 8),
(178, 'VIERNES', NULL, 4, '17:05:00', '18:00:00', 5),
(179, 'VIERNES', NULL, 5, '17:05:00', '18:00:00', 15),
(180, 'VIERNES', NULL, 6, '17:05:00', '18:00:00', 4),
(189, 'MARTES', '2025-09-30', 1, '13:50:00', '14:45:00', 7),
(192, 'MARTES', '2025-09-30', 1, '12:00:00', '12:55:00', 2),
(197, 'MARTES', NULL, 1, '14:45:00', '16:01:00', 2),
(198, 'JUEVES', '2025-09-11', 1, '12:00:00', '12:55:00', 4),
(199, 'JUEVES', '2025-09-11', 1, '12:55:00', '13:50:00', 9),
(200, 'JUEVES', '2025-09-11', 1, '13:50:00', '14:45:00', 1),
(201, 'JUEVES', '2025-09-11', 1, '15:15:00', '16:10:00', 6),
(202, 'JUEVES', '2025-09-11', 1, '16:10:00', '17:05:00', 13),
(203, 'JUEVES', '2025-09-11', 1, '17:05:00', '18:00:00', 11),
(204, 'LUNES', '2025-09-08', 1, '12:00:00', '12:55:00', 15),
(205, 'LUNES', '2025-09-08', 1, '12:55:00', '13:50:00', 3),
(206, 'LUNES', '2025-09-08', 1, '13:50:00', '14:45:00', 5),
(207, 'LUNES', '2025-09-08', 1, '15:15:00', '16:10:00', 6),
(208, 'LUNES', '2025-09-08', 1, '16:10:00', '17:05:00', 4),
(209, 'LUNES', '2025-09-08', 1, '17:05:00', '18:00:00', 11),
(210, 'MIERCOLES', '2025-09-17', 1, '12:00:00', '12:55:00', 6),
(211, 'MIERCOLES', '2025-09-17', 1, '12:55:00', '13:50:00', 2),
(212, 'MIERCOLES', '2025-09-17', 1, '13:50:00', '14:45:00', 7),
(213, 'MIERCOLES', '2025-09-17', 1, '15:15:00', '16:10:00', 11),
(214, 'MIERCOLES', '2025-09-17', 1, '16:10:00', '17:05:00', 10),
(215, 'MIERCOLES', '2025-09-17', 1, '17:05:00', '18:00:00', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--

CREATE TABLE `maestros` (
  `ID` int(11) NOT NULL,
  `cedula` int(11) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` int(11) NOT NULL,
  `correo` varchar(30) NOT NULL,
  `direccion` varchar(30) NOT NULL,
  `registro` date NOT NULL,
  `titulo` varchar(25) NOT NULL,
  `jurisdicciones` varchar(40) NOT NULL,
  `materias` varchar(50) NOT NULL,
  `horario` varchar(25) NOT NULL,
  `estado` varchar(25) NOT NULL,
  `contrasena` varchar(30) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestros`
--

INSERT INTO `maestros` (`ID`, `cedula`, `nombre`, `apellidos`, `telefono`, `correo`, `direccion`, `registro`, `titulo`, `jurisdicciones`, `materias`, `horario`, `estado`, `contrasena`, `foto`) VALUES
(1, 4343635, 'jose alfonso', 'Elejalde Arango', 341455267, 'josealfon87@gmail.com', '', '2025-06-03', 'licenciatura filosofia', '10-01, 10-02, 11-01', 'filosofia', '12:00pm - 6:00pm', 'perteneciente planta', '123abc', ''),
(2, 43543635, 'margarita', 'lopez caicedo', 314152566, 'margara56@gamil.com', '', '2025-06-12', 'ingeniera en ciencias exa', '', 'matematicas, geometria, estadistica', '12:00pm- 6:00pm', 'perteneciente planta', '354336jk', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `horas_semana` int(11) DEFAULT 0,
  `profesor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id`, `nombre`, `horas_semana`, `profesor_id`) VALUES
(1, 'Matemáticas', 4, 1),
(2, 'Español', 4, 2),
(3, 'Inglés', 4, 3),
(4, 'Ciencias', 3, 4),
(5, 'Sociales', 3, 5),
(6, 'Arte', 2, 6),
(7, 'Música', 2, 7),
(8, 'Filosofía', 2, 8),
(9, 'Educación Física', 2, 9),
(10, 'Tecnología', 3, 10),
(11, 'Informática', 3, 11),
(12, 'Química', 3, 12),
(13, 'Física', 3, 13),
(14, 'Biología', 3, 14),
(15, 'Ética', 2, 15);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal`
--

CREATE TABLE `personal` (
  `ID` int(11) NOT NULL,
  `cedula` int(11) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `correo` varchar(30) NOT NULL,
  `direccion` varchar(30) NOT NULL,
  `ocupacion` varchar(25) NOT NULL,
  `horario` varchar(25) NOT NULL,
  `estado` varchar(30) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personal`
--

INSERT INTO `personal` (`ID`, `cedula`, `nombre`, `apellidos`, `telefono`, `correo`, `direccion`, `ocupacion`, `horario`, `estado`, `contrasena`, `foto`) VALUES
(1, 3543388, 'rosmina', 'franco buritica', '3122422627', 'rosmin789@gmail.com', 'cra 78#21-30 barrio aldea', 'auxiliar administrativa', '8:00am- 1:30pm    -2:20pm', '', '4353377', ''),
(2, 3536377, 'flor  socorro', 'aristizabal gomez', '3224274648', 'florsocorro@gmail.com', 'calle 24 #67-40', 'servicios generales', '12:00pm- 6:00pm', '', '567789nm', ''),
(38, 6454674, 'luz maria', 'TORRES LOPEZ', '31325278', 'DA40@GAIL.COM', 'CRA43_#7', 'aseadora', '12:00pm - 6:00pm', 'Trabajando', '123', 'FOTO.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `poblacion`
--

CREATE TABLE `poblacion` (
  `zambo` int(11) NOT NULL,
  `desplazado` varchar(30) NOT NULL,
  `afrodescendente` varchar(30) NOT NULL,
  `mulato` varchar(30) NOT NULL,
  `indigena` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `disponibilidad` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `nombre`, `disponibilidad`) VALUES
(1, 'Rubén', NULL),
(2, 'David', NULL),
(3, 'Sandra', NULL),
(4, 'Carlos', NULL),
(5, 'Ana', NULL),
(6, 'Pedro', NULL),
(7, 'Laura', NULL),
(8, 'Jorge', NULL),
(9, 'Marta', NULL),
(10, 'Andrés', NULL),
(11, 'Lucía', NULL),
(12, 'Sofía', NULL),
(13, 'Miguel', NULL),
(14, 'Camila', NULL),
(15, 'Felipe', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `psicologo`
--

CREATE TABLE `psicologo` (
  `ID` int(11) NOT NULL,
  `cedula` int(15) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `correo` varchar(25) NOT NULL,
  `direccion` varchar(25) NOT NULL,
  `horario` varchar(25) NOT NULL,
  `estado` varchar(25) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rector`
--

CREATE TABLE `rector` (
  `ID` int(11) NOT NULL,
  `cedula` int(15) NOT NULL,
  `nombre` varchar(25) NOT NULL,
  `apellidos` varchar(25) NOT NULL,
  `telefono` int(25) NOT NULL,
  `correo` varchar(25) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `horario` varchar(50) NOT NULL,
  `estado` varchar(25) NOT NULL,
  `contrasena` varchar(25) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acudientes`
--
ALTER TABLE `acudientes`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `coordinadora`
--
ALTER TABLE `coordinadora`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `documento`
--
ALTER TABLE `documento`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_id` (`curso_id`),
  ADD KEY `materia_id` (`materia_id`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_id` (`profesor_id`);

--
-- Indices de la tabla `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `poblacion`
--
ALTER TABLE `poblacion`
  ADD PRIMARY KEY (`zambo`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `psicologo`
--
ALTER TABLE `psicologo`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `rector`
--
ALTER TABLE `rector`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `coordinadora`
--
ALTER TABLE `coordinadora`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `documento`
--
ALTER TABLE `documento`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6668;

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=216;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `personal`
--
ALTER TABLE `personal`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `psicologo`
--
ALTER TABLE `psicologo`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `rector`
--
ALTER TABLE `rector`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD CONSTRAINT `eventos_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `horarios_ibfk_2` FOREIGN KEY (`materia_id`) REFERENCES `materias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `materias`
--
ALTER TABLE `materias`
  ADD CONSTRAINT `materias_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
