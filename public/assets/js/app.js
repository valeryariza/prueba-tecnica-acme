/* Transportes ACME S.A. - Mejoras de usabilidad (la validación real se hace en PHP) */
(function () {
    'use strict';

    // Menú en pantallas pequeñas
    var botonMenu = document.querySelector('.menu-boton');
    var menu = document.getElementById('menu-principal');
    if (botonMenu && menu) {
        botonMenu.addEventListener('click', function () {
            var abierto = menu.classList.toggle('abierto');
            botonMenu.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    }

    // Confirmación antes de eliminar
    document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!window.confirm(form.getAttribute('data-confirmar'))) {
                evento.preventDefault();
            }
        });
    });

    // Placa en mayúsculas y sin espacios
    document.querySelectorAll('[data-mayusculas]').forEach(function (campo) {
        campo.addEventListener('input', function () {
            var pos = campo.selectionStart;
            campo.value = campo.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            campo.setSelectionRange(pos, pos);
        });
    });

    // Cédula y teléfono: solo números
    document.querySelectorAll('[data-solo-numeros]').forEach(function (campo) {
        campo.addEventListener('input', function () {
            campo.value = campo.value.replace(/[^0-9]/g, '');
        });
    });

    // "El propietario es el mismo conductor"
    var mismo = document.getElementById('mismo-propietario');
    var conductor = document.getElementById('conductor_id');
    var propietario = document.getElementById('propietario_id');
    if (mismo && conductor && propietario) {
        var sincronizar = function () {
            if (mismo.checked) {
                propietario.value = conductor.value;
            }
        };
        mismo.checked = conductor.value !== '' && conductor.value === propietario.value;
        mismo.addEventListener('change', sincronizar);
        conductor.addEventListener('change', sincronizar);
        propietario.addEventListener('change', function () {
            mismo.checked = propietario.value !== '' && propietario.value === conductor.value;
        });
    }

    // Botón imprimir del informe
    document.querySelectorAll('[data-imprimir]').forEach(function (boton) {
        boton.addEventListener('click', function () { window.print(); });
    });

    // Al enviar un formulario con errores, llevar el foco al primer campo marcado
    var primerError = document.querySelector('.con-error input, .con-error select');
    if (primerError) {
        primerError.focus();
    }
})();
