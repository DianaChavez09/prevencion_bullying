document.addEventListener("DOMContentLoaded", function () {

    // 1. Menú en celular
    var nav = document.querySelector(".site-nav");
    var botonMenu = document.querySelector(".nav-toggle");
    if (nav && botonMenu) {
        botonMenu.addEventListener("click", function () {
            nav.classList.toggle("open");
        });
    }

    // 2. Buscador sencillo en la tabla de denuncias
    var buscador = document.getElementById("buscar-denuncia");
    var tabla = document.getElementById("tabla-denuncias");
    if (buscador && tabla) {
        buscador.addEventListener("input", function () {
            var texto = buscador.value.toLowerCase();
            var filas = tabla.querySelectorAll("tbody tr");
            for (var i = 0; i < filas.length; i++) {
                var coincide = filas[i].textContent.toLowerCase().indexOf(texto) !== -1;
                filas[i].style.display = coincide ? "" : "none";
            }
        });
    }

    // 3. Revisar que las contraseñas coincidan en registro.php
    var formRegistro = document.getElementById("form-registro");
    var alertaRegistro = document.getElementById("alerta-registro");
    if (formRegistro && alertaRegistro) {
        formRegistro.addEventListener("submit", function (evento) {
            var pass1 = document.getElementById("contrasena").value;
            var pass2 = document.getElementById("confirmar").value;
            if (pass1 !== pass2) {
                evento.preventDefault();
                alertaRegistro.textContent = "Las contraseñas no coinciden.";
                alertaRegistro.className = "alerta alerta-error";
            }
        });
    }

    // 4. Barra de progreso del cuestionario
    var formCuestionario = document.getElementById("form-cuestionario");
    var textoProgreso = document.getElementById("progreso-texto");
    var barraProgreso = document.getElementById("progreso-relleno");
    if (formCuestionario) {
        var preguntas = formCuestionario.querySelectorAll(".pregunta");
        formCuestionario.addEventListener("change", function () {
            var contestadas = 0;
            for (var i = 0; i < preguntas.length; i++) {
                if (preguntas[i].querySelector('input[type="radio"]:checked')) {
                    contestadas++;
                    preguntas[i].classList.add("respondida");
                }
            }
            var porcentaje = Math.round((contestadas / preguntas.length) * 100);
            if (textoProgreso) textoProgreso.textContent = contestadas + " de " + preguntas.length + " (" + porcentaje + "%)";
            if (barraProgreso) barraProgreso.style.width = porcentaje + "%";
        });
    }

});
