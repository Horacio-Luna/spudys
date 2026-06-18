-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-06-2026 a las 03:53:34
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
-- Base de datos: `spudys_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `ID_administrador` int(11) NOT NULL,
  `ID_cargo` int(11) DEFAULT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Apellido` varchar(100) DEFAULT NULL,
  `Correo` varchar(150) DEFAULT NULL,
  `Telefono` varchar(8) DEFAULT NULL,
  `Contrasenia` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`ID_administrador`, `ID_cargo`, `Nombre`, `Apellido`, `Correo`, `Telefono`, `Contrasenia`) VALUES
(1, 1, 'Admin', 'Sistema', 'admin@restaurant.com', '70000000', 'admin123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajeros`
--

CREATE TABLE `cajeros` (
  `ID_cajero` int(11) NOT NULL,
  `ID_cargo` int(11) DEFAULT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Apellido` varchar(100) DEFAULT NULL,
  `Correo` varchar(150) DEFAULT NULL,
  `Telefono` varchar(8) DEFAULT NULL,
  `Contrasenia` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cajeros`
--

INSERT INTO `cajeros` (`ID_cajero`, `ID_cargo`, `Nombre`, `Apellido`, `Correo`, `Telefono`, `Contrasenia`) VALUES
(1, 2, 'Cajero', 'Demo', 'cajero@restaurant.com', '70000001', 'cajero123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

CREATE TABLE `cargos` (
  `ID_cargo` int(11) NOT NULL,
  `Nombre_cargo` varchar(100) NOT NULL,
  `Descripcion` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargos`
--

INSERT INTO `cargos` (`ID_cargo`, `Nombre_cargo`, `Descripcion`) VALUES
(1, 'Manager', 'Supervisión general'),
(2, 'Cajero', 'Atención al cliente'),
(3, 'Cocina Rápida', 'Preparación de alimentos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cierres_caja`
--

CREATE TABLE `cierres_caja` (
  `ID_cierre` int(11) NOT NULL,
  `ID_cajero` int(11) NOT NULL,
  `Fecha` date NOT NULL,
  `Hora_cierre` datetime NOT NULL,
  `Total_ventas` decimal(10,2) NOT NULL,
  `Efectivo` decimal(10,2) NOT NULL,
  `Tarjeta` decimal(10,2) NOT NULL,
  `QR` decimal(10,2) NOT NULL,
  `Cantidad_pedidos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cierres_caja`
--

INSERT INTO `cierres_caja` (`ID_cierre`, `ID_cajero`, `Fecha`, `Hora_cierre`, `Total_ventas`, `Efectivo`, `Tarjeta`, `QR`, `Cantidad_pedidos`) VALUES
(1, 1, '2026-06-16', '2026-06-16 18:33:33', 69.00, 69.00, 0.00, 0.00, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `ID_cliente` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Apellido` varchar(100) DEFAULT NULL,
  `Correo` varchar(150) DEFAULT NULL,
  `Telefono` varchar(8) DEFAULT NULL,
  `Contrasenia` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`ID_cliente`, `Nombre`, `Apellido`, `Correo`, `Telefono`, `Contrasenia`) VALUES
(1, 'Cliente', 'Demo', 'cliente@restaurant.com', '70000003', 'cliente123'),
(2, 'Julio', 'Palacios', 'gticonasalcedonacho@gmail.com', '76788032', 'ascaga32'),
(3, 'Juan', 'Perez', 'juanperez@gmail.com', '72888032', 'juan1234'),
(4, 'Junior', 'Palacios', 'junior1780623856982@temp.com', '76788032', 'temp123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cocineros`
--

CREATE TABLE `cocineros` (
  `ID_cocinero` int(11) NOT NULL,
  `ID_cargo` int(11) DEFAULT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Apellido` varchar(100) DEFAULT NULL,
  `Correo` varchar(150) DEFAULT NULL,
  `Telefono` varchar(8) DEFAULT NULL,
  `NIT` varchar(8) DEFAULT NULL,
  `Contrasenia` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cocineros`
--

INSERT INTO `cocineros` (`ID_cocinero`, `ID_cargo`, `Nombre`, `Apellido`, `Correo`, `Telefono`, `NIT`, `Contrasenia`) VALUES
(1, 3, 'Cocinero', 'Demo', 'cocinero@restaurant.com', '70000002', '0000000', 'cocinero123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detallepedidos`
--

CREATE TABLE `detallepedidos` (
  `ID_detallepedido` int(11) NOT NULL,
  `ID_pedido` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT 1,
  `Precio_unitario` decimal(10,2) DEFAULT NULL,
  `Descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detallepedidos`
--

INSERT INTO `detallepedidos` (`ID_detallepedido`, `ID_pedido`, `Cantidad`, `Precio_unitario`, `Descripcion`) VALUES
(1, 1, 2, 18.00, 'Nuggets x6'),
(2, 1, 2, 15.00, 'Papas Fritas'),
(3, 2, 2, 15.00, 'Papas Fritas'),
(4, 2, 2, 38.00, 'Hamburguesa Doble'),
(5, 2, 1, 25.00, 'Hamburguesa Simple'),
(6, 3, 1, 38.00, 'Hamburguesa Doble'),
(7, 3, 9, 15.00, 'Papas Fritas'),
(8, 4, 2, 8.00, 'Gaseosa 500ml'),
(9, 5, 3, 38.00, 'Hamburguesa Doble'),
(10, 6, 2, 38.00, 'Hamburguesa Doble'),
(11, 7, 2, 18.00, 'Nuggets x6'),
(12, 8, 2, 15.00, 'Papas Fritas'),
(13, 9, 4, 38.00, 'Hamburguesa Doble'),
(14, 10, 1, 38.00, 'Hamburguesa Doble'),
(15, 10, 1, 25.00, 'Hamburguesa Simple'),
(16, 11, 1, 134.00, 'fsvavf'),
(17, 12, 1, 15.00, 'Papas Fritas'),
(18, 12, 1, 38.00, 'Hamburguesa Doble'),
(19, 12, 1, 8.00, 'Gaseosa 500ml'),
(20, 13, 2, 38.00, 'Hamburguesa Doble'),
(21, 13, 1, 8.00, 'Gaseosa 500ml'),
(22, 13, 2, 15.00, 'Papas Fritas'),
(23, 14, 3, 1233.00, 'vsefvv'),
(24, 15, 1, 1233.00, 'vsefvv'),
(25, 16, 1, 15.00, 'Papas Fritas'),
(26, 16, 1, 38.00, 'Hamburguesa Doble'),
(27, 17, 1, 18.00, 'Nuggets x6'),
(28, 17, 1, 123.00, 'vsefvv'),
(29, 17, 1, 15.00, 'Papas Fritas'),
(30, 17, 1, 38.00, 'Hamburguesa Doble'),
(31, 18, 1, 15.00, 'Papas Fritas'),
(32, 18, 1, 38.00, 'Hamburguesa Doble'),
(33, 18, 1, 25.00, 'Hamburguesa Simple'),
(34, 18, 1, 8.00, 'Gaseosa 500ml'),
(35, 18, 1, 134.00, 'fsvavf'),
(36, 18, 1, 123.00, 'vsefvv'),
(37, 18, 1, 1233.00, 'vsefvv'),
(38, 18, 1, 18.00, 'Nuggets x6'),
(39, 19, 1, 1233.00, 'vsefvv'),
(40, 20, 2, 18.00, 'Nuggets x6'),
(41, 21, 1, 18.00, 'Nuggets x6'),
(42, 21, 1, 15.00, 'Papas Fritas'),
(43, 21, 1, 123.00, 'vsefvv'),
(44, 21, 1, 1233.00, 'vsefvv'),
(45, 22, 1, 18.00, 'Nuggets x6'),
(46, 23, 1, 1233.00, 'vsefvv'),
(47, 24, 1, 123.00, 'vsefvv'),
(48, 25, 1, 15.00, 'Papas Fritas'),
(49, 25, 1, 38.00, 'Hamburguesa Doble'),
(50, 26, 1, 18.00, 'Nuggets x6'),
(51, 27, 1, 38.00, 'Hamburguesa Doble'),
(52, 28, 1, 18.00, 'Nuggets x6'),
(53, 28, 1, 15.00, 'Papas Fritas'),
(54, 29, 3, 18.00, 'Nuggets x6'),
(55, 30, 2, 38.00, 'Hamburguesa Doble'),
(56, 31, 1, 18.00, 'Nuggets x6'),
(57, 32, 1, 18.00, 'Nuggets x6'),
(58, 33, 1, 38.00, 'Hamburguesa Doble'),
(59, 33, 1, 15.00, 'Papas Fritas'),
(60, 34, 2, 15.00, 'Papas Fritas'),
(61, 35, 3, 18.00, 'Nuggets x6'),
(62, 36, 2, 18.00, 'Nuggets x6'),
(63, 37, 1, 18.00, 'Nuggets x6'),
(64, 38, 2, 38.00, 'Hamburguesa Doble'),
(65, 39, 3, 18.00, 'Nuggets x6'),
(66, 40, 1, 25.00, 'Hamburguesa Simple'),
(67, 41, 1, 25.00, 'Hamburguesa Simple'),
(68, 42, 1, 25.00, 'Hamburguesa Simple'),
(69, 43, 1, 25.00, 'Hamburguesa Simple'),
(70, 44, 1, 1233.00, 'vsefvv'),
(71, 45, 1, 1233.00, 'vsefvv'),
(72, 46, 1, 1233.00, 'vsefvv'),
(73, 47, 1, 1233.00, 'vsefvv'),
(74, 48, 1, 123.00, 'vsefvv'),
(75, 49, 1, 123.00, 'vsefvv'),
(76, 51, 1, 134.00, 'fsvavf'),
(77, 52, 1, 11.00, 'Cangrueburger'),
(78, 53, 1, 25.00, 'Hamburguesa Simple'),
(79, 54, 1, 8.00, 'Gaseosa 500ml'),
(80, 55, 1, 38.00, 'Hamburguesa Doble'),
(81, 55, 1, 15.00, 'Papas Fritas'),
(82, 55, 1, 8.00, 'Gaseosa 500ml'),
(83, 56, 1, 8.00, 'Gaseosa 500ml'),
(84, 57, 2, 8.00, 'Gaseosa 500ml');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `ID_factura` int(11) NOT NULL,
  `ID_pedido` int(11) NOT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `Nit` varchar(30) DEFAULT NULL,
  `Razon_social` varchar(100) DEFAULT NULL,
  `Total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingredientes`
--

CREATE TABLE `ingredientes` (
  `ID_ingrediente` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ingredientes`
--

INSERT INTO `ingredientes` (`ID_ingrediente`, `Nombre`, `Stock`) VALUES
(1, 'Pan', 64),
(2, 'Carne de Res', 1536),
(3, 'Queso Cheddar', 44),
(4, 'Lechuga', 65),
(5, 'Tomate', 65),
(6, 'Papa', 172),
(7, 'Aceite Vegetal', 8868),
(8, 'Salsa Especial', 32),
(9, 'Cebollin', 54);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `ID_pago` int(11) NOT NULL,
  `ID_cajero` int(11) DEFAULT NULL,
  `ID_pedido` int(11) DEFAULT NULL,
  `Estado` varchar(1) DEFAULT 'C',
  `Monto` decimal(10,2) DEFAULT NULL,
  `Tipo_de_pago` varchar(2) DEFAULT NULL,
  `Fecha_pago` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`ID_pago`, `ID_cajero`, `ID_pedido`, `Estado`, `Monto`, `Tipo_de_pago`, `Fecha_pago`) VALUES
(1, 1, 1, 'C', 66.00, 'T', '2026-06-02 01:10:10'),
(2, 1, 2, 'C', 131.00, 'E', '2026-06-02 01:10:31'),
(3, 1, 3, 'C', 173.00, 'E', '2026-06-02 01:19:26'),
(4, 1, 4, 'C', 16.00, 'Q', '2026-06-02 01:19:47'),
(5, 1, 5, 'C', 114.00, 'Q', '2026-06-02 23:51:55'),
(6, 1, 6, 'C', 76.00, 'Q', '2026-06-03 00:18:52'),
(7, 1, 7, 'C', 36.00, 'T', '2026-06-03 00:53:47'),
(8, 1, 8, 'C', 30.00, 'T', '2026-06-03 00:54:43'),
(9, 1, 9, 'C', 152.00, 'E', '2026-06-03 02:28:50'),
(10, 1, 10, 'C', 63.00, 'T', '2026-06-03 02:39:18'),
(11, 1, 11, 'C', 134.00, 'Q', '2026-06-03 02:57:24'),
(12, 1, 12, 'C', 61.00, 'E', '2026-06-03 22:46:44'),
(13, 1, 13, 'C', 114.00, 'E', '2026-06-03 23:00:45'),
(14, 1, 14, 'C', 3699.00, 'T', '2026-06-05 01:44:17'),
(15, 1, 15, 'C', 1233.00, 'T', '2026-06-05 01:57:29'),
(16, 1, 16, 'C', 53.00, 'T', '2026-06-05 01:57:36'),
(17, 1, 17, 'C', 194.00, 'T', '2026-06-05 01:57:43'),
(18, 1, 18, 'C', 1594.00, 'T', '2026-06-05 02:09:58'),
(19, 1, 19, 'C', 1233.00, 'E', '2026-06-05 02:16:14'),
(20, 1, 20, 'C', 36.00, 'T', '2026-06-05 02:19:29'),
(21, 1, 21, 'C', 1389.00, 'T', '2026-06-05 02:20:03'),
(22, 1, 22, 'C', 18.00, 'T', '2026-06-05 02:20:26'),
(23, 1, 23, 'C', 1233.00, 'T', '2026-06-05 02:22:21'),
(24, 1, 24, 'C', 123.00, 'T', '2026-06-05 02:23:01'),
(25, 1, 25, 'C', 53.00, 'T', '2026-06-05 02:41:03'),
(26, 1, 26, 'C', 18.00, 'T', '2026-06-05 02:49:54'),
(27, 1, 27, 'C', 38.00, 'T', '2026-06-05 02:49:59'),
(28, 1, 28, 'C', 33.00, 'T', '2026-06-05 02:50:02'),
(29, 1, 29, 'C', 54.00, 'T', '2026-06-05 02:51:49'),
(30, 1, 30, 'C', 76.00, 'T', '2026-06-05 02:53:35'),
(31, 1, 31, 'C', 18.00, 'E', '2026-06-07 20:59:04'),
(32, 1, 32, 'C', 18.00, 'T', '2026-06-07 21:03:18'),
(33, 1, 33, 'C', 53.00, 'T', '2026-06-07 21:03:25'),
(34, 1, 34, 'C', 30.00, 'T', '2026-06-07 21:10:43'),
(35, 1, 35, 'C', 54.00, 'T', '2026-06-07 21:13:28'),
(36, 1, 36, 'C', 36.00, 'T', '2026-06-07 21:39:05'),
(37, 1, 37, 'C', 18.00, 'T', '2026-06-07 21:44:00'),
(38, 1, 38, 'C', 76.00, 'T', '2026-06-07 21:45:21'),
(39, 1, 39, 'C', 54.00, 'T', '2026-06-07 21:53:51'),
(40, 1, 40, 'C', 25.00, 'E', '2026-06-07 21:54:47'),
(41, 1, 41, 'C', 25.00, 'T', '2026-06-07 22:02:30'),
(42, 1, 42, 'C', 25.00, 'T', '2026-06-07 22:14:21'),
(43, 1, 43, 'C', 25.00, 'T', '2026-06-07 23:05:48'),
(44, 1, 44, 'C', 1233.00, 'T', '2026-06-07 23:14:51'),
(45, 1, 45, 'C', 1233.00, 'T', '2026-06-07 23:15:01'),
(46, 1, 46, 'C', 1233.00, 'T', '2026-06-07 23:27:09'),
(47, NULL, 47, 'C', 1233.00, 'T', '2026-06-07 23:36:30'),
(48, NULL, 48, 'C', 123.00, 'T', '2026-06-07 23:42:06'),
(49, NULL, 49, 'C', 123.00, 'T', '2026-06-07 23:47:28'),
(50, NULL, 51, 'C', 134.00, 'E', '2026-06-07 23:53:44'),
(51, NULL, 52, 'C', 11.00, 'E', '2026-06-15 14:37:08'),
(52, 1, 53, 'C', 25.00, 'T', '2026-06-15 14:56:35'),
(53, 1, 54, 'C', 8.00, 'E', '2026-06-16 16:15:47'),
(54, 1, 55, 'C', 61.00, 'E', '2026-06-16 16:50:41'),
(55, NULL, 56, 'C', 8.00, 'Q', '2026-06-17 01:17:09'),
(56, NULL, 57, 'C', 16.00, 'E', '2026-06-17 01:18:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `ID_pedido` int(11) NOT NULL,
  `ID_cliente` int(11) DEFAULT NULL,
  `ID_cajero` int(11) DEFAULT NULL,
  `ID_cocinero` int(11) DEFAULT NULL,
  `Estado` varchar(1) DEFAULT 'P',
  `Fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`ID_pedido`, `ID_cliente`, `ID_cajero`, `ID_cocinero`, `Estado`, `Fecha_pedido`) VALUES
(1, 1, NULL, NULL, 'L', '2026-06-02 01:10:10'),
(2, 1, NULL, NULL, 'L', '2026-06-02 01:10:31'),
(3, 1, NULL, NULL, 'L', '2026-06-02 01:19:26'),
(4, 1, NULL, NULL, 'L', '2026-06-02 01:19:47'),
(5, 2, NULL, NULL, 'L', '2026-06-02 23:51:55'),
(6, 2, NULL, NULL, 'L', '2026-06-03 00:18:52'),
(7, 2, NULL, NULL, 'L', '2026-06-03 00:53:47'),
(8, 2, NULL, NULL, 'L', '2026-06-03 00:54:43'),
(9, 1, NULL, NULL, 'L', '2026-06-03 02:28:50'),
(10, 2, NULL, NULL, 'L', '2026-06-03 02:39:18'),
(11, 1, NULL, NULL, 'L', '2026-06-03 02:57:24'),
(12, 1, NULL, NULL, 'L', '2026-06-03 22:46:44'),
(13, 1, NULL, NULL, 'L', '2026-06-03 23:00:45'),
(14, 4, NULL, NULL, 'L', '2026-06-05 01:44:17'),
(15, 1, NULL, NULL, 'L', '2026-06-05 01:57:29'),
(16, 3, NULL, NULL, 'L', '2026-06-05 01:57:36'),
(17, 2, NULL, NULL, 'L', '2026-06-05 01:57:43'),
(18, 1, NULL, NULL, 'L', '2026-06-05 02:09:58'),
(19, 4, NULL, NULL, 'L', '2026-06-05 02:16:14'),
(20, 1, NULL, NULL, 'L', '2026-06-05 02:19:29'),
(21, 1, NULL, NULL, 'L', '2026-06-05 02:20:03'),
(22, 1, NULL, NULL, 'L', '2026-06-05 02:20:26'),
(23, 4, NULL, NULL, 'L', '2026-06-05 02:22:21'),
(24, 2, NULL, NULL, 'L', '2026-06-05 02:23:01'),
(25, 2, NULL, NULL, 'L', '2026-06-05 02:41:03'),
(26, 1, NULL, NULL, 'L', '2026-06-05 02:49:54'),
(27, 2, NULL, NULL, 'L', '2026-06-05 02:49:59'),
(28, 3, NULL, NULL, 'L', '2026-06-05 02:50:02'),
(29, 3, NULL, NULL, 'L', '2026-06-05 02:51:49'),
(30, 1, NULL, NULL, 'L', '2026-06-05 02:53:35'),
(31, 2, NULL, NULL, 'L', '2026-06-07 20:59:04'),
(32, 2, NULL, NULL, 'L', '2026-06-07 21:03:18'),
(33, 4, NULL, NULL, 'L', '2026-06-07 21:03:25'),
(34, 2, NULL, NULL, 'L', '2026-06-07 21:10:43'),
(35, 3, NULL, NULL, 'L', '2026-06-07 21:13:28'),
(36, 2, NULL, NULL, 'L', '2026-06-07 21:39:05'),
(37, 1, NULL, NULL, 'L', '2026-06-07 21:44:00'),
(38, 3, NULL, NULL, 'L', '2026-06-07 21:45:21'),
(39, 2, NULL, NULL, 'L', '2026-06-07 21:53:51'),
(40, 3, NULL, NULL, 'L', '2026-06-07 21:54:47'),
(41, 3, NULL, NULL, 'L', '2026-06-07 22:02:30'),
(42, 3, NULL, NULL, 'L', '2026-06-07 22:14:21'),
(43, 3, NULL, NULL, 'L', '2026-06-07 23:05:48'),
(44, 3, NULL, NULL, 'L', '2026-06-07 23:14:51'),
(45, 4, NULL, NULL, 'L', '2026-06-07 23:15:01'),
(46, 2, NULL, NULL, 'L', '2026-06-07 23:27:09'),
(47, 2, NULL, NULL, 'L', '2026-06-07 23:36:30'),
(48, 2, NULL, NULL, 'L', '2026-06-07 23:42:06'),
(49, 1, NULL, NULL, 'L', '2026-06-07 23:47:28'),
(51, 2, NULL, NULL, 'L', '2026-06-07 23:53:44'),
(52, 1, NULL, NULL, 'C', '2026-06-15 14:37:08'),
(53, 1, NULL, NULL, 'C', '2026-06-15 14:56:35'),
(54, 2, NULL, NULL, 'C', '2026-06-16 16:15:47'),
(55, 2, NULL, NULL, 'C', '2026-06-16 16:50:41'),
(56, 1, NULL, NULL, 'C', '2026-06-17 01:17:09'),
(57, 1, NULL, NULL, 'C', '2026-06-17 01:18:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_detalles`
--

CREATE TABLE `personal_detalles` (
  `ID_personal_detalle` int(11) NOT NULL,
  `ID_empleado` int(11) NOT NULL,
  `Rol_empleado` varchar(20) NOT NULL,
  `Sueldo` decimal(10,2) DEFAULT 0.00,
  `Horario_entrada` time DEFAULT '09:00:00',
  `Horario_salida` time DEFAULT '21:00:00',
  `Fecha_contrato` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platillos`
--

CREATE TABLE `platillos` (
  `ID_platillo` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Precio` decimal(10,2) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `ID_administrador` int(11) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `platillos`
--

INSERT INTO `platillos` (`ID_platillo`, `Nombre`, `Precio`, `Descripcion`, `ID_administrador`, `imagen`) VALUES
(1, 'Hamburguesa Simple', 25.00, 'Pan, carne, lechuga, tomate y salsa especial', 1, 'default.png'),
(2, 'Hamburguesa Doble', 38.00, 'Doble carne, doble queso, lechuga, tomate', 1, 'hamburguesa.png'),
(3, 'Papas Fritas', 15.00, 'Porción de papas fritas con sal de mar', 1, 'default.png'),
(4, 'Nuggets x6', 18.00, '6 piezas de pollo empanizado', 1, 'default.png'),
(5, 'Gaseosa 500ml', 8.00, 'Bebida gaseosa personal', 1, 'default.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_ingredientes`
--

CREATE TABLE `producto_ingredientes` (
  `ID_relacion` int(11) NOT NULL,
  `ID_platillo` int(11) NOT NULL,
  `ID_ingrediente` int(11) NOT NULL,
  `cantidad_necesaria` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_ingredientes`
--

INSERT INTO `producto_ingredientes` (`ID_relacion`, `ID_platillo`, `ID_ingrediente`, `cantidad_necesaria`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 4, 1),
(4, 1, 5, 1),
(5, 1, 8, 1),
(12, 3, 6, 1),
(13, 3, 7, 1),
(14, 4, 2, 1),
(15, 4, 7, 1),
(17, 5, 8, 1),
(18, 5, 2, 3),
(19, 2, 1, 1),
(20, 2, 2, 2),
(21, 2, 3, 2),
(22, 2, 4, 1),
(23, 2, 5, 1),
(24, 2, 8, 1),
(25, 2, 7, 1);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `usuarios_unificados`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `usuarios_unificados` (
`rol` varchar(8)
,`id` int(11)
,`email` varchar(150)
,`password` varchar(255)
,`nombre` varchar(201)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `usuarios_unificados`
--
DROP TABLE IF EXISTS `usuarios_unificados`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `usuarios_unificados`  AS SELECT 'cliente' AS `rol`, `clientes`.`ID_cliente` AS `id`, `clientes`.`Correo` AS `email`, `clientes`.`Contrasenia` AS `password`, concat(`clientes`.`Nombre`,' ',`clientes`.`Apellido`) AS `nombre` FROM `clientes`union select 'cajero' AS `cajero`,`cajeros`.`ID_cajero` AS `ID_cajero`,`cajeros`.`Correo` AS `Correo`,`cajeros`.`Contrasenia` AS `Contrasenia`,concat(`cajeros`.`Nombre`,' ',`cajeros`.`Apellido`) AS `CONCAT(Nombre, ' ', Apellido)` from `cajeros` union select 'cocinero' AS `cocinero`,`cocineros`.`ID_cocinero` AS `ID_cocinero`,`cocineros`.`Correo` AS `Correo`,`cocineros`.`Contrasenia` AS `Contrasenia`,concat(`cocineros`.`Nombre`,' ',`cocineros`.`Apellido`) AS `CONCAT(Nombre, ' ', Apellido)` from `cocineros` union select 'admin' AS `admin`,`administradores`.`ID_administrador` AS `ID_administrador`,`administradores`.`Correo` AS `Correo`,`administradores`.`Contrasenia` AS `Contrasenia`,concat(`administradores`.`Nombre`,' ',`administradores`.`Apellido`) AS `CONCAT(Nombre, ' ', Apellido)` from `administradores`  ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`ID_administrador`),
  ADD UNIQUE KEY `Correo` (`Correo`),
  ADD KEY `ID_cargo` (`ID_cargo`);

--
-- Indices de la tabla `cajeros`
--
ALTER TABLE `cajeros`
  ADD PRIMARY KEY (`ID_cajero`),
  ADD UNIQUE KEY `Correo` (`Correo`),
  ADD KEY `ID_cargo` (`ID_cargo`);

--
-- Indices de la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`ID_cargo`);

--
-- Indices de la tabla `cierres_caja`
--
ALTER TABLE `cierres_caja`
  ADD PRIMARY KEY (`ID_cierre`),
  ADD KEY `ID_cajero` (`ID_cajero`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`ID_cliente`),
  ADD UNIQUE KEY `Correo` (`Correo`);

--
-- Indices de la tabla `cocineros`
--
ALTER TABLE `cocineros`
  ADD PRIMARY KEY (`ID_cocinero`),
  ADD UNIQUE KEY `Correo` (`Correo`),
  ADD KEY `ID_cargo` (`ID_cargo`);

--
-- Indices de la tabla `detallepedidos`
--
ALTER TABLE `detallepedidos`
  ADD PRIMARY KEY (`ID_detallepedido`),
  ADD KEY `ID_pedido` (`ID_pedido`);

--
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`ID_factura`),
  ADD KEY `ID_pedido` (`ID_pedido`);

--
-- Indices de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD PRIMARY KEY (`ID_ingrediente`),
  ADD UNIQUE KEY `Nombre` (`Nombre`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`ID_pago`),
  ADD KEY `ID_cajero` (`ID_cajero`),
  ADD KEY `ID_pedido` (`ID_pedido`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`ID_pedido`),
  ADD KEY `ID_cliente` (`ID_cliente`),
  ADD KEY `ID_cajero` (`ID_cajero`),
  ADD KEY `ID_cocinero` (`ID_cocinero`);

--
-- Indices de la tabla `personal_detalles`
--
ALTER TABLE `personal_detalles`
  ADD PRIMARY KEY (`ID_personal_detalle`),
  ADD UNIQUE KEY `unique_empleado` (`ID_empleado`,`Rol_empleado`);

--
-- Indices de la tabla `platillos`
--
ALTER TABLE `platillos`
  ADD PRIMARY KEY (`ID_platillo`),
  ADD KEY `ID_administrador` (`ID_administrador`);

--
-- Indices de la tabla `producto_ingredientes`
--
ALTER TABLE `producto_ingredientes`
  ADD PRIMARY KEY (`ID_relacion`),
  ADD UNIQUE KEY `unique_combo` (`ID_platillo`,`ID_ingrediente`),
  ADD KEY `ID_ingrediente` (`ID_ingrediente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `ID_administrador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cajeros`
--
ALTER TABLE `cajeros`
  MODIFY `ID_cajero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `ID_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `cierres_caja`
--
ALTER TABLE `cierres_caja`
  MODIFY `ID_cierre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `ID_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `cocineros`
--
ALTER TABLE `cocineros`
  MODIFY `ID_cocinero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detallepedidos`
--
ALTER TABLE `detallepedidos`
  MODIFY `ID_detallepedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `ID_factura` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `ID_ingrediente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `ID_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `ID_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT de la tabla `personal_detalles`
--
ALTER TABLE `personal_detalles`
  MODIFY `ID_personal_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `platillos`
--
ALTER TABLE `platillos`
  MODIFY `ID_platillo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `producto_ingredientes`
--
ALTER TABLE `producto_ingredientes`
  MODIFY `ID_relacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD CONSTRAINT `administradores_ibfk_1` FOREIGN KEY (`ID_cargo`) REFERENCES `cargos` (`ID_cargo`) ON DELETE SET NULL;

--
-- Filtros para la tabla `cajeros`
--
ALTER TABLE `cajeros`
  ADD CONSTRAINT `cajeros_ibfk_1` FOREIGN KEY (`ID_cargo`) REFERENCES `cargos` (`ID_cargo`) ON DELETE SET NULL;

--
-- Filtros para la tabla `cierres_caja`
--
ALTER TABLE `cierres_caja`
  ADD CONSTRAINT `cierres_caja_ibfk_1` FOREIGN KEY (`ID_cajero`) REFERENCES `cajeros` (`ID_cajero`);

--
-- Filtros para la tabla `cocineros`
--
ALTER TABLE `cocineros`
  ADD CONSTRAINT `cocineros_ibfk_1` FOREIGN KEY (`ID_cargo`) REFERENCES `cargos` (`ID_cargo`) ON DELETE SET NULL;

--
-- Filtros para la tabla `detallepedidos`
--
ALTER TABLE `detallepedidos`
  ADD CONSTRAINT `detallepedidos_ibfk_1` FOREIGN KEY (`ID_pedido`) REFERENCES `pedidos` (`ID_pedido`) ON DELETE CASCADE;

--
-- Filtros para la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD CONSTRAINT `facturas_ibfk_1` FOREIGN KEY (`ID_pedido`) REFERENCES `pedidos` (`ID_pedido`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`ID_cajero`) REFERENCES `cajeros` (`ID_cajero`) ON DELETE SET NULL,
  ADD CONSTRAINT `pagos_ibfk_2` FOREIGN KEY (`ID_pedido`) REFERENCES `pedidos` (`ID_pedido`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`ID_cliente`) REFERENCES `clientes` (`ID_cliente`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`ID_cajero`) REFERENCES `cajeros` (`ID_cajero`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_ibfk_3` FOREIGN KEY (`ID_cocinero`) REFERENCES `cocineros` (`ID_cocinero`) ON DELETE SET NULL;

--
-- Filtros para la tabla `platillos`
--
ALTER TABLE `platillos`
  ADD CONSTRAINT `platillos_ibfk_1` FOREIGN KEY (`ID_administrador`) REFERENCES `administradores` (`ID_administrador`) ON DELETE SET NULL;

--
-- Filtros para la tabla `producto_ingredientes`
--
ALTER TABLE `producto_ingredientes`
  ADD CONSTRAINT `producto_ingredientes_ibfk_1` FOREIGN KEY (`ID_platillo`) REFERENCES `platillos` (`ID_platillo`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_ingredientes_ibfk_2` FOREIGN KEY (`ID_ingrediente`) REFERENCES `ingredientes` (`ID_ingrediente`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
