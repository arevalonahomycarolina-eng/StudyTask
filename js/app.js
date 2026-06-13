// =========================
// REFERENCIAS DEL DOM
// =========================

const btnNueva = document.getElementById("btnNueva");
const modal = document.getElementById("modal");
const btnCerrar = document.getElementById("cerrar");
const formulario = document.querySelector("form");

// =========================
// ABRIR MODAL
// =========================

btnNueva.addEventListener("click", () => {
    modal.style.display = "flex";
});

// =========================
// CERRAR MODAL
// =========================

btnCerrar.addEventListener("click", () => {
    modal.style.display = "none";
});

// =========================
// CERRAR SI DA CLICK FUERA
// =========================

window.addEventListener("click", (e) => {

    if (e.target === modal) {
        modal.style.display = "none";
    }

});

// =========================
// VALIDACIÓN DEL FORMULARIO
// =========================

formulario.addEventListener("submit", function(e){

    let titulo = document.querySelector("[name='titulo']").value.trim();

    let materia = document.querySelector("[name='materia']").value;

    let fecha = document.querySelector("[name='fecha_entrega']").value;

    let prioridad = document.querySelector("[name='prioridad']").value;

    if(titulo==""){
        alert("Ingrese el título de la tarea.");
        e.preventDefault();
        return;
    }

    if(materia==""){
        alert("Seleccione una materia.");
        e.preventDefault();
        return;
    }

    if(fecha==""){
        alert("Seleccione una fecha.");
        e.preventDefault();
        return;
    }

    if(prioridad==""){
        alert("Seleccione una prioridad.");
        e.preventDefault();
        return;
    }

});

// =========================
// EFECTO EN LAS TARJETAS
// =========================

const tarjetas = document.querySelectorAll(".card");

tarjetas.forEach(card=>{

    card.addEventListener("mouseenter",()=>{
        card.style.transform="translateY(-8px)";
        card.style.transition=".3s";
    });

    card.addEventListener("mouseleave",()=>{
        card.style.transform="translateY(0px)";
    });

});

// =========================
// MENÚ ACTIVO
// =========================

const opciones = document.querySelectorAll(".sidebar li");

opciones.forEach(item=>{

    item.addEventListener("click",()=>{

        opciones.forEach(li=>{
            li.classList.remove("activo");
        });

        item.classList.add("activo");

    });

});

// =========================
// RELOJ DIGITAL
// =========================

function actualizarHora(){

    const ahora = new Date();

    let horas = ahora.getHours().toString().padStart(2,"0");
    let minutos = ahora.getMinutes().toString().padStart(2,"0");
    let segundos = ahora.getSeconds().toString().padStart(2,"0");

    let reloj = document.getElementById("reloj");

    if(reloj){
        reloj.innerHTML = horas + ":" + minutos + ":" + segundos;
    }

}

setInterval(actualizarHora,1000);

// =========================
// MENSAJE DE BIENVENIDA
// =========================

window.onload=function(){
    console.log("Bienvenido a StudyTask");
}

// =========================
// CONTADOR DE CARACTERES
// =========================

const descripcion = document.querySelector("[name='descripcion']");

if(descripcion){

    const contador = document.createElement("small");

    contador.style.display="block";
    contador.style.marginTop="5px";
    contador.style.color="#777";

    descripcion.parentNode.insertBefore(contador,descripcion.nextSibling);

    descripcion.addEventListener("input",()=>{
        contador.innerHTML=descripcion.value.length+" caracteres";
    });

}

// =========================
// CONFIRMAR ELIMINACIÓN
// =========================

function confirmarEliminar(){
    return confirm("¿Desea eliminar esta tarea?");
}

// =========================
// CAMBIO DE COLOR SEGÚN PRIORIDAD
// =========================

const prioridad = document.querySelector("[name='prioridad']");

if(prioridad){

    prioridad.addEventListener("change",()=>{

        if(prioridad.value=="Alta"){
            prioridad.style.borderColor="red";
        }

        else if(prioridad.value=="Media"){
            prioridad.style.borderColor="orange";
        }

        else{
            prioridad.style.borderColor="green";
        }

    });

}