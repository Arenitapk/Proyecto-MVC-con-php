<form method="post" action="?c=product&a=saveproduct" enctype="multipart/form-data">
    
<div class="container-fluid">
    <h1>Create product</h1>
    <div class="card shadow-sm m-5">
        <div class="card shadow-sm m-4">
            <input class="" type="hidden" name="id" value="<?=$product?->id ?? '' ?>">

            <label for="">Name</label>
            <input type="text" name="name" value="<?=$product?->nombre ?? '' ?>">

            <label for="">brand</label>
            <select name="marca" id="marca">
                <?php foreach ($marcas as $marca): ?>
                    <option value="<?= $marca->id ?>" <?= $marca->id == $product?->marca ? "selected" : "" ?> >
                        <?php echo $marca?->nombre ?? '' ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="">price</label>
            <input type="number" name="price" value="<?=$product?->precio ?? '' ?>">

            <label for="">cost</label>
            <input type="number" name="cost" value="<?=$product?->costo ?? '' ?>">

            <label for="">amount</label>
            <input type="number" name="amount" value="<?=$product?->cantidad ?? '' ?>">

        <div id="imageBox">
            <label for="">image</label>
            <?php if($product?->imagen != ""): ?>
            <img src="<?= $product->imagen ?>" alt="" class="img-fluid w-25" id="img-imagen">
            <button id="btn-cambiar" type="button">Change image</button>
            <?php else: ?>
            <input type="file" name="imagen" id="imagen" id="input-imagen">
            <?php endif; ?>
        </div>

        </div>
        <button type="submit" class="btn btn-success">Save!</button>
    </div>
</div>
    
    
</form>

<script>
    let btnCambiar = document.getElementById("btn-cambiar");
    let divImagen = document.getElementById("imageBox");
    let imgImagen = document.getElementById("img-imagen");

    btnCambiar.addEventListener("click", function(){
        imgImagen.style.display = "none";
        btnCambiar.style.display = "none";

        const inputImagen = document.createElement("input")
        inputImagen.type = "file"
        inputImagen.name = "imagen"
        inputImagen.id = "input-imagen"
        inputImagen.className = "form-control"

        divImagen.appendChild(inputImagen);
    })
</script>