<form method="post" action="?c=product&a=saveproduct" enctype="multipart/form-data">
    
<div class="container-fluid">
    <h1>Create Sell</h1>
    <div class="card shadow-sm m-5">
        <div class="card shadow-sm m-4">
            <input class="" type="hidden" name="id" value="<?=$ventas?->id ?? '' ?>">

            <label for="">Date</label>
            <input type="text" name="name" value="<?=$ventas?->fecha ?? '' ?>">

            <label for="">Total amount</label>
            <input type="number" name="amount" value="<?=$ventas?->valor_total ?? '' ?>">

        </div>
        <button type="submit" class="btn btn-success">Save!</button>
    </div>
</div>    
    
</form>
