-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-06-2026 a las 08:08:29
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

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
(1, 'Cliente', 'Demo', 'cliente@restaurant.com', '70000003', 'cliente123');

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
(1, 'Pan', 100),
(2, 'Carne de Res', 100),
(3, 'Queso Cheddar', 100),
(4, 'Lechuga', 100),
(5, 'Tomate', 100),
(6, 'Papa', 200),
(7, 'Aceite Vegetal', 50),
(8, 'Salsa Especial', 80);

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
(2, 'Hamburguesa Doble', 38.00, 'Doble carne, doble queso, lechuga, tomate', 1, 'default.png'),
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
(6, 2, 1, 1),
(7, 2, 2, 2),
(8, 2, 3, 2),
(9, 2, 4, 1),
(10, 2, 5, 1),
(11, 2, 8, 1),
(12, 3, 6, 1),
(13, 3, 7, 1),
(14, 4, 2, 1),
(15, 4, 7, 1),
(16, 5, 8, 1);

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
  MODIFY `ID_cajero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `ID_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `ID_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cocineros`
--
ALTER TABLE `cocineros`
  MODIFY `ID_cocinero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detallepedidos`
--
ALTER TABLE `detallepedidos`
  MODIFY `ID_detallepedido` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `ID_ingrediente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `ID_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `ID_pedido` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personal_detalles`
--
ALTER TABLE `personal_detalles`
  MODIFY `ID_personal_detalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `platillos`
--
ALTER TABLE `platillos`
  MODIFY `ID_platillo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `producto_ingredientes`
--
ALTER TABLE `producto_ingredientes`
  MODIFY `ID_relacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
