-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 08-12-2024 a las 18:56:20
-- Versión del servidor: 8.0.30
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


-- Estructura para la vista `vw_productos_con_cantidad`

DROP TABLE IF EXISTS `vw_productos_con_cantidad`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_productos_con_cantidad`  AS SELECT `p`.`id_producto` AS `id_producto`, `p`.`nombre_producto` AS `nombre_producto`, `c`.`nombre_categoria` AS `categoria`, `d`.`cantidad` AS `cantidad` FROM ((`productos` `p` join `categorias` `c` on((`p`.`id_categoria` = `c`.`id_categoria`))) join `detalles_productos` `d` on((`p`.`id_producto` = `d`.`id_producto`))) WHERE (`d`.`cantidad` > 0) ;

-- --------------------------------------------------------


-- Estructura para la vista `vw_productos_por_categoria`

DROP TABLE IF EXISTS `vw_productos_por_categoria`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_productos_por_categoria`  AS SELECT `c`.`nombre_categoria` AS `categoria`, count(`p`.`id_producto`) AS `total_productos` FROM (`productos` `p` join `categorias` `c` on((`p`.`id_categoria` = `c`.`id_categoria`))) GROUP BY `c`.`nombre_categoria` ;

-- --------------------------------------------------------


-- Estructura para la vista `vw_productos_defectuosos`

DROP TABLE IF EXISTS `vw_productos_defectuosos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_productos_defectuosos`  AS SELECT `p`.`id_producto` AS `id_producto`, `p`.`nombre_producto` AS `nombre_producto`, `c`.`nombre_categoria` AS `categoria`, `u`.`nombre_ubicacion` AS `ubicacion`, `e`.`nombre_estado` AS `estado` FROM (((`productos` `p` join `categorias` `c` on((`p`.`id_categoria` = `c`.`id_categoria`))) join `ubicaciones` `u` on((`p`.`id_ubicacion` = `u`.`id_ubicacion`))) join `estados` `e` on((`p`.`id_estado` = `e`.`id_estado`))) WHERE (`e`.`nombre_estado` = 'Defectuoso') ;

-- --------------------------------------------------------


a/*Final*/
COMMIT;