-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 07-07-2026 a las 03:34:03
-- Versión del servidor: 12.2.2-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `chomi`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libreta`
--

CREATE TABLE `libreta` (
  `nombre` varchar(20) DEFAULT NULL,
  `direccion` varchar(30) DEFAULT NULL,
  `telefono` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `libreta`
--

INSERT INTO `libreta` (`nombre`, `direccion`, `telefono`) VALUES
('Juan Valdez', 'Bolivar 325', '1234567'),
('Juan Torres', 'Avellaneda 135', '4458787'),
('Pedro Páramo', 'Wallstreet 215', '3267894'),
('Carlos Valderrama', 'Pescaito 322', '9876541'),
('Benito Juarez', 'Miraflores 45', '0000215'),
('Camilo Cifuentes', 'Manzanares 987', '4569872'),
('Luis Díaz', 'Asunción 328', '1112223');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
