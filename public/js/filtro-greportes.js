



const global_search = document.getElementById('grsearch-input');
const tabla_global = document.querySelector('.tabla-greportes');
        
const globalrep_radio = document.getElementsByName('radios-gr');
const gmes_seach_input = document.getElementById("greportes-mesInput");


if(global_search){
    global_search.addEventListener('input', function(){ searchTable(global_search, tabla_global); });
    gmes_seach_input.addEventListener('input', function(){ filtrarfecha(gmes_seach_input,'textfield', 2, tabla_global); });

    globalrep_radio[0].addEventListener('click', function(){ filtrarPorEstado(globalrep_radio[0], 4, tabla_global); } );
    globalrep_radio[1].addEventListener('click', function(){ filtrarPorEstado(globalrep_radio[1], 4, tabla_global); } );
    globalrep_radio[2].addEventListener('click', function(){ filtrarPorEstado(globalrep_radio[2], 4, tabla_global); } );
}
