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




DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `registrarProducto` (IN `p_nombre_producto` VARCHAR(100), IN `p_descripcion` TEXT, IN `p_categoria` INT, IN `p_ubicacion` INT, IN `p_estado` INT, IN `p_imagenes` JSON, IN `p_detalles` JSON)   BEGIN
    -- Declaración de variables locales
    DECLARE v_id_producto INT;
    DECLARE v_imagen JSON;
    DECLARE v_nombre_imagen VARCHAR(200);
    DECLARE v_url VARCHAR(250);
    DECLARE v_bprincipal TINYINT;
    DECLARE v_idx INT DEFAULT 0;
    DECLARE v_detalle JSON;
    DECLARE v_numero_serie VARCHAR(100);
    DECLARE v_numero_inventario VARCHAR(50);
    DECLARE v_cantidad INT;
    DECLARE v_agrupar TINYINT;
    DECLARE v_detalle_idx INT DEFAULT 0;

    -- Insertar el producto en la tabla `productos`
    INSERT INTO productos (nombre_producto, descripcion, id_categoria, id_ubicacion, id_estado)
    VALUES (p_nombre_producto, p_descripcion, p_categoria, p_ubicacion, p_estado);
    
    -- Obtener el ID del producto recién insertado
    SET v_id_producto = LAST_INSERT_ID();

    -- Insertar las imágenes del producto
    WHILE v_idx < JSON_LENGTH(p_imagenes) DO
        SET v_imagen = JSON_EXTRACT(p_imagenes, CONCAT('$[', v_idx, ']'));
        SET v_nombre_imagen = JSON_UNQUOTE(JSON_EXTRACT(v_imagen, '$.nombreImagen'));
        SET v_url = JSON_UNQUOTE(JSON_EXTRACT(v_imagen, '$.url'));
        SET v_bprincipal = JSON_UNQUOTE(JSON_EXTRACT(v_imagen, '$.bPrincpal'));

        -- Insertamos la imagen en la tabla `imagenesproductos`
        INSERT INTO imagenesproductos (nombreImagen, url, bPrincpal)
        VALUES (v_nombre_imagen, v_url, v_bprincipal);

        SET v_idx = v_idx + 1;
    END WHILE;

    -- Insertar los detalles del producto
    WHILE v_detalle_idx < JSON_LENGTH(p_detalles) DO
        SET v_detalle = JSON_EXTRACT(p_detalles, CONCAT('$[', v_detalle_idx, ']'));
        SET v_numero_serie = JSON_UNQUOTE(JSON_EXTRACT(v_detalle, '$.numeroSerie'));
        SET v_numero_inventario = JSON_UNQUOTE(JSON_EXTRACT(v_detalle, '$.numeroInventario'));
        SET v_cantidad = JSON_UNQUOTE(JSON_EXTRACT(v_detalle, '$.cantidad'));
        SET v_agrupar = JSON_UNQUOTE(JSON_EXTRACT(v_detalle, '$.agrupar'));

        -- Insertamos el detalle en la tabla `detalles_productos`
        INSERT INTO detalles_productos (id_producto, numero_serie, numero_inventario, cantidad, agrupar)
        VALUES (v_id_producto, v_numero_serie, v_numero_inventario, v_cantidad, v_agrupar);

        SET v_detalle_idx = v_detalle_idx + 1;
    END WHILE;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_actualizar_categoria` (IN `id` INT, IN `nuevo_nombre` VARCHAR(50))   BEGIN
    UPDATE categorias 
    SET nombre_categoria = nuevo_nombre 
    WHERE id_categoria = id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_crear_categoria` (IN `nombre` VARCHAR(50))   BEGIN
    INSERT INTO categorias (nombre_categoria) VALUES (nombre);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_categoria` (IN `id` INT)   BEGIN
    DELETE FROM categorias WHERE id_categoria = id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_categorias` ()   BEGIN
    SELECT * FROM categorias;
END$$

DELIMITER ;





/*Final*/
COMMIT;