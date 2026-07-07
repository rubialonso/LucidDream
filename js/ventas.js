document.addEventListener('DOMContentLoaded', function() {
    var ventas = JSON.parse(localStorage.getItem('ventas')) || [];
    var tablaVentas = document.getElementById('tabla-ventas').getElementsByTagName('tbody')[0];

    // Añadir ventas a la tabla
    ventas.forEach(function(venta) {
        var nuevaFila = tablaVentas.insertRow();
        nuevaFila.insertCell(0).innerText = venta.fecha;
        nuevaFila.insertCell(1).innerText = venta.titulo;
        nuevaFila.insertCell(2).innerText = venta.cantidad;
        nuevaFila.insertCell(3).innerText = `$${venta.precio_unitario.toFixed(2)}`;
    });
});
