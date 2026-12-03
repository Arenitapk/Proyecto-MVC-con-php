<div>

<div class="container-fluid">
<h1 class="mt-3">Sales list</h1>

<div class="card shadow-sm mt-5">
<table class="table table-hover table-striped align-midle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Amout total</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ventas as $venta):?>
            <tr>
                <td><?php echo $venta->id ?></td>
                <td><?php echo $marca->fecha ?></td>
                <td><a href="?c=marcas&a=postmarca&id=<?= $marca->id ?>" class="btn btn-primary">Editar</a></td>
                <td><a href="?c=marcas&a=deletemarcacontroller&id=<?= $marca->id ?>" class="btn btn-danger">Eliminar</a></td>
            </tr>
        <?php endforeach;?>
    </tbody>
    </table>
    <a href="?c=venta&a=formventa" class="btn btn-success">Create sale</a>