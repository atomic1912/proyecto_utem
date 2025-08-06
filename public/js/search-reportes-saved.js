

const fechaActual = new Date();
const dia = fechaActual.getDate();
const mes = fechaActual.getMonth() + 1;
const año = fechaActual.getFullYear();

const search_input = document.getElementById('search-input');
const tabla_reportes = document.querySelector('.tabla-reportes');
        
const urfiltro_estado_input = document.querySelector('input[name="radios-ur"]:checked').value;
const urfiltro_radio_input = document.getElementById("ureportes-dropdown");
const urfiltro_drop_input = document.getElementById("ureportes-dropdown");
const urfiltro_text = urfiltro_drop_input.options[urfiltro_drop_input.selectedIndex].text;

function searchTable(search_input, tabla){
    const texto = search_input.value.toLowerCase();
    let total = 0;

    // Recorremos todas las filas con contenido de la tabla
    for (let i = 1; i < tabla.rows.length; i++) {
        // Si el td tiene la clase "noSearch" no se busca en su cntenido
        if (tabla.rows[i].classList.contains("noSearch")) {
            continue;
        }

        let found = false;
        const cellsOfRow = tabla.rows[i].getElementsByTagName('td');
        
        // Recorremos todas las celdas
        for (let j = 0; j < cellsOfRow.length && !found; j++) {
            const compareWith = cellsOfRow[j].innerHTML.toLowerCase();
            // Buscamos el textoo en el contenido de la celda
            if (texto.length == 0 || compareWith.indexOf(texto) > -1) {
                found = true;
                total++;
            }
            
        }

        if (found) {
            tabla.rows[i].style.display = '';
        } else {
            // si no ha encontrado ninguna coincidencia, esconde la
            // fila de la tabla
            tabla.rows[i].style.display = 'none';
        }
    }

    // mostramos las coincidencias
    const lastTR=tabla.rows[tabla.rows.length-1];
    const td=lastTR.querySelector("td");
    lastTR.classList.remove("d-none", "red");

    if (texto == "") {
        lastTR.classList.add("d-none");
    } else if (total) {
        td.innerHTML="Se ha encontrado "+total+" coincidencia"+((total>1)?"s":"");
    } else {
        lastTR.classList.add("red");
        td.innerHTML="No se han encontrado coincidencias";
    }
}

function filtrarfecha(input, inputype, tabla){

    var input_text;
    switch(inputype){
        case 'dropdown':
            input_text = input.options[urfiltro_drop_input.selectedIndex].text.toLowerCase();
        break;
        case  'textfield':
            input_text = input.toLowerCase();
        break;
        default:
            break;
    }
    let condicion = false;
    const columnaFecha = 1;
    let total = 0; //no la uso en esta func
    

    for (let i = 1; i < tabla.rows.length; i++) {
        // Si el td tiene la clase "noSearch" no se busca en su cntenido
        if (tabla.rows[i].classList.contains("noSearch")) {
            continue;
        }

        let found = false;
        cellOfRow = tabla.rows[i].getElementsByTagName('td');
        const fecha_celda = cellOfRow[columnaFecha].innerHTML;

        switch(input_text){
            case 'hasta ahora':
                input_text = "";
            break;
            case 'este mes':
                condicion =  parseInt(fecha_celda.substring(5,7)) == mes ? true : false;
            break;
            case 'mes anterior':
                condicion =  parseInt(fecha_celda.substring(5,7)) == mes-1 ? true : false;
            break;
            case 'hace 2 meses':
                condicion = parseInt(fecha_celda.substring(5,7)) == mes-2 ? true : false;
            break;            
            case 'mas de 2 meses':
                condicion = parseInt(fecha_celda.substring(5,7)) < mes-2 ? true : false;
            break;
            default:
                const monthYear = fecha_celda.substring(2,4) + '-' + fecha_celda.substring(5,7);
                condicion = monthYear.indexOf(input_text) > -1 ? true : false;
                console.log(monthYear);
            break;
        }
        //ejemplo 2025-07-10 12:52:46
        // Buscamos el textoo en el contenido de la celda
        if (input_text.length == 0 || condicion) {
            found = true;
            total++;
        }


        if (found) {
            tabla.rows[i].style.display = '';
        } else {
            // si no ha encontrado ninguna coincidencia, esconde la
            // fila de la tabla
            tabla.rows[i].style.display = 'none';
        }
    }

}

function filtrarEstado(){

}

search_input.addEventListener('input', function(){ searchTable(search_input, tabla_reportes); });
urfiltro_drop_input.addEventListener('change', function(){ filtrarfecha(urfiltro_drop_input,'dropdown',tabla_reportes); });
