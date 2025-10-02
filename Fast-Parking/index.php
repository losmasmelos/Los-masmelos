<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
  <meta charset="UTF-8">
  <title>Registro de Parqueadero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- jsPDF para generar PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <link rel="shortcut icon" href="media/logo2.jpg" type="image/x-icon">
</head>

<body>
  <div class="container py-5">
    <!-- Sección de inico -->
    <section class="mb-5 p-5 bg-primary rounded">
      <h1 class="text-center">Fast-Parking <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42"
          fill="currentColor" class="bi bi-car-front" viewBox="0 0 16 16">
          <path
            d="M4 9a1 1 0 1 1-2 0 1 1 0 0 1 2 0m10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM4.862 4.276 3.906 6.19a.51.51 0 0 0 .497.731c.91-.073 2.35-.17 3.597-.17s2.688.097 3.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 10.691 4H5.309a.5.5 0 0 0-.447.276" />
          <path
            d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM4.82 3a1.5 1.5 0 0 0-1.379.91l-.792 1.847a1.8 1.8 0 0 1-.853.904.8.8 0 0 0-.43.564L1.03 8.904a1.5 1.5 0 0 0-.03.294v.413c0 .796.62 1.448 1.408 1.484 1.555.07 3.786.155 5.592.155s4.037-.084 5.592-.155A1.48 1.48 0 0 0 15 9.611v-.413q0-.148-.03-.294l-.335-1.68a.8.8 0 0 0-.43-.563 1.8 1.8 0 0 1-.853-.904l-.792-1.848A1.5 1.5 0 0 0 11.18 3z" />
        </svg>
      </h1>
    </section>

   <div class="container py-2">
      <section class="mb-5 p-5 bg ">
        <h3>En esta pagina web registrarás tu vehiculo en nuestro parqueadero:</h3>
        <p><ul>
          <li>Cobraremos $3.000 pesos la hora</li>
          <li>Tu vehiculo está en un lugar seguro</li>
        </ul></p>
      </section>

      <!-- Formulario de Registro -->
       <?php
# incluir la conexión 
require_once 'coneccion.php';

if (isset($_POST['btnreg'])) {
    $insert = $conn->prepare('INSERT INTO usuario(nombre, ntelefono, dni) VALUES(?,?,?)');
    $insert->bindParam(1, $_POST['nombre']);
     $insert->bindParam(3, $_POST['ntelefono']);
    $insert->bindParam(3, $_POST['dni']);
}
?>
      <section>
        <div class="card">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">Registro de Vehículo</h3>
            <form id="registroForm">
              <!-- Datos del dueño -->
              <div class="mb-3">
                <label class="form-label">Nombre Completo</label>
                <input type="text" class="form-control" id="nombre" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Documento de Identidad</label>
                <input type="text" class="form-control" id="documento" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Número de Contacto</label>
                <input type="tel" class="form-control" id="contacto" required>
              </div>

              <!-- Datos del vehículo -->
              <div class="mb-3">
                <label class="form-label">Placa</label>
                <input type="text" class="form-control" id="placa" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Tipo de Vehículo</label>
                <select class="form-select" id="tipoVehiculo" required>
                  <option value="">Seleccione...</option>
                  <option value="Carro">Carro</option>
                  <option value="Moto">Moto</option>
                  <option value="Camioneta">Camioneta</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Hora de Entrada</label>
                <input type="datetime-local" class="form-control" id="horaEntrada" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Hora de Salida</label>
                <input type="datetime-local" class="form-control" id="horaSalida" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary" name="btnreg">Generar Factura PDF</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </div>

    <script>
      document.getElementById("registroForm").addEventListener("submit", function (e) {
        e.preventDefault();

        const nombre = document.getElementById("nombre").value;
        const documento = document.getElementById("documento").value;
        const contacto = document.getElementById("contacto").value;
        const placa = document.getElementById("placa").value;
        const tipoVehiculo = document.getElementById("tipoVehiculo").value;
        const horaEntrada = new Date(document.getElementById("horaEntrada").value);
        const horaSalida = new Date(document.getElementById("horaSalida").value);

        // Calcular tiempo total en horas
        const tiempoMs = horaSalida - horaEntrada;
        const horas = Math.max(1, Math.ceil(tiempoMs / (1000 * 60 * 60))); // redondear hacia arriba
        const valor = horas * 3000; // tarifa: 3000 por hora

        // Generar PDF con jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFontSize(16);
        doc.text("Factura Parqueadero", 70, 20);

        doc.setFontSize(12);
        doc.text(`Nombre: ${nombre}`, 20, 40);
        doc.text(`Documento: ${documento}`, 20, 50);
        doc.text(`Contacto: ${contacto}`, 20, 60);
        doc.text(`Placa: ${placa}`, 20, 70);
        doc.text(`Tipo: ${tipoVehiculo}`, 20, 80);
        doc.text(`Hora de Entrada: ${horaEntrada.toLocaleString()}`, 20, 90);
        doc.text(`Hora de Salida: ${horaSalida.toLocaleString()}`, 20, 100);
        doc.text(`Tiempo total: ${horas} hora(s)`, 20, 110);
        doc.text(`Valor a pagar: $${valor}`, 20, 120);

        doc.save(`Factura_${placa}.pdf`);
      });
    </script>
</body>

</html>