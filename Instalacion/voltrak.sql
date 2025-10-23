-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-11-2021 a las 18:51:30
-- Versión del servidor: 10.4.14-MariaDB
-- Versión de PHP: 7.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `voltrak`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `orden_compra` int(11) NOT NULL,
  `orden_compra_proveedor` int(11) NOT NULL,
  `descripcion_compra` varchar(252) NOT NULL,
  `unidades` int(11) NOT NULL,
  `fecha_compra` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`orden_compra`, `orden_compra_proveedor`, `descripcion_compra`, `unidades`, `fecha_compra`) VALUES
(2, 1, 'Libros', 10, '2021-11-20 03:25:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gerente`
--

CREATE TABLE `gerente` (
  `id_gerente` int(11) NOT NULL,
  `Nombre` varchar(252) NOT NULL,
  `Cargo` varchar(100) NOT NULL,
  `correo` varchar(252) NOT NULL,
  `password` varchar(252) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `gerente`
--

INSERT INTO `gerente` (`id_gerente`, `Nombre`, `Cargo`, `correo`, `password`) VALUES
(2, 'daniel david santos', 'Gerente', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Direccion` varchar(100) NOT NULL,
  `Pais` varchar(20) NOT NULL,
  `Telefono` int(20) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `RFC` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `Nombre`, `Direccion`, `Pais`, `Telefono`, `correo`, `password`, `RFC`) VALUES
(1, 'Stan Lee ', '	  Los Angeles California', 'USA', 2147483647, 'marvel@gmail.com', 'marvel', 'AAAA8106083G0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_factura`
--

CREATE TABLE `reporte_factura` (
  `id_reporte` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `formaDePago` varchar(252) CHARACTER SET utf8 COLLATE utf8_spanish_ci NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `metodoDePago` varchar(252) NOT NULL,
  `rfc_emisor` varchar(252) NOT NULL,
  `rfc_receptor` varchar(252) NOT NULL,
  `uuid` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `reporte_factura`
--

INSERT INTO `reporte_factura` (`id_reporte`, `fecha`, `formaDePago`, `subtotal`, `total`, `metodoDePago`, `rfc_emisor`, `rfc_receptor`, `uuid`) VALUES
(5, '2016-08-24 20:18:08', '	  	  Pago en una sola exhibicion', '184.00', '213.44', 'Efectivo', 'AAAA8106083G0', 'SCC090227BN5', 'AAA1025A-71A1-4B2A-B6C2-EF0275145AD6'),
(6, '2016-08-24 20:18:08', '	  Pago en una sola exhibiciÃ³n', '184.00', '213.44', 'Efectivo', 'AAAA8106083G0', 'SCC090227BN5', 'AAA1025A-71A1-4B2A-B6C2-EF0275145AD6'),
(16, '2016-08-24 20:18:08', 'Pago en una sola exhibiciÃ³n', '184.00', '213.44', 'Efectivo', 'AAAA8106083G0', 'SCC090227BN5', 'AAA1025A-71A1-4B2A-B6C2-EF0275145AD6');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`orden_compra`),
  ADD KEY `cod_compra_proveedor` (`orden_compra_proveedor`);

--
-- Indices de la tabla `gerente`
--
ALTER TABLE `gerente`
  ADD PRIMARY KEY (`id_gerente`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `reporte_factura`
--
ALTER TABLE `reporte_factura`
  ADD PRIMARY KEY (`id_reporte`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `orden_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `gerente`
--
ALTER TABLE `gerente`
  MODIFY `id_gerente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `reporte_factura`
--
ALTER TABLE `reporte_factura`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`orden_compra_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
