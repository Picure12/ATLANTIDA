// EJERCICIO 1

const titulo1 = document.querySelector("#titulo");
const parrafo1 = document.querySelector("#estado");

if (titulo1 && parrafo1) {
    titulo1.textContent = "Discos disponibles";
    parrafo1.textContent = "Catálogo actualizado";
}


// EJERCICIO 2

const sumar2 = document.querySelector("#sumar");
const total2 = document.querySelector("#total");

<<<<<<< HEAD
let contador2 = 0;
=======
if (menos && mas && total) {

    let contador = 0;

    function actualizarContador() {
        total.textContent = contador;m
        menos.disabled = contador === 0;
    }

    mas.addEventListener("click", function() {
        contador++;
        actualizarContador();
    });

    menos.addEventListener("click", function() {
        if (contador > 0) {
            contador--;
        }
        actualizarContador();
    });

    actualizarContador();
};
// EJERCICIO 3

const busqueda = document.querySelector("#busqueda");

if (busqueda) {

    const elementos = document.querySelectorAll("#lista li");

    busqueda.addEventListener("input", function() {

        const texto = busqueda.value.trim().toLowerCase();

        elementos.forEach(function(elemento) {

            const nombre = elemento.textContent.toLowerCase();

            elemento.hidden = !nombre.includes(texto);

        });
>>>>>>> b0622234fd7f0aaa10b6c3cf2675ccce47221e0d

if (sumar2 && total2) {
    sumar2.addEventListener("click", function() {
        contador2++;
        total2.textContent = contador2;
    });
}


// EJERCICIO 3

const tema3 = document.querySelector("#tema");
const panel3 = document.querySelector("#panel");

if (tema3 && panel3) {

    function actualizarTexto() {
        if (panel3.classList.contains("oscuro")) {
            tema3.textContent = "Activar modo claro";
        } else {
            tema3.textContent = "Activar modo oscuro";
        }
    }

    tema3.addEventListener("click", function() {
        panel3.classList.toggle("oscuro");
        actualizarTexto();
    });

    actualizarTexto();
}


// EJERCICIO 4

const titulos4 = ["Blue Train", "Kind of Blue", "Abbey Road"];
const discos4 = document.querySelector("#discos");

if (discos4) {
    titulos4.forEach(function(titulo) {
        const li = document.createElement("li");
        li.textContent = titulo;
        discos4.appendChild(li);
    });
}


// EJERCICIO 5

const lista5 = document.querySelector("#lista");

if (lista5) {
    lista5.addEventListener("click", function(evento) {
        const boton = evento.target.closest(".borrar");

        if (boton) {
            boton.closest("li").remove();
        };
    });
};


// EJERCICIO 6

const reservar6 = document.querySelector("#reserva");
const nombre6 = document.querySelector("#nombre");
const aviso6 = document.querySelector("#aviso");

if (reservar6 && nombre6 && aviso6) {

    reservar6.addEventListener("submit", function(e) {
        e.preventDefault();

        const nombre = nombre6.value.trim();

        if (nombre.length < 3) {
            aviso6.textContent = "Nombre demasiado corto";
        } else {
            aviso6.textContent = "Reserva de " + nombre;
        };
    });
}


// EJERCICIO 7

const cantidad7 = document.querySelector("#cantidad");
const comprobar7 = document.querySelector("#comprobar");
const error7 = document.querySelector("#error");

if (cantidad7 && comprobar7 && error7) {

    comprobar7.addEventListener("click", function() {

        const numero7 = cantidad7.valueAsNumber;

        if (Number.isInteger(numero7) && numero7 >= 1 && numero7 <= 6) {
            error7.textContent = "";
        } else {
            error7.textContent = "Cantidad no válida";
        }

    });
}


// EJERCICIO 8

const regalo = document.querySelector("#regalo");
const precio = document.querySelector("#precio");

if (regalo && precio) {

    function calcularPrecio() {
        let total = 20;

        if (regalo.checked) {
            total += 2;
        }

        precio.textContent = "Total: " + total.toFixed(2) + " €";
    }

    regalo.addEventListener("change", calcularPrecio);

    calcularPrecio();
}


// EJERCICIO 9

function codigoValido(texto) {
    const regex = /^DIS-[0-9]{4}$/;
    return regex.test(texto);
}

console.log(codigoValido("DIS-1234"));  // verdadero
console.log(codigoValido("VID-4563"));   // falso
console.log(codigoValido("DIR-1634"));  // falso
console.log(codigoValido("DIS-1415 ")); // falso


// EJERCICIO 10

const alta10 = document.querySelector("#alta");
const clave10 = document.querySelector("#clave");
const repetir10 = document.querySelector("#repetir");
const resultado10 = document.querySelector("#resultado");

if (alta10 && clave10 && repetir10 && resultado10) {

    alta10.addEventListener("submit", function(e) {
        e.preventDefault();

        if (clave10.value.length < 8) {
            resultado10.textContent = "Clave muy corta";
        } else if (clave10.value !== repetir10.value) {
            resultado10.textContent = "Las claves no coinciden";
        } else {
            resultado10.textContent = "Cuenta validada";
        };
    });
};