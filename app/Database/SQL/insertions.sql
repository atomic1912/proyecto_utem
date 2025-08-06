
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


INSERT INTO `usuario` (`correo`, `nombreCompleto`,`telefono`,`contrasena`,`id_ubicacion`,`numeroContolUsuario`,
`id_tipousuario`,`id_equipo`) 
VALUES  ('321@gmail.com', 'Damian Reyes', '8331098479','321', 10 ,121119,3,);


-- Volcado de datos para la tabla `imagenesproductos`
--

INSERT INTO `imagenesproductos` (`idImagen`, `nombreImagen`, `url`, `bPrincpal`) VALUES
(1, 'IMG_20211201_082154781.jpg', 'ruta/a/la/imagen/IMG_20211201_082154781.jpg', 1),
(2, 'IMG_20211201_082341645.jpg', 'ruta/a/la/imagen/IMG_20211201_082341645.jpg', 0),
(3, 'IMG_20211201_082154781.jpg', 'ruta/a/la/imagen/IMG_20211201_082154781.jpg', 1),
(4, 'IMG_20211201_082341645.jpg', 'ruta/a/la/imagen/IMG_20211201_082341645.jpg', 0),
(5, '291179093_1526457941192701_8775334219783486286_n.jpg', 'ruta/a/la/imagen/291179093_1526457941192701_8775334219783486286_n.jpg', 1),
(6, NULL, NULL, NULL),
(7, NULL, NULL, NULL),
(8, NULL, NULL, NULL);

COMMIT;