function cargarPagina(url) {
  fetch(url)
    .then(response => response.text())
    .then(html => {
      document.getElementById('contenido').innerHTML = html;

      // Activar los botones de evidencia
        activarBotonesEvidencia();

      // ESPERA a que el contenido esté en el DOM
      const form = document.getElementById('formHallazgo');
      if (!form) {
        console.warn('No se encontró #formHallazgo después de cargar el HTML');
        return;
      }

      // listener AQUÍ, después de insertar el formulario PARA REPUESTAS 
      let mensajes = document.getElementById('mensajes');
      if (!mensajes) {
        mensajes = document.createElement('div');
        mensajes.id = 'mensajes';
        form.parentNode.insertBefore(mensajes, form);
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        console.log('Submit interceptado por JS');

        mensajes.innerHTML = ''; // Limpia mensajes antiguos

        const formData = new FormData(form);
        fetch('hallazgos/guardar_hallazgo.php', {
          method: 'POST',
          body: formData
        })
          .then(res => res.json())
          .then(data => {
            console.log('Respuesta JSON:', data);
            if (data.exito) {
              mensajes.innerHTML = `<p style="color: green;">${data.mensaje}</p>`;
              form.reset();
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
          .catch(error => {
            console.error('Fetch error:', error);
            mensajes.innerHTML = '<p style="color: red;">Error de comunicación.</p>';
          });
      });
    })
    .catch(err => console.error('Error cargando la página', err));
}

    function mostrarAviso() {
        let aviso = document.getElementById("aviso-login");
        aviso.style.display = "block";

        // Ocultar después de 3 segundos
        setTimeout(() => {
        aviso.style.display = "none";
        }, 3000);
    }


function activarBotonesEvidencia() {
  const botones = document.querySelectorAll('.btn-evidencia');
  botones.forEach(btn => {
    btn.addEventListener('click', function () {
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

