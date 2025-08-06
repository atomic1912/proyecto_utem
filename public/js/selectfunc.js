


function selectPestaña(boton, seccion, allBotones, allSecciones) {
    // Ocultar todas las secciones
    allSecciones.forEach(pes => pes.classList.add("d-none"));
    console.log("1");
    // Quitar el borde de todos los botones
    allBotones.forEach(btn => btn.classList.remove("border-black"));
    console.log("2");

    // Mostrar la sección seleccionada y activar el botón
    seccion.classList.remove("d-none");
    boton.classList.add("border-black");
    console.log("3");
}
