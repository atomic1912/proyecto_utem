SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Indices

ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre_categoria` (`nombre_categoria`);

ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_ubicacion` (`id_ubicacion`),
  ADD KEY `id_estado` (`id_estado`);

ALTER TABLE `detalles_productos`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_producto` (`id_producto`); /* llave de  */


ALTER TABLE `estados`
  ADD PRIMARY KEY (`id_estado`),
  ADD UNIQUE KEY `nombre_estado` (`nombre_estado`);


ALTER TABLE `imagenesproductos`
  ADD PRIMARY KEY (`id_imagen`);


ALTER TABLE `ubicaciones`
  ADD PRIMARY KEY (`id_ubicacion`),
  ADD UNIQUE KEY `nombre_ubicacion` (`nombreUbicacion`);

-- nuevo

ALTER TABLE `usuario`
  ADD PRIMARY KEY (`correo`),
  ADD KEY `numeroControlUsuario` (`numeroControlUsuario`),
  ADD KEY `id_tipousuario` (`id_tipousuario`);

ALTER TABLE `tipousuario`
  ADD PRIMARY KEY (`id_tipousuario`);

ALTER TABLE `alumno`
  ADD PRIMARY KEY (`numeroControlAlumno`);

ALTER TABLE `maestro`
  ADD PRIMARY KEY (`numeroControlMaestro`);

ALTER TABLE `reporte`
  ADD PRIMARY KEY (`folio`),
  ADD KEY `id_ubicacion` (`id_ubicacion`),
  ADD KEY `numeroControlUsuario` (`numeroControlUsuario`),
  ADD KEY `tipoReporte` (`tipoReporte`),
  ADD KEY `estadoReporte` (`estadoReporte`);

ALTER TABLE `horasautorizadas`
  ADD PRIMARY KEY (`id_HorasAutorizadas`);

ALTER TABLE `horario`
  ADD PRIMARY KEY (`id_Horario`),
  ADD KEY `numeroControlUsuario` (`numeroControlUsuario`),
  ADD KEY `id_Materia` (`id_Materia`);

ALTER TABLE `grupo`
  ADD PRIMARY KEY (`id_grupo`);
  
ALTER TABLE `equipo`
  ADD PRIMARY KEY (`id_equipo`);

ALTER TABLE `materia`
  ADD PRIMARY KEY (`id_Materia`);

ALTER TABLE `observaciones`
  ADD PRIMARY KEY (`id_observacion`);


-- AUTO_INCREMENT


ALTER TABLE `detalles_productos`
  MODIFY `id_detalle` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `alumno`
  MODIFY `numeroControlAlumno` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `maestro`
  MODIFY `numeroControlMaestro` INT NOT NULL AUTO_INCREMENT;


ALTER TABLE `imagenesproductos`
  MODIFY `id_imagen` INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;


ALTER TABLE `productos`
  MODIFY `id_producto` INT UNSIGNED NOT NULL AUTO_INCREMENT;


ALTER TABLE `reporte`
  MODIFY `folio` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `materia`
  MODIFY `id_Materia` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `horasautorizadas`
  MODIFY `id_HorasAutorizadas` INT UNSIGNED NOT NULL AUTO_INCREMENT;


ALTER TABLE `horario`
  MODIFY `id_Horario` INT UNSIGNED NOT NULL AUTO_INCREMENT;


ALTER TABLE `grupo`
  MODIFY `id_grupo` INT UNSIGNED NOT NULL AUTO_INCREMENT;


ALTER TABLE `equipo`
  MODIFY `id_equipo` INT UNSIGNED NOT NULL AUTO_INCREMENT;



-- codiciones

ALTER TABLE `reporte`
  ADD CONSTRAINT `reporte_ibfk_1` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicaciones` (`id_ubicacion`),
  ADD CONSTRAINT `reporte_ibfk_2` FOREIGN KEY (`numeroControlUsuario`) REFERENCES `usuario` (`numeroControlUsuario`) ON DELETE CASCADE ON UPDATE CASCADE;


ALTER TABLE `detalles_productos`
  ADD CONSTRAINT `detalles_productos_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;


ALTER TABLE `productos` 
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicaciones` (`id_ubicacion`),
  ADD CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`id_estado`) REFERENCES `estados` (`id_estado`);


ALTER TABLE `horario`
  ADD CONSTRAINT `horario_ibfk_1` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicaciones` (`id_ubicacion`),
  ADD CONSTRAINT `horario_ibfk_2` FOREIGN KEY (`id_grupo`) REFERENCES `grupo` (`id_grupo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `horario_ibfk_5` FOREIGN KEY (`numeroControlUsuario`) REFERENCES `usuario` (`numeroControlUsuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `horario_ibfk_6` FOREIGN KEY (`id_Materia`) REFERENCES `materia` (`id_Materia`) ON DELETE CASCADE ON UPDATE CASCADE;


ALTER TABLE `observaciones`
  ADD CONSTRAINT `observaciones_ibfk_1`FOREIGN KEY (`id_producto`) REFERENCES `productos`(`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;


/*Final*/
COMMIT;

/* Las tablas que se borraran si se borra el padre en cascada van aqui*/