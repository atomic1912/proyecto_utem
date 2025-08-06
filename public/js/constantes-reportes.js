// componentes
const pselect = document.getElementById("seleccion-reporte");
const backpselect = document.getElementById("btn1regresar");
const backpselect2 = document.getElementById("btn2regresar");

const btnRDispositivos = document.getElementById("btn1di");
const btnRDanos = document.getElementById("btn2da");
const reporteDisp = document.getElementById("rDispositivos");
const reporteDa = document.getElementById("rDanos");

// interfaz
const wcrear = document.getElementById("wcrear");
const wreportes = document.getElementById("wreportes");
const wobservaciones = document.getElementById("wobservaciones");
const wfechas = document.getElementById("wfechas");
const winv = document.getElementById("winventario");

//botones nav
const breportes = document.getElementById("btnreportes");
const bcrear = document.getElementById("btncrear");
const bobservaciones = document.getElementById("btnobservaciones");
const bfechas = document.getElementById("btnfechas");
const binv = document.getElementById("btninventario");

//botones internos

const btnsubmit1 = document.getElementById("btnsubmit1"); //optimizar?
const btnsubmit2 = document.getElementById("btnsubmit2"); //optimizar?


// elementos del html historial y 
secciones = [
    wcrear,
    wreportes,
    wobservaciones,
    winv,
]

botones = [
    breportes,
    bcrear,
    bobservaciones, 
    bfechas,
    binv ,
]


//funcion de botones
bcrear.addEventListener("click", function () { selectPestaña(bcrear, wcrear, botones, secciones); });
breportes.addEventListener("click", function () { selectPestaña(breportes, wreportes, botones, secciones); });
bobservaciones.addEventListener("click", function () { selectPestaña(bobservaciones, wobservaciones, botones, secciones); });
binv.addEventListener("click", function () { selectPestaña(binv, winv, botones, secciones);  });

//seleccion de seccion al entrar a la pestaña reportes
selectPestaña(binv, winv, botones, secciones); 


//accion del boton del modal
btnaceptar.addEventListener("click", function() {
    btnclose.click();

    if(!reporteDisp.classList.contains("d-none")){
        setTimeout(function() { btnsubmit1.click(); }, 350);
    }else{
        setTimeout(function() { btnsubmit2.click(); }, 350);
    }
}); 
  

btnRDispositivos.addEventListener("click", function() { showHide([reporteDisp],[pselect]) });
btnRDanos.addEventListener("click", function() { showHide([reporteDa],[pselect]) });

backpselect.addEventListener("click", function() { showHide([pselect],[reporteDa, reporteDisp]) });
backpselect2.addEventListener("click", function() { showHide([pselect],[reporteDa, reporteDisp]) });



//-------------tabla reportes

const search_input = document.getElementById('search-input');
const tabla_reportes = document.querySelector('.tabla-reportes');
        
const urfiltro_radio_input = document.getElementsByName('radios-ur');
const urfiltro_drop_input = document.getElementById("ureportes-dropdown");

search_input.addEventListener('input', function(){ searchTable(search_input, tabla_reportes); });
urfiltro_drop_input.addEventListener('change', function(){ filtrarfecha(urfiltro_drop_input,'dropdown', fechaColr, tabla_reportes); });

urfiltro_radio_input[0].addEventListener('click', function(){ filtrarPorEstado(urfiltro_radio_input[0], estadoColr, tabla_reportes); } );
urfiltro_radio_input[1].addEventListener('click', function(){ filtrarPorEstado(urfiltro_radio_input[1], estadoColr, tabla_reportes); } );
urfiltro_radio_input[2].addEventListener('click', function(){ filtrarPorEstado(urfiltro_radio_input[2], estadoColr, tabla_reportes); } );

//--------------tabla Inventario

const search_input_inv = document.getElementById('search-inv');
const tabla_inventario = document.querySelector('.tabla-inv');

search_input_inv.addEventListener('input', function(){ searchTable(search_input_inv, tabla_inventario); });