
const fechaActual = new Date();
const dia = fechaActual.getDate();
const mes = fechaActual.getMonth() + 1;
const año = fechaActual.getFullYear();

function marcada(row){
    let tiene = false;
    row.classList.contains('search-active') ? tiene = true : null;  
    row.classList.contains('dropdown-active') ? tiene = true : null;
    row.classList.contains('textfield-active') ? tiene = true : null; 
    row.classList.contains('estado-active') ? tiene = true : null; 
    return tiene;
}

function searchTable(input, tabla){
    const texto = input.value.toLowerCase();
    let total = 0;
    console.log('1');
    console.log('? ' + tabla.rows.length);
    // Recorremos todas las filas con contenido de la tabla
    for (let i = 1; i < tabla.rows.length; i++) {
        // Si el td tiene la clase "noSearch" no se busca en su cntenido
        if (tabla.rows[i].classList.contains("noSearch")) {
            continue;
        }
        
        let found = false;
        const celdas = tabla.rows[i].getElementsByTagName('td');

        // Recorremos todas las celdas
        for (let j = 0; j < celdas.length && !found; j++) {
            const compareWith = celdas[j].innerHTML.toLowerCase();
            // Buscamos el textoo en el contenido de la celda
            if (texto.length == 0 || compareWith.indexOf(texto) > -1) {
                found = true;
                console.log('found');
                total++;
            }
            
        }

        //si lo ecuentra lo muestra sino lo remueve
        if (found) { 
            tabla.rows[i].classList.remove('search-active');
            !marcada(tabla.rows[i]) ? tabla.rows[i].style.display = '' : null;              
        } else  {
            tabla.rows[i].style.display = 'none';
            tabla.rows[i].classList.add('search-active');
        } 
    }

/*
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
    }*/
}

function filtrarfecha(input, inputype, columnaFecha, tabla){

    var input_text;
    switch(inputype){
        case 'dropdown':
            input_text = input.options[input.selectedIndex].text.toLowerCase();
        break;
        case  'textfield':
            input_text = input.value.toLowerCase();
        break;
        default:
            break;
    }
    let condicion = false;
    let total = 0; //no la uso en esta func
    

    for (let i = 1; i < tabla.rows.length; i++) {
        // Si el td tiene la clase "noSearch" no se busca en su cntenido
        if (tabla.rows[i].classList.contains("noSearch")) {
            continue;
        }

        let found = false;
        //obtiene celdas de la fila
        celdas = tabla.rows[i].getElementsByTagName('td');
        //obtiene la celda de la fecha        

        const fecha_celda = celdas[columnaFecha].innerHTML.toLowerCase();


        //dependiendo si es por input textfield o input select
        switch(input_text){
            case 'hasta ahora':
                condicion = true;
                break; 
            case 'este mes':
                condicion =  parseInt(fecha_celda.substring(3,5)) == parseInt(mes) ? true : false;
                break;
            case 'mes anterior':
                condicion =  parseInt(fecha_celda.substring(3,5)) == parseInt(mes)-1 ? true : false;
            break;
            case 'hace 2 meses':
                condicion = parseInt(fecha_celda.substring(3,5)) == parseInt(mes)-2 ? true : false;
            break;            
            case 'mas de 2 meses':
                condicion = parseInt(fecha_celda.substring(3,5)) < parseInt(mes)-2 ? true : false;
            break;
            default:
                // si es por textfield -> ejemplo 05-25, 07-25, 5-25
                const monthYear = fecha_celda.substring(3, 5)+'-'+fecha_celda.substring(8, 10);
                condicion = monthYear.indexOf(input_text) > -1 ? true : false;
                console.log(input_text);
            break;
        }

        
        //ejemplo 2025-07-10 12:52:46
        // Buscamos el textoo en el contenido de la celda
        if (input_text.length == 0 || condicion) {
            found = true;
            total++;
        }

        if (found ) { 
            tabla.rows[i].classList.remove(inputype + '-active');
            !marcada(tabla.rows[i]) ? tabla.rows[i].style.display = '':null;
        } else  {
            // si no ha encontrado ninguna coincidencia, esconde la
            // fila de la tabla
            tabla.rows[i].classList.add(inputype + '-active');
            tabla.rows[i].style.display = 'none';
        }
    }

}

function filtrarPorEstado(input, columnaEstado, tabla){
    const texto = input.value;

    let total = 0;
    // Reco>rremos todas las filas con contenido de la tabla
    for (let i = 1; i < tabla.rows.length; i++) {
        // Si el td tiene la clase "noSearch" no se busca en su cntenido
        if (tabla.rows[i].classList.contains("noSearch")) {
            continue;
        }
        
        let found = false;

        const celdas = tabla.rows[i].getElementsByTagName('td');
        
        // Recorremos todas las celdas
 
        const celdaEstado = celdas[columnaEstado].innerHTML.toLowerCase();

        // Buscamos el textoo en el contenido de la celda
        if (texto.length == 0 || texto == 'todos' || celdaEstado == texto) {
            found = true;
            total++;
        }

        //si lo ecuentra lo muestra sino lo remueve
        if (found) { 
            tabla.rows[i].classList.remove('estado-active');
            !marcada(tabla.rows[i]) ? tabla.rows[i].style.display = '':null;            
        } else  {
            tabla.rows[i].style.display = 'none';
            tabla.rows[i].classList.add('estado-active');
        } 
    }
}

