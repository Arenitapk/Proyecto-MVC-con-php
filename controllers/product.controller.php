<?php
require_once("models/Producto.php");
require_once("models/Marca.php");
class ProductController {
    private $model;
    public function __construct() {
        $this->model = new Producto();
    }
    public function ShowAllProducts() {
        $products = $this->model->GetProducts();
        $brand = new Marca();
        require "views/template/header.php";
        require "views/allproducts.php";
        require "views/template/footer.php";
    }

    public function FormPost() {
        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
        $product = $this->model->GetProductById($_GET['id']);
        } else {
            $product = null;
        }
        $marcas = new Marca();
        $marcas = $marcas->GetAllMarcas();
        require "views/template/header.php";
        require "views/Form.php";
        require "views/template/footer.php";    
    }

    public function SaveProduct() {

        $ubicacion = "./assets/images/products/";
        if (isset($_FILES['imagen'])) {
            $rutaImagen = $ubicacion.$_FILES['imagen']['name'];
            move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaImagen);
        }
        
        if (isset($_POST['id']) && intval($_POST['id']) > 0) {
            $rutaImagen = isset($rutaImagen) ? $rutaImagen : $_POST['imagen'] ?? "N/A";
            $this->model->UpdateProduct($_POST, $rutaImagen);
        } else {
            isset($rutaImagen) ?? header('location:?c=product&a=formpost&error');
            $this->model->PostProducts($_POST, $rutaImagen); 
        }
            header("location:?c=product&a=showallproducts");
    }

    public function DeleteProduct() {
        $id = $_GET["id"];
        $this->model->Delete($id);
        header("location:?c=product&a=showallproducts");
        }
    
    public function EditProduct() {
        if (isset($_POST["id"]) && intval($_POST ["id"]) > 0) {
            $product = $this->model->UpdateProduct($_POST);
        } else {
            $this->model->PostProducts($_POST);
        }
        header("location:?c=product&a=showallproducts");
        }
    }