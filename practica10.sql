-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 21-12-2026 a las 12:35:17
-- Versión del servidor: 26.10.0
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `practica10`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acl_roles`
--

CREATE TABLE `acl_roles` (
  `cod_acl_role` int NOT NULL,
  `nombre` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `perm8` tinyint(1) NOT NULL DEFAULT '0',
  `perm9` tinyint(1) NOT NULL DEFAULT '0',
  `perm10` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_roles`
--

INSERT INTO `acl_roles` (`cod_acl_role`, `nombre`, `perm8`, `perm9`, `perm10`) VALUES
(1, 'comprador', 1, 0, 0),
(2, 'administrativo', 1, 1, 0),
(3, 'administrador', 0, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acl_usuarios`
--

CREATE TABLE `acl_usuarios` (
  `cod_acl_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL DEFAULT '',
  `contrasenia` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `cod_acl_role` int NOT NULL,
  `borrado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_usuarios`
--

INSERT INTO `acl_usuarios` (`cod_acl_usuario`, `nick`, `nombre`, `contrasenia`, `cod_acl_role`, `borrado`) VALUES
(1, 'pedro', 'pedro', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', 1, 0),
(2, 'paco', 'pedro', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', 2, 0),
(3, 'mari', 'María', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', 3, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `cod_categoria` int NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `descripcion` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `cod_compra` int NOT NULL,
  `cod_usuario` int NOT NULL,
  `fecha` date NOT NULL,
  `importe_base` float NOT NULL,
  `importe_iva` float NOT NULL,
  `importe_total` float NOT NULL,
  `modo_pago` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_lineas`
--

CREATE TABLE `compra_lineas` (
  `cod_compra_linea` int NOT NULL,
  `cod_compra` int NOT NULL,
  `cod_producto` int NOT NULL,
  `orden` varchar(30) NOT NULL,
  `unidades` int NOT NULL,
  `precio_unidad` float NOT NULL,
  `iva` float NOT NULL,
  `importe_base` float NOT NULL,
  `importe_iva` float NOT NULL,
  `importe_total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `cons_compras`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `cons_compras` (
`cod_compra` int
,`cod_usuario` int
,`fecha` date
,`importe_base` float
,`importe_iva` float
,`importe_total` float
,`modo_pago` varchar(20)
,`nick` varchar(50)
,`nombre` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `cons_compra_lineas`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `cons_compra_lineas` (
`cod_compra_linea` int
,`cod_compra` int
,`cod_producto` int
,`orden` varchar(30)
,`unidades` int
,`precio_unidad` float
,`iva` float
,`importe_base` float
,`importe_iva` float
,`importe_total` float
,`nombre` varchar(40)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `cons_productos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `cons_productos` (
`cod_producto` int
,`cod_categoria` int
,`nombre` varchar(40)
,`fabricante` varchar(30)
,`fecha_alta` date
,`unidades` int
,`precio_base` float
,`iva` float
,`precio_iva` float
,`precio_venta` float
,`foto` varchar(20)
,`borrado` tinyint(1)
,`nombre_categoria` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `cod_producto` int NOT NULL,
  `cod_categoria` int NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `fabricante` varchar(30) NOT NULL,
  `fecha_alta` date NOT NULL,
  `unidades` int NOT NULL,
  `precio_base` float NOT NULL,
  `iva` float NOT NULL,
  `precio_iva` float NOT NULL,
  `precio_venta` float NOT NULL,
  `foto` varchar(20) NOT NULL,
  `borrado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `cod_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nif` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `direccion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `poblacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nick`, `nombre`, `nif`, `direccion`, `poblacion`) VALUES
(1, 'pedro', 'pedro', '12345678A', 'C/Cantareros,', 'Antequera'),
(20, 'paco', 'pedro', '12345678A', 'C/Cantareros,', 'Antequera');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  ADD PRIMARY KEY (`cod_acl_role`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD PRIMARY KEY (`cod_acl_usuario`),
  ADD UNIQUE KEY `uq_acl_roles_1` (`nick`),
  ADD KEY `cod_acl_role` (`cod_acl_role`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`cod_categoria`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`cod_compra`),
  ADD KEY `fk_cod_usuario` (`cod_usuario`);

--
-- Indices de la tabla `compra_lineas`
--
ALTER TABLE `compra_lineas`
  ADD PRIMARY KEY (`cod_compra_linea`),
  ADD KEY `fk_cod_compra` (`cod_compra`),
  ADD KEY `fk_cod_producto` (`cod_producto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`cod_producto`),
  ADD KEY `fk_cod_categoria` (`cod_categoria`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`cod_usuario`),
  ADD UNIQUE KEY `nick` (`nick`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  MODIFY `cod_acl_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  MODIFY `cod_acl_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `cod_categoria` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `cod_compra` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compra_lineas`
--
ALTER TABLE `compra_lineas`
  MODIFY `cod_compra_linea` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `cod_producto` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

-- --------------------------------------------------------

--
-- Estructura para la vista `cons_compras`
--
DROP TABLE IF EXISTS `cons_compras`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `cons_compras`  AS SELECT `c`.`cod_compra` AS `cod_compra`, `c`.`cod_usuario` AS `cod_usuario`, `c`.`fecha` AS `fecha`, `c`.`importe_base` AS `importe_base`, `c`.`importe_iva` AS `importe_iva`, `c`.`importe_total` AS `importe_total`, `c`.`modo_pago` AS `modo_pago`, `u`.`nick` AS `nick`, `u`.`nombre` AS `nombre` FROM (`compras` `c` join `usuarios` `u` on((`c`.`cod_usuario` = `u`.`cod_usuario`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `cons_compra_lineas`
--
DROP TABLE IF EXISTS `cons_compra_lineas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `cons_compra_lineas`  AS SELECT `c`.`cod_compra_linea` AS `cod_compra_linea`, `c`.`cod_compra` AS `cod_compra`, `c`.`cod_producto` AS `cod_producto`, `c`.`orden` AS `orden`, `c`.`unidades` AS `unidades`, `c`.`precio_unidad` AS `precio_unidad`, `c`.`iva` AS `iva`, `c`.`importe_base` AS `importe_base`, `c`.`importe_iva` AS `importe_iva`, `c`.`importe_total` AS `importe_total`, `p`.`nombre` AS `nombre` FROM (`compra_lineas` `c` join `productos` `p` on((`c`.`cod_producto` = `p`.`cod_producto`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `cons_productos`
--
DROP TABLE IF EXISTS `cons_productos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `cons_productos`  AS SELECT `p`.`cod_producto` AS `cod_producto`, `p`.`cod_categoria` AS `cod_categoria`, `p`.`nombre` AS `nombre`, `p`.`fabricante` AS `fabricante`, `p`.`fecha_alta` AS `fecha_alta`, `p`.`unidades` AS `unidades`, `p`.`precio_base` AS `precio_base`, `p`.`iva` AS `iva`, `p`.`precio_iva` AS `precio_iva`, `p`.`precio_venta` AS `precio_venta`, `p`.`foto` AS `foto`, `p`.`borrado` AS `borrado`, `c`.`nombre` AS `nombre_categoria` FROM (`productos` `p` join `categorias` `c` on((`p`.`cod_categoria` = `c`.`cod_categoria`))) ;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD CONSTRAINT `fk_acl_roles_1` FOREIGN KEY (`cod_acl_role`) REFERENCES `acl_roles` (`cod_acl_role`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_cod_usuario` FOREIGN KEY (`cod_usuario`) REFERENCES `usuarios` (`cod_usuario`);

--
-- Filtros para la tabla `compra_lineas`
--
ALTER TABLE `compra_lineas`
  ADD CONSTRAINT `fk_cod_compra` FOREIGN KEY (`cod_compra`) REFERENCES `compras` (`cod_compra`),
  ADD CONSTRAINT `fk_cod_producto` FOREIGN KEY (`cod_producto`) REFERENCES `productos` (`cod_producto`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_cod_categoria` FOREIGN KEY (`cod_categoria`) REFERENCES `categorias` (`cod_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
