<div>

<div class="container-fluid">
<h1>Brand list</h1>

<div class="card shadow-sm mt-5">
<table class="table table-hover table-striped align-midle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($marcas as $marca):?>
            <tr>
                <td><?php echo $marca->id ?></td>
                <td><?php echo $marca->nombre ?></td>
                <td><?php echo $marca->descripcion ?></td>
                <td><a href="?c=marcas&a=postmarca&id=<?= $marca->id ?>" class="btn btn-primary">Editar</a></td>
                <td><a href="?c=marcas&a=deletemarcacontroller&id=<?= $marca->id ?>" class="btn btn-danger">Eliminar</a></td>
            </tr>
        <?php endforeach;?>
    </tbody>
    </table>
    <a href="?c=marcas&a=postmarca" class="btn btn-success">Create Brand</a>