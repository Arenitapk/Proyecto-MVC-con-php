<div class="card m-3">
        <div class="mx-4">
            <h2 class="text-center m-2">Elija productos a vender</h2>
            <input type="text" id="filtrar" class="form-control" placeholder="digite el nombre o marca del producto">
        </div>
        <div class="container-fluid px-4 mt-2">
            <table class="table table-hover table-striped table-dark" id="productosBox">

            </table>
        </div>
    <div class="card m-3 p-3">
        <h3 class="text-center">Carrito de venta</h3>

        <table class="table table-hover" id="carritoBox">
        </table>

        <button id="vaciarCarrito" class="btn btn-outline-danger mx-5 my-2">Vaciar carrito</button>
        <button id="registrarVenta" class="btn btn-outline-success mx-5 my-2">Registrar venta</button>

        <h4 class="text-center my-2" id="totalVenta">Total: $0</h4>

    </div>
</div>


<script>
    let productos = <?= json_encode($productos) ?>;
    console.log(productos)
    let productosFiltrados = productos
    let filtrar = document.getElementById("filtrar")
    let productosBox = document.getElementById("productosBox")
        pintarProductos(productos)

    filtrar.addEventListener("keyup", function() {
        let busqueda = this.value.trim().toLowerCase();
        if (busqueda.length > 1) {
            productosFiltrados = productos.filter((producto) => {
            return producto.nombre.toLowerCase().includes(busqueda) ||
                   producto.marca.toLowerCase().includes(busqueda)
                })
            pintarProductos(productosFiltrados)
        } else {
            pintarProductos(productos)
        }
    })

    function pintarProductos(losProductos) {
        let contenidoTabla = `<thead>
                                        <tr>
                                            <td>ID</td>
                                            <td>Nombre</td>
                                            <td>Marca</td>
                                            <td>Precio</td>
                                            <td>Cantidad</td>
                                            <td></td>
                                        </tr>
                                  </thead>
                                <tbody>`
        losProductos.map(producto => {
            contenidoTabla +=   `<tr>
                                    <td>${producto.id}</td>
                                    <td>${producto.nombre}</td>
                                    <td>${producto.marca}</td>
                                    <td>${producto.precio}</td>
                                    <td>${producto.cantidad}</td>
                                    <td> <button class="btn btn-success" id="agregar${producto.id}"> + </button> </td>
                                </tr>`
                        })
            contenidoTabla += `</tbody>`
            productosBox.innerHTML = contenidoTabla;

            losProductos.forEach(producto => {
                let botonAgregar = document.getElementById("agregar" + producto.id)
                botonAgregar.addEventListener("click", function() {
                    agregarProducto(producto.id)
                });
            })
    }

 // CARRITO DE VENTAS ====================================   
let carrito = JSON.parse(localStorage.getItem("carritoVenta")) ?? [];

function agregarProducto(id) {
    let producto = productos.find(p => p.id == id);

    let productoCarrito = carrito.find(p => p.id == id);

    if (productoCarrito) {
        productoCarrito.cantidad++;
    } else {
        carrito.push({
            id: producto.id,
            nombre: producto.nombre,
            marca: producto.marca,
            precio: Number(producto.precio),
            cantidad: 1
        });
    }

    guardarCarrito();
    pintarCarrito();
}

function pintarCarrito() {
    let carritoBox = document.getElementById("carritoBox");
    let totalVenta = document.getElementById("totalVenta");

    let contenido = `
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Unidades</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
    `;

    let total = 0;

    carrito.forEach(producto => {
        let subtotal = producto.precio * producto.cantidad;
        total += subtotal;

        contenido += `
            <tr>
                <td>${producto.nombre}</td>
                <td>$${producto.precio}</td>
                <td>
                    <button class="btn btn-danger btn-sm mx-2"
                        onclick="modificarUnidades(${producto.id}, -1)">-</button>

                    ${producto.cantidad}

                    <button class="btn btn-success btn-sm mx-2"
                        onclick="modificarUnidades(${producto.id}, 1)">+</button>
                </td>
                <td>$${subtotal}</td>
                <td>
                    <button class="btn btn-outline-danger btn-sm"
                        onclick="eliminarProducto(${producto.id})">
                        Eliminar
                    </button>
                </td>
            </tr>
        `;
    });

    contenido += `</tbody>`;

    carritoBox.innerHTML = contenido;
    totalVenta.innerHTML = `Total: $${total}`;
}

function modificarUnidades(id, cantidad) {
    let producto = carrito.find(p => p.id == id);

    if (!producto) return;

    producto.cantidad += cantidad;

    if (producto.cantidad <= 0) {
        eliminarProducto(id);
        return;
    }

    guardarCarrito();
    pintarCarrito();
}

function eliminarProducto(id) {
    carrito = carrito.filter(p => p.id != id);

    guardarCarrito();
    pintarCarrito();
}

function guardarCarrito() {
    localStorage.setItem("carritoVenta", JSON.stringify(carrito));
}

// Mostrar el carrito al cargar la página
pintarCarrito();

let btnRegistrarVenta = document.getElementById("registrarVenta")
btnRegistrarVenta.addEventListener("click", function(){
    if (carrito.length === 0) {
        alert("carrito vacio")
        return
    }
    registrar()
})

    async function registrar(){
        try {
            const resultado = await fetch("?c=venta&a=registrarventa", {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    productos: carrito.map(p => ({id: p.id, cantidad: p.cantidad}))
                })
            })
            const data = await resultado.json()
            if (!data.ok) throw new Error('data.mensaje');
            
            carrito.length = 0;
            alert("Venta Registrada con Id:"+data.idVenta);
        } catch (error) {
            alert(error.message)
        }
    }

</script>