<div>

<div class="container-fluid">
<h1>Products list</h1>

<div class="card shadow-sm mt-5">
<table class="table table-hover table-striped align-midle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Cost</th>
            <th>Amount</th>
            <th>Image</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product):?>
            <tr>
                <td><?php echo $product->id ?></td>
                <td><?php echo $product->nombre ?></td>
                <td><?php echo $brand->GetMarcaByID($product->marca)->nombre ?></td>
                <td><?php echo $product->precio ?></td>
                <td><?php echo $product->costo ?></td>
                <td><?php echo $product->cantidad ?></td>
                <td><img src="<?php echo $product->imagen ?>" class="img-fluid w-25" alt=""></td>
                <td><a href="?c=product&a=formpost&id=<?= $product->id ?>" class="btn btn-primary">Editar</a></td>
                <td><a href="?c=product&a=deleteproduct&id=<?= $product->id ?>" class="btn btn-danger">Eliminar</a></td>
            </tr>
        <?php endforeach;?>
    </tbody>
</table>
<a href="?c=product&a=formpost" class="btn btn-success">Create product</a>

</div>
</div>

</div>
