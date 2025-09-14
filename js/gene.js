function cargarPagina(url) {
  fetch(url)
    .then(response => response.text())
    .then(html => {
      const contenido = document.getElementById('contenido');
      contenido.innerHTML = html;

      // Activar botones de evidencia
      activarBotonesEvidencia();

      // --- NUEVO HALLAZGO ---
      const formNuevo = document.getElementById('formHallazgo');
      if (formNuevo) {
        let mensajes = document.getElementById('mensajes');
        if (!mensajes) {
          mensajes = document.createElement('div');
          mensajes.id = 'mensajes';
          formNuevo.parentNode.insertBefore(mensajes, formNuevo);
        }

        formNuevo.addEventListener('submit', function(e) {
          e.preventDefault();
          mensajes.innerHTML = '';

          const formData = new FormData(formNuevo);

          fetch('hallazgos/guardar_hallazgo.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json())
          .then(data => {
            if (data.exito) {
              mensajes.innerHTML = `<p style="color: green;">${data.mensaje}</p>`;
              formNuevo.reset();
            } else if (data.errores) {
              data.errores.forEach(err => {
                const p = document.createElement('p');
                p.style.color = 'red';
                p.textContent = err;
                mensajes.appendChild(p);
              });
            } else {
              mensajes.innerHTML = '<p style="color: red;">Error desconocido.</p>';
            }
          })
          .catch(err => {
            console.error('Error fetch nuevo hallazgo:', err);
            mensajes.innerHTML = '<p style="color: red;">Error de comunicación.</p>';
          });
        });
      }

      // --- ACTUALIZAR HALLAZGO ---
      const formActualizar = document.getElementById('formActualizarHallazgo');
      if (formActualizar) {
        let mensajes = document.getElementById('mensajesActualizar');
        if (!mensajes) {
          mensajes = document.createElement('div');
          mensajes.id = 'mensajesActualizar';
          formActualizar.parentNode.insertBefore(mensajes, formActualizar);
        }

        formActualizar.addEventListener('submit', function(e) {
          e.preventDefault();
          mensajes.innerHTML = '';

          const formData = new FormData(formActualizar);

          fetch('hallazgos/actualizar_hallazgo.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json())
          .then(data => {
            if (data.exito) {
              mensajes.innerHTML = `<p style="color: green;">${data.mensaje}</p>`;

            } else if (data.errores) {
              data.errores.forEach(err => {
                const p = document.createElement('p');
                p.style.color = 'red';
                p.textContent = err;
                mensajes.appendChild(p);
              });
            } else {
              mensajes.innerHTML = '<p style="color: red;">Error desconocido.</p>';
            }
          })
          .catch(err => {
            console.error('Error fetch actualizar hallazgo:', err);
            mensajes.innerHTML = '<p style="color: red;">Error de comunicación.</p>';
          });
        });
      }
    })
    .catch(err => console.error('Error cargando la página:', err));
}

// --- FUNCIONES AUXILIARES ---
function activarBotonesEvidencia() {
  const botones = document.querySelectorAll('.btn-evidencia');
  botones.forEach(btn => {
    btn.addEventListener('click', function() {
      const src = this.getAttribute('data-evidencia');
      abrirModal(src);
    });
  });
}

function abrirModal(imagenSrc) {
  const modal = document.getElementById("modalEvidencia");
  const modalImg = document.getElementById("modalImg");
  modal.style.display = "flex";
  modalImg.src = imagenSrc;
}

function cerrarModal(event) {
  const modal = document.getElementById("modalEvidencia");
  if (!event || event.target === modal || event.target.classList.contains('cerrar-modal')) {
    modal.style.display = "none";
    document.getElementById("modalImg").src = "";
  }
}

function mostrarAviso() {
    let aviso = document.getElementById("aviso-login");
    aviso.style.display = "block";

    // Ocultar después de 3 segundos
    setTimeout(() => {
    aviso.style.display = "none";
    }, 3000);
}

