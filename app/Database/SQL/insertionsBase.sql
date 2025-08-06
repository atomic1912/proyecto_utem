
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


INSERT INTO `equipo` (`claveEquipo`,`numInventarioEscolar`,`Ram`,`DiscoDuro`,
  `UbicacionEnMesa`,`Color`,`Procesador`,`id_ubicacion`) VALUES ('Sin Asignar',123456,
  'Sin Asignar','Sin Asignar','Sin Asignar','Sin Asignar','Sin Asignar',10);

/*tipos de usuarios  */
INSERT INTO `tipousuario` (`id_tipousuario`, `nombreTipo`) 
VALUES (1, 'alumno'), (2, 'maestro'), (3, 'administrador');

/*tipos de estados auto*/
INSERT INTO `ubicaciones` (`id_ubicacion`, `nombreUbicacion`, `descripcionUbicacion`) VALUES
(1, 'Laboratorio de Soporte', 'Se encuentra en el Modulo 1, planta alta, subiendo escaleras principales al fondo a la izquierda, subiendo por las escaleras de emergencia, el primer laboratorio de la derecha\nTiene capacidad para aproximadamente 37 computadoras de escritorio, incluyendo la del docente.\nTiene capacidad para aproximadamente 50 personas.'),
(2, 'Laboratorio de Desarrollo', 'Se encuentra en el Modulo 1, planta alta, subiendo escaleras principales al fondo a la derecha, subiendo por las escaleras de emergencia, el primer laboratorio de la izquierda\r\nTiene capacidad para aproximadamente 31 computadoras de escritorio, incluyendo la del docente.\r\nTiene capacidad para aproximadamente 40 personas.'),
(3, 'Oficina / Bodega 1. Laboratorio Soporte', 'Se encuentra en Modulo 1, planta alta, dentro del laboratorio de soporte, puerta de la izquierda.\r\n'),
(4, 'Bodega 2. Laboratorio Soporte', 'Se encuentra en Modulo 1, planta alta, dentro del laboratorio de soporte, puerta de la derecha.'),
(5, 'Laboratorio de IoT (Aula 9)', 'Se encuentra en el Modulo 1, planta alta, Aula 9\r\nTiene capacidad para aproximadamente 19 computadoras de escritorio, incluyendo la del docente.\r\nTiene capacidad para aproximadamente 25 personas.'),
(10, 'Desconocido', 'Descripcion Pruebas');

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `descripcionCategoria`) VALUES
(1, 'Computadoras y Perifericos', 'PC de escritorio, Laptops, Monitores, Impresoras, Teclados, Mouse, Escaneres'),
(2, 'Herramientas Manuales', 'Desarmadores, Llaves ajustables, Alicates, Martillos, Pinzas de precision'),
(3, 'Equipos Electronicos', 'Multimetros, Fuentes de poder , Soldadores electricos, Generadores de señal'),
(4, 'Materiales Consumibles', 'Cables (USB, HDMI, Ethernet, etc.), Conectores, Resistencias, Capacitores, Protoboards'),
(5, 'Equipos de Medicion', 'Calibradores, Termometros digitales, Tacometros, Sensores (temperatura, humedad, etc.)'),
(6, 'Componentes Electronicos', 'Circuitos integrados, Microcontroladores, Transistores, Diodos, LEDs, Placas'),
(7, 'Equipos de Redes y Telecomunicaciones', 'Routers, Switches, Access points, Patch panels, Herramientas de ponchado, Tester de Red'),
(8, 'Instrumentos de Seguridad y Prevencion', 'Extintores, Alarmas, Detectores de humo, Camaras de seguridad'),
(9, 'Otros', 'Mobiliario (mesas, sillas, gabinetes), Software con licencia, Manuales de usuario y documentacion');


INSERT INTO `estados` (`id_estado`, `nombre_estado`, `descripcionEstado`) VALUES
(1, 'Nuevo', 'El material no ha sido usado / Se encuentra en su empaque original o recien adquirido.'),
(2, 'Usado', 'Ha sido utilizado previamente pero esta en condiciones funcionales / Puede tener signos de desgaste menores, como arañazos o marcas'),
(3, 'En reparacion', 'El material no esta operativo y esta en proceso de reparacion / Podria estar bajo diagnostico o esperando piezas de repuesto.'),
(4, 'Defectuoso', 'No funciona correctamente y no esta en uso / Puede estar a la espera de decision para reparacion o reemplazo.'),
(5, 'Disponible', 'Operativo y listo para ser usado por los usuarios del laboratorio / Esta en el inventario activo.'),
(6, 'Reservado', 'Apartado para un proyecto especifico o asignado temporalmente a un usuario o grupo.'),
(7, 'Prestado', 'Retirado temporalmente del laboratorio por algun usuario / Debe haber un registro de quien lo tiene y cuando se espera su devolucion.'),
(8, 'Obsoleto', 'El material ya no cumple con las especificaciones actuales y esta fuera de servicio / Puede estar pendiente de reciclaje o eliminacion.'),
(9, 'Extraviado', 'Reportado como perdido en el inventario / Puede estar en proceso de busqueda o investigacion.'),
(10, 'Baja', 'Formalmente dado de baja del inventario / Esto puede incluir materiales vendidos, reciclados o desechados.'),
(11, 'En mantenimiento preventivo', 'Esta siendo revisado para garantizar su funcionamiento continuo / No esta disponible temporalmente.'),
(12, 'En evaluacion', 'Nuevo equipo que esta siendo probado antes de su uso regular / Puede incluir configuraciones iniciales o capacitacion sobre su uso.');

 INSERT INTO `grupo` (`nombreGrupo`, `cantidadAlumnos`) VALUES
('1dsm1', 0), ('2dsm1', 0), ('3dsm1', 0),
('1dsm2', 0), ('2dsm2', 0), ('3dsm2', 0),
('1dsm3', 0), ('2dsm3', 0), ('3dsm3', 0),
('2dsm4', 0), ('3dsm4', 0), ('3dsm4', 0),
('1dsm5', 0), ('2dsm5', 0), ('3dsm5', 0),
('1dsm6', 0), ('2dsm6', 0), ('3dsm6', 0),
('1idg7', 0), ('2idg7', 0), ('3idg7', 0),
('1idg8', 0), ('2idg8', 0), ('3idg8', 0),
('1idg9', 0), ('2idg9', 0), ('3idg9', 0),
('1idg10', 0), ('2idg10', 0), ('3idg10', 0),
('NA', 0);

INSERT INTO `usuario` (
    `correo`, `nombreCompleto`,`telefono`,`contrasena`,`numeroControlUsuario`,
    `id_tipousuario`,`id_equipo`) 
VALUES  ('321@gmail.com', 'Damian Reyes', '8331098479','321',121119,3,1);

/*ALTER TABLE `tiporeporte` MODIFY `nombreTipoReporte` varchar(16);*/
COMMIT;