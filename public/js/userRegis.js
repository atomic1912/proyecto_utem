
// divs de inputs
  const asignacion = document.getElementById("divAsig");
  const ntrabajador = document.getElementById("divntrabajador");
  const grupo = document.getElementById("divGrupo");
  const equipo = document.getElementById("divEquipo");
//inputs especificos
  const nivel = document.getElementById("inputNivel");
  const input_asignacion = document.getElementById("inputAsig");
  const input_ntrabajador = document.getElementById("inputntrabajador");
  const input_grupo = document.getElementById("inputGrupo");
  const input_equipo = document.getElementById("inputEquipo");

  // formulario
  const formulario = document.getElementById("formularioUs");
  const btnsubmit = document.getElementById("btnsubmit");

  function restartInputs(){
      grupo.classList.add("d-none");
      asignacion.classList.add("d-none");
      ntrabajador.classList.add("d-none");
      equipo.classList.add("d-none");

      input_equipo.removeAttribute("required");
      input_grupo.removeAttribute("required");
      input_ntrabajador.removeAttribute("required");
      input_asignacion.removeAttribute("required");
  }

  function toggleInputsMaestro() {
    if (nivel.value === "Maestro") {

      restartInputs();
      ntrabajador.classList.remove("d-none");
      input_ntrabajador.setAttribute("required", "true");
      asignacion.classList.remove("d-none");
      input_asignacion.setAttribute("required", "true");

    } else if (nivel.value === "Administrador") {

      restartInputs();
      ntrabajador.classList.remove("d-none");
      input_ntrabajador.setAttribute("required", "true");

    }else{
      
      restartInputs();
      grupo.classList.remove("d-none");
      input_grupo.setAttribute("required", "true");
      equipo.classList.remove("d-none");
      input_equipo.setAttribute("required", "true");
      
    }
  }

  function enviarformulario(){ 
    btnclose.click();
    setTimeout(function() { btnsubmit.click(); }, 350);
  }


  nivel.addEventListener("change", toggleInputsMaestro); // recomendable también si es un select
  btnaceptar.addEventListener("click", enviarformulario); // recomendable también si es un select
  




  /*
  document.addEventListener("DOMContentLoaded", function () {});

  function abrirmodal(){
    modal.classList.add('show');
    modal.classList.add('d-block');
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.removeAttribute('aria-hidden');
    
  }
  function cerrarmodal(){
    modal.classList.remove('show');
    modal.classList.remove('d-block');
    modal.removeAttribute("role");
    modal.removeAttribute("aria-modal");
    modal.setAttribute('aria-hidden', 'true');

  }
  */