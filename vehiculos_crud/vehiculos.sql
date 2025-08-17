-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-08-2025 a las 00:58:14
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
-- Base de datos: `ecotec`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `color` varchar(30) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id`, `marca`, `modelo`, `color`, `precio`, `imagen`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'Toyota', 'Corolla', 'Blanco', 25000.00, 'corolla.jpg', '2025-08-16 19:06:33', '2025-08-16 19:06:33'),
(2, 'Honda', 'Civic', 'Negro', 28000.00, 'civic.jpg', '2025-08-16 19:06:33', '2025-08-16 19:06:33'),
(3, 'Ford', 'Focus', 'Azul', 22000.00, 'focus.jpg', '2025-08-16 19:06:33', '2025-08-16 19:06:33'),
(4, 'Chevrolet', 'Cruze', 'Rojo', 26500.00, 'cruze.jpg', '2025-08-16 19:06:33', '2025-08-16 19:06:33'),
(5, 'Nissan', 'Sentra', 'Gris', 24000.00, 'sentra.jpg', '2025-08-16 19:06:33', '2025-08-16 19:06:33'),
(6, 'Toyota', 'Corolla', 'Blanco', 25000.00, 'corolla.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(7, 'Honda', 'Civic', 'Negro', 28000.00, 'civic.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(8, 'Ford', 'Focus', 'Azul', 22000.00, 'focus.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(9, 'Chevrolet', 'Cruze', 'Rojo', 26500.00, 'cruze.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(10, 'Nissan', 'Sentra', 'Gris', 24000.00, 'sentra.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(11, 'Mazda', 'Mazda3', 'Blanco', 23500.00, 'mazda3.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(12, 'Hyundai', 'Elantra', 'Plata', 22800.00, 'elantra.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29'),
(13, 'Volkswagen', 'Jetta', 'Negro', 27500.00, 'jetta.jpg', '2025-08-16 19:51:29', '2025-08-16 19:51:29');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
