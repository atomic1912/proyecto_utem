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


-- Estructura de tabla para la tabla `categorias`

CREATE TABLE `categorias` (
  `id_categoria` INT UNSIGNED NOT NULL,
  `nombre_categoria` VARCHAR(50) NOT NULL,
  `descripcionCategoria` TEXT
);

--
-- --------------------------------------------------------

-- Estructura de tabla para la tabla `detalles_productos`

CREATE TABLE `detalles_productos` (
  `id_detalle` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `numero_serie` VARCHAR(100) DEFAULT NULL,
  `numero_inventario` VARCHAR(50) DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `agrupar` tinyint(1) DEFAULT '0'
); 

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados`

CREATE TABLE `estados` (
  `id_estado` INT UNSIGNED NOT NULL,
  `nombre_estado` VARCHAR(50) NOT NULL,
  `descripcionEstado` text
); 

-- Volcado de datos para la tabla `estados`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenesproductos`
--

CREATE TABLE `imagenesproductos` (
  `id_Imagen` INT NOT NULL,
  `nombreImagen` VARCHAR(200) DEFAULT NULL,
  `url` VARCHAR(250) DEFAULT NULL,
  `bPrincipal` tinyint(1) DEFAULT 0
); 


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` INT UNSIGNED NOT NULL,
  `nombre_producto` VARCHAR(100) NOT NULL,
  `descripcion` TEXT,
  `utem_ninv` VARCHAR(50) DEFAULT NULL,
  `id_categoria` INT UNSIGNED NOT NULL DEFAULT 9,
  `id_ubicacion` INT UNSIGNED NOT NULL DEFAULT 10,
  `id_estado` INT UNSIGNED NOT NULL DEFAULT 12,
  `id_observacion` INT UNSIGNED NOT NULL,


  `numSerie` varchar(20) DEFAULT NULL DEFAULT 's/n',
  `Modelo` varchar(20) DEFAULT NULL DEFAULT 's/n',
  `Marca` varchar(20) DEFAULT NULL DEFAULT 's/n',
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
); 
-- agregar el equipo al que estan ligados 
-- (ram, disco duro si es el caso)
-- Estructura de tabla para la tabla `ubicaciones`

CREATE TABLE `ubicaciones` (
  `id_ubicacion` INT UNSIGNED NOT NULL,
  `nombreUbicacion` VARCHAR(100) NOT NULL,
  `descripcionUbicacion` text NOT NULL
) ;

CREATE TABLE `observaciones` (
  `id_observacion` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `observacion` TEXT
) ;

--
-- Volcado de datos para la tabla `ubicaciones`

-- --------------------------------------------------------

-- Estructura Stand-in para la vista `vw_productos_con_cantidad`
-- (Véase abajo para la vista actual)

CREATE TABLE `vw_productos_con_cantidad` (
  `id_producto` INT,
  `nombre_producto` VARCHAR(100),
  `categoria` VARCHAR(50),
  `cantidad` INT
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_productos_defectuosos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_productos_defectuosos` (
  `id_producto` INT,
  `nombre_producto` VARCHAR(100),
  `categoria` VARCHAR(50),
  `ubicacion` VARCHAR(100),
  `estado` VARCHAR(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_productos_por_categoria`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_productos_por_categoria` (
  `categoria` VARCHAR(50),
  `total_productos` BIGINT
);

-- Agregado de dbtechLab sql

CREATE TABLE `usuario` (
  `correo` VARCHAR(50) NOT NULL,
  `nombreCompleto` VARCHAR(60) NOT NULL,
  `telefono` VARCHAR(15) NOT NULL,
  `contrasena` VARCHAR(30) NOT NULL,
  `numeroControlUsuario` INT UNSIGNED NOT NULL DEFAULT 1,
  `id_tipousuario` INT UNSIGNED NOT NULL,
  `id_equipo` INT UNSIGNED NOT NULL,
  `creacion` timestamp NOT NULL DEFAULT current_timestamp
);

CREATE TABLE `tipousuario` (
  `id_tipousuario` INT UNSIGNED NOT NULL,
  `nombreTipo` VARCHAR(20) NOT NULL
);

CREATE TABLE `alumno` (
  `numeroControlAlumno` INT UNSIGNED NOT NULL,
  `id_grupo` INT UNSIGNED NOT NULL
); 

CREATE TABLE `maestro` (
  `numeroControlMaestro` INT UNSIGNED NOT NULL,
  `numeroDeTrabajador` INT UNSIGNED NOT NULL,
  `id_materia` INT
);

CREATE TABLE `reporte` (
  `folio` INT UNSIGNED NOT NULL,
  `id_ubicacion` INT UNSIGNED NOT NULL,
  `detalles_ubicacion` VARCHAR(150) NOT NULL,
  `detalles` VARCHAR(150) NOT NULL,
  `numeroControlUsuario` INT UNSIGNED NOT NULL DEFAULT 1,
  `tipoReporte` INT NOT NULL,
  `estadoReporte` enum('pendiente', 'resuelto', 'excluido') default 'pendiente',
  `r_observacion` varchar(90) default 'ninguno',
  `creacion` timestamp NOT NULL DEFAULT current_timestamp
);


CREATE TABLE `horasautorizadas` (
  `id_HorasAutorizadas` INT UNSIGNED NOT NULL,
  `cantidad` VARCHAR(10) NOT NULL
);


CREATE TABLE `horario` (
  `id_Horario` INT UNSIGNED NOT NULL,
  `id_ubicacion` INT UNSIGNED NOT NULL,
  `id_grupo` INT UNSIGNED NOT NULL,
  `numeroControlUsuario` INT UNSIGNED NOT NULL,
  `id_NombreDia` INT UNSIGNED NOT NULL,
  `Acceso` VARCHAR(30) NOT NULL,
  `id_Materia` INT UNSIGNED NOT NULL
);


CREATE TABLE `grupo` (
  `id_grupo` INT UNSIGNED NOT NULL,
  `nombreGrupo` VARCHAR(10) NOT NULL,
  `cantidadAlumnos` INT NOT NULL
);


CREATE TABLE `equipo` (
  `id_equipo` INT UNSIGNED NOT NULL,
  `claveEquipo` VARCHAR(10) NOT NULL,
  `numInventarioEscolar` INT UNSIGNED DEFAULT NULL,
  `Ram` VARCHAR(20) DEFAULT NULL,
  `DiscoDuro` VARCHAR(20) DEFAULT NULL,
  `UbicacionEnMesa` VARCHAR(20) DEFAULT NULL,
  `Color` VARCHAR(20) DEFAULT NULL,
  `Procesador` VARCHAR(20) DEFAULT NULL ,
  `id_ubicacion` INT UNSIGNED NOT NULL DEFAULT 10
);

CREATE TABLE `materia` (
  `id_Materia` INT UNSIGNED NOT NULL,
  `materia` VARCHAR(50) DEFAULT NULL,
  `HorasPorCuatrimestre` INT UNSIGNED
);


/*Final*/
COMMIT;