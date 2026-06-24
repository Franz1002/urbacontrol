-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-06-2026 a las 15:53:29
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
-- Base de datos: `urbacontrol`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos_pie`
--

CREATE TABLE `ingresos_pie` (
  `id` int(11) NOT NULL,
  `numero_casa` varchar(20) NOT NULL,
  `nombre_visitante` varchar(100) NOT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `motivo_visita` varchar(100) DEFAULT NULL,
  `autorizado_por` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `hora_ingreso` datetime DEFAULT current_timestamp(),
  `hora_salida` datetime DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `registrado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos_taxi`
--

CREATE TABLE `ingresos_taxi` (
  `id` int(11) NOT NULL,
  `numero_casa` varchar(20) NOT NULL,
  `placa` varchar(20) NOT NULL,
  `color` varchar(40) NOT NULL,
  `nombre_conductor` varchar(100) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `motivo` enum('dejar_pasajero','recoger_pasajero') NOT NULL,
  `observaciones` text DEFAULT NULL,
  `hora_ingreso` datetime DEFAULT current_timestamp(),
  `hora_salida` datetime DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `registrado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ingresos_taxi`
--

INSERT INTO `ingresos_taxi` (`id`, `numero_casa`, `placa`, `color`, `nombre_conductor`, `cedula`, `motivo`, `observaciones`, `hora_ingreso`, `hora_salida`, `activo`, `registrado_por`) VALUES
(1, '1', '6578ABC', 'Blanco', 'Jorge Chambi', '323232', 'dejar_pasajero', '', '2026-06-21 23:12:54', '2026-06-21 23:13:14', 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','guardia') DEFAULT 'guardia',
  `activo` tinyint(1) DEFAULT 1,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `password`, `rol`, `activo`, `creado_en`) VALUES
(1, 'Administrador', 'admin', '$2y$10$ktTMqKwqU0vFoPcJalzT1e0UFIdg.QV66qggukniT1Al1R5tpKAEe', 'admin', 1, '2026-06-19 19:38:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viviendas`
--

CREATE TABLE `viviendas` (
  `id` int(11) NOT NULL,
  `numero` varchar(20) NOT NULL,
  `propietario` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viviendas`
--

INSERT INTO `viviendas` (`id`, `numero`, `propietario`, `telefono`, `creado_en`) VALUES
(1, '1', 'Gemio', '32323232', '2026-06-21 23:12:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `_cfg_sys`
--

CREATE TABLE `_cfg_sys` (
  `id` int(1) NOT NULL DEFAULT 1,
  `fecha_expiracion` date NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `_cfg_sys`
--

INSERT INTO `_cfg_sys` (`id`, `fecha_expiracion`, `activo`) VALUES
(1, '2027-06-24', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ingresos_pie`
--
ALTER TABLE `ingresos_pie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registrado_por` (`registrado_por`),
  ADD KEY `idx_casa` (`numero_casa`),
  ADD KEY `idx_nombre` (`nombre_visitante`),
  ADD KEY `idx_fecha` (`hora_ingreso`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `ingresos_taxi`
--
ALTER TABLE `ingresos_taxi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registrado_por` (`registrado_por`),
  ADD KEY `idx_casa` (`numero_casa`),
  ADD KEY `idx_placa` (`placa`),
  ADD KEY `idx_fecha` (`hora_ingreso`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`);

--
-- Indices de la tabla `_cfg_sys`
--
ALTER TABLE `_cfg_sys`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ingresos_pie`
--
ALTER TABLE `ingresos_pie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ingresos_taxi`
--
ALTER TABLE `ingresos_taxi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ingresos_pie`
--
ALTER TABLE `ingresos_pie`
  ADD CONSTRAINT `ingresos_pie_ibfk_1` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `ingresos_taxi`
--
ALTER TABLE `ingresos_taxi`
  ADD CONSTRAINT `ingresos_taxi_ibfk_1` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
