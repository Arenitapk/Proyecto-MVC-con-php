<form method="post" action="?c=marcas&a=savemarca">
    
<div class="container-fluid">
    <h1>Create marca</h1>
    <div class="card shadow-sm m-5">
        <div class="card shadow-sm m-4">
            <input class="" type="hidden" name="id" value="<?=$marcas?->id ?? '' ?>">

            <label for="">Nombre</label>
            <input type="text" name="nombre" value="<?=$marcas?->nombre ?? '' ?>">

            <label for="">Descripcion</label>
            <input type="text" name="descripcion" value="<?=$marcas?->descripcion ?? '' ?>">

        </div>
        <button type="submit" class="btn btn-success">Save!</button>
    </div>
</div>
    
    
</form>