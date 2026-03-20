let carritoVisible = false;
if(document.readyState=="loading"){
    document.addEventListener("DOMContentLoaded", ready)
}
else{
    ready();
}
function ready(){
    let botonesEliminarItems = document.getElementsByClassName("btn-eliminar");
    for(let i=0; i < botonesEliminarItems.length; i++){
        let button = botonesEliminarItems[i];
        button.addEventListener("click", eliminarItemsCarrito);
    }

    let botonerRestarCantidad = document.getElementsByClassName ("restar-cantidad");
    for(let i=0; i< botonerRestarCantidad.length; i++){
        let button = botonerRestarCantidad[i];
        button.addEventListener("click", restarCantidad);
    }

    let botonesSumarCantidad = document.getElementsByClassName ("sumar-cantidad");
    for(let i=0; i< botonesSumarCantidad.length; i++){
        let button = botonesSumarCantidad[i];
        button.addEventListener("click", sumarCantidad);
    }
    let botonesAgregarAlCarrito = document.getElementsByClassName ("boton-item");
    for(let i=0; i< botonesAgregarAlCarrito.length; i++){
        let button = botonesAgregarAlCarrito[i];
        button.addEventListener("click", agregarAlCarritoClicked);
    }
    document.getElementsByClassName("btn-pagar")[0].addEventListener("click", pagarCliked);
}
function eliminarItemsCarrito(event){
    let buttonClicked = event.target;
    buttonClicked.parentElement.remove();
    actualizarTotalCarrito();
    ocultarCarrito();
}
function actualizarTotalCarrito(){
    let carritoContenedor = document.getElementsByClassName("carrito")[0];
    let carritoItems = carritoContenedor.getElementsByClassName("carrito-item");
    let total = 0;
    
    for(let i=0; i< carritoItems.length; i++){
        let item = carritoItems[i];
        let precioElemento = item.getElementsByClassName("carrito-item-precio")[0];
        console.log(precioElemento);
        let precio = parseFloat(precioElemento.innerText.replace("$", "").replace(".",""));
        console.log(precio);
        let cantidadItem = item.getElementsByClassName("carrito-item-cantidad")[0];
        let cantidad = cantidadItem.value;
        console.log(cantidad);
        total = total + (precio * cantidad);
    }
    total = Math.round(total*100)/100;
    document.getElementsByClassName("carrito-precio-total")[0].innerText = "$" + total.toLocaleString("es") + ".000";
}
function ocultarCarrito(){
    let carritoItems = document.getElementsByClassName("carrito-items")[0];
    if(carritoItems.childElementCount==0){
        let carrito = document.getElementsByClassName("carrito")[0];
        carrito.style.marginRight = "-100%";
        carrito.style.opacity="0";
        carritoVisible = false;

        let items = document.getElementsByClassName("contenedor-items")[0];
        items.style.width = "100%";
    }
}

function sumarCantidad(event){
    var buttonClicked = event.target;
    let selector = buttonClicked.parentElement;
    let cantidadActual = selector.getElementsByClassName("carrito-item-cantidad")[0].value;
    console.log(cantidadActual);
    cantidadActual++;
    selector.getElementsByClassName("carrito-item-cantidad")[0].value = cantidadActual;
    actualizarTotalCarrito();
}

function restarCantidad(event){
    var buttonClicked = event.target;
    let selector = buttonClicked.parentElement;
    let cantidadActual = selector.getElementsByClassName("carrito-item-cantidad")[0].value;
    console.log(cantidadActual);
    cantidadActual--;
    if(cantidadActual>=1){
        selector.getElementsByClassName("carrito-item-cantidad")[0].value = cantidadActual;
        actualizarTotalCarrito();
    }
}

function agregarAlCarritoClicked(event){
    var button = event.target;
    var item = button.parentElement;
    let titulo = item.getElementsByClassName("titulo-items")[0].innerText;
    console.log(titulo);
    var precio = item.getElementsByClassName("precio")[0].innerText;
    let imagenSrc = item.getElementsByClassName("ima-items")[0].src;
    console.log(imagenSrc);
    agregarItemAlCarrito(titulo, precio, imagenSrc);
    hacerVisibleCarrito();
}
function hacerVisibleCarrito(){
    carritoVisible = true;
}
function agregarItemAlCarrito(titulo, precio, imagenSrc){
    var item = document.createElement("div");
    item.classList.add = "item";
    var itemsCarrito = document.getElementsByClassName("carrito-items")[0];

    var nombresItemsCarrito = itemsCarrito.getElementsByClassName("titulo-items");
    for( let i=0; i<  nombresItemsCarrito.length; i++){
        if(nombresItemsCarrito[i].innerText==titulo){
            alert("El producto ya se encuenta en el carrito");
            return;
        }
    }
    
    var itemCarritoContenido =`<div class="carrito-item">
    <img src="${imagenSrc}" alt=" imagen "  width="75" height="75">
    <div class="carrito-items-detalles">
        <span class="carrito-item-titulo">${titulo}</span>
        <div class="selector-cantidad">
            <i class="fa-solid fa-minus restar-cantidad"></i>
            <input type="text" value="1" class="carrito-item-cantidad" disabled></input>
            <i class="fa-solid fa-plus sumar-cantidad"></i>
        </div>
        <span class="carrito-item-precio">${precio}</span>
    </div>
    <span class="btn-eliminar">
        <i class="fa-solid fa-trash" style="color: #000000;"></i>
    </span>
</div>`
 item.innerHTML = itemCarritoContenido;
 itemsCarrito.append(item);

 item.getElementsByClassName("btn-eliminar")[0].addEventListener("click",eliminarItemsCarrito);
var botonRestarCantidad = item.getElementsByClassName("restar-cantidad")[0];
botonRestarCantidad.addEventListener("click", restarCantidad);

item.getElementsByClassName("btn-eliminar")[0].addEventListener("click",eliminarItemsCarrito);
var botonSumarCantidad = item.getElementsByClassName("sumar-cantidad")[0];
botonSumarCantidad.addEventListener("click", sumarCantidad);

actualizarTotalCarrito();
}
 function pagarCliked(){
    alert("Gracias por las compras");

    var carritoItems = document.getElementsByClassName("carrito-items")[0];
    while(carritoItems.hasChildNodes()){
        carritoItems.removeChild(carritoItems.firstChild)
    }
    actualizarTotalCarrito();
    ocultarCarrito();
    hacerVisibleCarrito();
 }