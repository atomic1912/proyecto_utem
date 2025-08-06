



function showHide(array1, array2){
    if(array2.length != 0)[
        array2.forEach(element => {
            element.classList.add("d-none");
        })
    ] 
    if(array1.length != 0)[
        array1.forEach(element => {
            element.classList.remove("d-none");
        })
    ]
}

function selectPestaña(boton, seccion, allBotones, allSecciones) {
    // Ocultar todas las secciones
    allSecciones.forEach(pes => pes.classList.add("d-none"));

    // Quitar el borde de todos los botones
    allBotones.forEach(btn => btn.classList.remove("border-black"));

    // Mostrar la sección seleccionada y activar el botón
    seccion.classList.remove("d-none");
    boton.classList.add("border-black");
}
