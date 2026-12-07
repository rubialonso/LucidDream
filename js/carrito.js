// Carrito de compras simuladas de LucidDream (los precios definitivos se calculan en PHP).
let pagoEnCurso = false;
let clavePedidoPendiente = null;

const formatoMoneda = new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN'
});

document.addEventListener('DOMContentLoaded', prepararCarrito);

function prepararCarrito() {
    const productos = document.querySelector('.contenedor-items');
    const carrito = document.querySelector('.carrito-items');
    const pagar = document.querySelector('.btn-pagar');
    if (!productos || !carrito || !pagar) return;

    productos.addEventListener('click', (evento) => {
        const boton = evento.target.closest('.boton-item');
        if (boton) {
            const tarjeta = boton.closest('.item');
            if (tarjeta) agregarAlCarrito(tarjeta);
        }
    });

    carrito.addEventListener('click', (evento) => {
        const fila = evento.target.closest('.carrito-item');
        if (!fila || pagoEnCurso) return;

        if (evento.target.closest('.btn-eliminar')) {
            fila.remove();
            clavePedidoPendiente = null;
            actualizarTotalCarrito();
            ocultarCarrito();
            return;
        }

        const campo = fila.querySelector('.carrito-item-cantidad');
        if (evento.target.closest('.sumar-cantidad')) {
            campo.value = Math.min(25, Number(campo.value) + 1);
        } else if (evento.target.closest('.restar-cantidad')) {
            campo.value = Math.max(1, Number(campo.value) - 1);
        } else {
            return;
        }

        clavePedidoPendiente = null;
        actualizarTotalCarrito();
    });

    pagar.addEventListener('click', pagarClicked);
    actualizarTotalCarrito();
}

function agregarAlCarrito(tarjeta) {
    if (pagoEnCurso) return;

    const id = Number(tarjeta.dataset.productoId);
    const titulo = tarjeta.querySelector('.titulo-item')?.textContent.trim();
    const precioTexto = tarjeta.querySelector('.precio-item')?.textContent.trim();
    const imagen = tarjeta.querySelector('.img-item')?.src;
    if (!Number.isInteger(id) || id < 1 || !titulo || !precioTexto) return;

    const contenedor = document.querySelector('.carrito-items');
    const existente = [...contenedor.querySelectorAll('.carrito-item')]
        .find((fila) => Number(fila.dataset.productoId) === id);

    if (existente) {
        const campo = existente.querySelector('.carrito-item-cantidad');
        if (Number(campo.value) >= 25) {
            mostrarMensajePedido('Máximo 25 unidades por álbum.', true);
            return;
        }
        campo.value = Number(campo.value) + 1;
    } else {
        const fila = document.createElement('div');
        fila.className = 'carrito-item';
        fila.dataset.productoId = String(id);

        // Solo HTML estático. Datos del álbum con textContent para prevenir inyección.
        fila.innerHTML =
            '<img class="carrito-item-imagen" width="74" alt="">' +
            '<div class="carrito-item-detalles">' +
              '<span class="carrito-item-titulo"></span>' +
              '<div class="selector-cantidad">' +
                '<button type="button" class="restar-cantidad" aria-label="Disminuir cantidad">' +
                  '<i class="fa-solid fa-minus" aria-hidden="true"></i></button>' +
                '<input type="number" min="1" max="25" value="1" class="carrito-item-cantidad" readonly aria-label="Cantidad">' +
                '<button type="button" class="sumar-cantidad" aria-label="Aumentar cantidad">' +
                  '<i class="fa-solid fa-plus" aria-hidden="true"></i></button>' +
              '</div>' +
              '<span class="carrito-item-precio"></span>' +
            '</div>' +
            '<button type="button" class="btn-eliminar" aria-label="Quitar del carrito">' +
              '<i class="fa-solid fa-trash" aria-hidden="true"></i></button>';

        fila.querySelector('img').src = imagen;
        fila.querySelector('img').alt = 'Portada de ' + titulo;
        fila.querySelector('.carrito-item-titulo').textContent = titulo;
        fila.querySelector('.carrito-item-precio').textContent = precioTexto;
        contenedor.appendChild(fila);
    }

    clavePedidoPendiente = null;
    mostrarCarrito();
    actualizarTotalCarrito();
    const estado = document.getElementById('mensaje-pedido');
    if (estado) estado.hidden = true;
}

function mostrarCarrito() {
    const panel = document.querySelector('.carrito');
    const productos = document.querySelector('.contenedor-items');
    if (!panel || !productos) return;
    panel.classList.add('visible');
    panel.style.marginRight = '0';
    panel.style.opacity = '1';
    productos.style.width = '60%';
}

function ocultarCarrito() {
    const contenedor = document.querySelector('.carrito-items');
    if (contenedor && contenedor.querySelectorAll('.carrito-item').length > 0) return;
    const panel = document.querySelector('.carrito');
    const productos = document.querySelector('.contenedor-items');
    if (!panel || !productos) return;
    panel.classList.remove('visible');
    panel.style.marginRight = '-100%';
    panel.style.opacity = '0';
    productos.style.width = '100%';
}

function actualizarTotalCarrito() {
    let total = 0;
    const filas = [...document.querySelectorAll('.carrito-items .carrito-item')];

    for (const fila of filas) {
        const texto = fila.querySelector('.carrito-item-precio').textContent;
        const precio = Number(texto.replace(/[^\d.-]/g, ''));
        const cantidad = Number(fila.querySelector('.carrito-item-cantidad').value);
        if (Number.isFinite(precio) && Number.isFinite(cantidad)) {
            total += precio * cantidad;
        }
    }

    const campo = document.querySelector('.carrito-precio-total');
    if (campo) campo.textContent = formatoMoneda.format(total);
    const flotante = document.querySelector('.carrito-flotante');
    if (flotante) {
        flotante.hidden = filas.length === 0;
        flotante.querySelector('.carrito-flotante-total').textContent = formatoMoneda.format(total);
    }
    const boton = document.querySelector('.btn-pagar');
    if (boton) boton.disabled = pagoEnCurso || filas.length === 0;
}

function mostrarMensajePedido(texto, error = false) {
    const estado = document.getElementById('mensaje-pedido');
    if (!estado) {
        alert(texto);
        return;
    }
    estado.textContent = texto;
    estado.classList.toggle('error', error);
    estado.hidden = false;
    estado.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

async function pagarClicked() {
    if (pagoEnCurso) return;
    const filas = [...document.querySelectorAll('.carrito-items .carrito-item')];
    if (filas.length === 0) return;

    const token = document.querySelector('meta[name="csrf-pedido"]')?.content;
    if (!token) {
        mostrarMensajePedido('Actualiza la página antes de confirmar el pedido.', true);
        return;
    }
    if (!window.crypto?.randomUUID) {
        mostrarMensajePedido('Tu navegador no admite pedidos seguros de demostración.', true);
        return;
    }

    const items = filas.map((fila) => ({
        id: Number(fila.dataset.productoId),
        cantidad: Number(fila.querySelector('.carrito-item-cantidad').value)
    }));
    clavePedidoPendiente ??= window.crypto.randomUUID();

    const boton = document.querySelector('.btn-pagar');
    const contenidoBoton = boton.innerHTML;
    pagoEnCurso = true;
    boton.disabled = true;
    boton.textContent = 'Registrando pedido...';

    try {
        const respuesta = await fetch('php/registrar_pedido.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': token
            },
            body: JSON.stringify({ clave: clavePedidoPendiente, items })
        });
        const datos = await respuesta.json().catch(() => null);
        if (!respuesta.ok || !datos?.ok) {
            throw new Error(datos?.mensaje || 'No se pudo confirmar el pedido.');
        }

        const numero = datos.pedido_id;
        const total = formatoMoneda.format(Number(datos.total));
        let mensaje = 'Pedido simulado #' + numero + ' registrado por ' + total +
            '. No se realizó ningún cobro.';

        if (datos.correo === 'enviado') {
            mensaje += ' Se envió la confirmación por correo.';
        } else if (datos.correo === 'pendiente') {
            mensaje += ' Correo pendiente: falta configurar PHPMailer o SMTP.';
        } else {
            mensaje += ' No fue posible enviar el correo; el pedido sí quedó guardado.';
        }
        if (datos.repetido) {
            mensaje += ' Esta solicitud ya existía: no se duplicó el pedido.';
        }

        document.querySelector('.carrito-items').replaceChildren();
        clavePedidoPendiente = null;
        mostrarMensajePedido(mensaje);
        ocultarCarrito();
    } catch (error) {
        mostrarMensajePedido(error.message || 'Error de conexión. Comprueba el pedido antes de reintentar.', true);
        // Mantener la clave para evitar duplicados si el servidor sí guardó el pedido.
    } finally {
        pagoEnCurso = false;
        boton.innerHTML = contenidoBoton;
        actualizarTotalCarrito();
    }
}
