
<section class="seccion-contacto">
  <div class="container">

    <div class="text-center mb-5">
      <h1 class="fw-bold">Contáctanos</h1>

      <p class="text-muted">
        Estamos disponibles para atender tus dudas, solicitudes o cotizaciones.
      </p>
    </div>

    <div class="card contact-card">
      <div class="row g-0">

        <!-- INFORMACIÓN -->

        <div class="col-lg-4">
          <div class="contact-info">

            <h2 class="mb-3">Información de contacto</h2>

            <p class="mb-4">
              Escríbenos o visítanos. Con gusto atenderemos tu solicitud.
            </p>

            <div class="dato-contacto">
              <strong>Teléfono</strong>
              <span>55 1234 5678</span>
            </div>

            <div class="dato-contacto">
              <strong>Correo electrónico</strong>
              <span>contacto@miempresa.com</span>
            </div>

            <div class="dato-contacto">
              <strong>Dirección</strong>
              <span>
                Av. Principal #123<br>
                Estado de México, México
              </span>
            </div>

            <div class="dato-contacto">
              <strong>Horario</strong>
              <span>
                Lunes a viernes<br>
                9:00 AM - 6:00 PM
              </span>
            </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           </div>
                                                                                                 </div>

        <!-- FORMULARIO -->


                <div class="col-lg-8 cont-1-3">
                    <div class="login d-flex align-items-center py-5">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-9 col-lg-8 mx-auto">
                                    <h3 class="login-heading mb-4 text-center tiitle-quejas">Quejas y Sugerencias</h3>
                                    <form class="row g-3" id="FormularioQS" enctype="multipart/form-data">
                                        <div class="col-md-6">
                                            <label for="NombreFormQS"
                                                class="form-label tiitle-description">Nombre</label>
                                            <input type="text" class="form-control" name="NombreFormQS"
                                                id="NombreFormQS" placeholder="Coloca tu nombre" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ApellidoFormQS"
                                                class="form-label tiitle-description">Apellido</label>
                                            <input type="text" class="form-control" name="ApellidoFormQS"
                                                id="ApellidoFormQS" placeholder="Coloca tu apellido" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="EmailFormQS" class="form-label tiitle-description">Email</label>
                                            <input type="email" class="form-control" name="EmailFormQS" id="EmailFormQS"
                                                placeholder="Coloca tu correo" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="DireccionFormQS"
                                                class="form-label tiitle-description">Direccion</label>
                                            <input type="text" class="form-control" name="DireccionFormQS"
                                                id="DireccionFormQS" placeholder="Opcional">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="TelFormQS"
                                                class="form-label tiitle-description">Teléfono</label>
                                            <input type="tel" class="form-control" name="TelFormQS" id="TelFormQS"
                                                placeholder="Opcional">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="EmpresaFormQS"
                                                class="form-label tiitle-description">Empresa</label>
                                            <input type="text" class="form-control" name="EmpresaFormQS"
                                                id="EmpresaFormQS" placeholder="Opcional">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="TipoFormQS" class="form-label tiitle-description">Tipo de
                                                mensaje</label>
                                            <select class="form-select" name="TipoFormQS" id="TipoFormQS" required>
                                                <option value="" selected disabled>Selecciona el tipo de mensaje
                                                </option>
                                                <option value="Queja" class="text-black">Queja</option>
                                                <option value="Sugerencia" class="text-black">Sugerencia</option>
                                                <option value="Agradecimiento" class="text-black">Agradecimiento
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="MensajeFormQS" class="form-label tiitle-description">Coloca tu
                                                mensaje aqui</label>
                                            <textarea type="text" class="form-control" name="MensajeFormQS"
                                                id="MensajeFormQS" rows="4" required></textarea>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="FileFormQS"
                                                class="form-label tiitle-description">Adjuntar</label>
                                            <label for="FileFormQS" class="custom-file-upload">. . .</label>
                                            <input type="file" class="form-control" name="FileFormQS" id="FileFormQS">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="gridCheck"
                                                    id="gridCheck">
                                                <label class="form-check-label text-black" for="gridCheck">
                                                    ¿Te gustaría suscribirte gratis para recibir ofertas, noticias,
                                                    promociones, recetas y mucho más?
                                                </label>
                                            </div>
                                        </div>
                                    </form>


                                    <div class="row g-3">
                                        <div class="col-md-12" style="margin-top: 40px;">
                                            <button class="btn btn-primary" name="BotonEnviarQS"
                                                id="BotonEnviarQS">Enviar</button>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




       <!--  <div class="col-lg-8">
          <div class="p-4 p-md-5">

            <h3 class="fw-bold mb-4">
              Envíanos un mensaje
            </h3>

            <form id="formContacto">

              <div class="row g-3">

                <div class="col-md-6">
                  <label for="nombre" class="form-label">
                    Nombre *
                  </label>

                  <input
                    type="text"
                    class="form-control"
                    id="nombre"
                    name="nombre"
                    required
                  >
                </div>

                <div class="col-md-6">
                  <label for="empresa" class="form-label">
                    Empresa
                  </label>

                  <input
                    type="text"
                    class="form-control"
                    id="empresa"
                    name="empresa"
                  >
                </div>

                <div class="col-md-6">
                  <label for="correo" class="form-label">
                    Correo electrónico *
                  </label>

                  <input
                    type="email"
                    class="form-control"
                    id="correo"
                    name="correo"
                    required
                  >
                </div>

                <div class="col-md-6">
                  <label for="telefono" class="form-label">
                    Teléfono
                  </label>

                  <input
                    type="tel"
                    class="form-control"
                    id="telefono"
                    name="telefono"
                  >
                </div>

                <div class="col-md-12">
                  <label for="asunto" class="form-label">
                    Asunto
                  </label>

                  <select
                    class="form-select"
                    id="asunto"
                    name="asunto"
                  >
                    <option value="">Seleccione...</option>
                    <option value="cotizacion">Solicitar cotización</option>
                    <option value="informacion">Solicitar información</option>
                    <option value="soporte">Soporte</option>
                    <option value="otro">Otro</option>
                  </select>
                </div>

                <div class="col-md-12">
                  <label for="mensaje" class="form-label">
                    Mensaje *
                  </label>

                  <textarea
                    class="form-control"
                    id="mensaje"
                    name="mensaje"
                    required
                  ></textarea>
                </div>

                <div class="col-12">
                  <button
                    type="submit"
                    class="btn btn-primary btn-contacto"
                  >
                    Enviar mensaje
                  </button>
                </div>

              </div>

            </form>

          </div>
        </div> -->

      </div>
    </div>

    <!-- MAPA -->

    <div class="mt-5">

      <div class="mb-3">
        <h3 class="fw-bold">
          Nuestra ubicación
        </h3>

        <p class="text-muted">
          Encuéntranos fácilmente en Google Maps.
        </p>
      </div>

      <div id="map"></div>

    </div>

  </div>
</section>


<!-- Bootstrap JS -->
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

  async function initMap() {

    // Cambia estas coordenadas por las de tu negocio
    const ubicacion = {
      lat: 19.432608,
      lng: -99.133209
    };

    // Cargar las librerías de Google Maps
    const { Map } =
      await google.maps.importLibrary("maps");

    const { AdvancedMarkerElement } =
      await google.maps.importLibrary("marker");


    // Crear mapa
    const mapa = new Map(
      document.getElementById("map"),
      {
        center: ubicacion,
        zoom: 16,

        // Para pruebas
        mapId: "DEMO_MAP_ID",

        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true
      }
    );


    // Crear marcador
    const marcador = new AdvancedMarkerElement({
      map: mapa,
      position: ubicacion,
      title: "Mi Empresa"
    });

  }


  // FORMULARIO

  document
    .getElementById("formContacto")
    .addEventListener("submit", function(event) {

      event.preventDefault();

      const nombre =
        document.getElementById("nombre").value;

      alert(
        "Gracias " +
        nombre +
        ", hemos recibido tu mensaje."
      );

      this.reset();

    });

</script>


<!-- GOOGLE MAPS API -->

<script
  async
  src="https://maps.googleapis.com/maps/api/js?key=TU_API_KEY&loading=async&callback=initMap">
</script>