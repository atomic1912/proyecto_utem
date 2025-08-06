

// elementos del html historial y 
const wglobal = document.getElementById("wglobal");

secciones = [
    wglobal,
]

const bglobal = document.getElementById("btnglobal");

botones = [
    bglobal,
]

selectPestaña(bglobal, wglobal, botones, secciones); 

if(bglobal){bglobal.addEventListener("click", function () { selectPestaña(bglobal, wglobal, botones, secciones); });}

