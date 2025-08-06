
const prod_file = document.querySelector('.input-file-jx');

const nodat = document.querySelector(".no-data");

const tabla_prod = document.querySelector(".tabla-inv");
const orden = document.querySelector(".f-prod-orden");
const btnenviar1 = document.querySelector(".enviar-data1");
const btnenviar2 = document.querySelector(".enviar-data2");


const productosform = document.getElementById("form-productos");


function readfile(event){
  const file = event.target.files[0];
  if (!file) return;

  const fileName = file.name.toLowerCase();
  const reader = new FileReader();

  if (fileName.endsWith('.json')) {
    // Leer JSON
    reader.onload = function (e) {
      try {
        const json = JSON.parse(e.target.result);

        renderTable(Array.isArray(json) ? json : [json]);
      } catch (err) {
        alert('Error al parsear JSON');
      }
    };
    reader.readAsText(file);
  } else if (fileName.endsWith('.xlsx') || fileName.endsWith('.xls')) {
    // Leer Excel
    reader.onload = function (e) {
      const data = new Uint8Array(e.target.result);
      const workbook = XLSX.read(data, { type: 'array' });
      const sheetName = workbook.SheetNames[0];
      const sheet = workbook.Sheets[sheetName];
      const json = XLSX.utils.sheet_to_json(sheet);

      renderTable(json);
    };
    reader.readAsArrayBuffer(file);
  } else {
    alert('Tipo de archivo no compatible');
  }
    
}

function renderTable(data) {

  if (data.length === 0) {
    nodat.classList.remove('d-none');
    return;
  }

  // Si quieres mostrar solo la primera tabla_centro del archivo
  const firstRow = data[0];
  const headers = Object.keys(firstRow);
  
  //const thead = tabla_prod.insertRow(-1);
  const tr = tabla_prod.insertRow(2);
  headers.forEach(header => {
    const td = document.createElement('td');
    td.textContent = header;
    td.classList.add('ps-3');
    tr.appendChild(td);
  });

  data.forEach(obj => {
    const fila = tabla_prod.insertRow(3);
      headers.forEach(header => {
        const celda = document.createElement('td');
        celda.textContent = obj[header];
        celda.classList.add('ps-3');
        fila.appendChild(celda);
    });
  });

  showHide([btnenviar1, btnenviar2], []);

}

function submitRow(tabla, form) {
  const datos = [];

  for (let i = 3; i < tabla.rows.length - 1; i++) {
    const rowData = {};
    const celdas = tabla.rows[i].cells.length;

    for (let j = 0; j < celdas; j++) {
      const keyName = tabla.rows[2].cells[j].textContent.trim();
      const celda = tabla.rows[i].cells[j].textContent.trim();
      rowData[keyName] = celda;
    }

    datos.push(rowData);
  }

  // Borramos inputs anteriores si ya había
  const inputExistente = form.querySelector('input[name="datos_json"]');
  if (inputExistente) {
    inputExistente.remove();
  }

  // Creamos el input JSON
  const inputJson = document.createElement('input');
  inputJson.type = 'hidden';
  inputJson.name = 'datos_json';
  inputJson.value = JSON.stringify(datos);

  form.appendChild(inputJson);

  // Enviamos el formulario
  form.submit();
}


prod_file.addEventListener('change', function (event) { readfile(event); });

btnenviar1.addEventListener('click', function () { submitRow(tabla_prod, productosform); });
btnenviar2.addEventListener('click', function () { submitRow(tabla_prod, productosform); });
