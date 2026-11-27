<?php
require_once("models/Marca.php");

class MarcasController {
    private $model;

    public function __construct() {
        $this->model = new Marca();
    }
    public function ShowAllMarcas() {
        $marcas = $this->model->GetAllMarcas();
        require "views/template/header.php";
        require "views/marcas/allMarcas.php";
        require "views/template/footer.php";
    }
    public function PostMarca() {
        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
            $marcas = $this->model->GetMarcaByID($_GET['id']);
        } else {
            $marcas = null;
        }
        require "views/template/header.php";
        require "views/marcas/FormMarcas.php";
        require "views/template/footer.php";
    }
    public function SaveMarca() {
        $this->model->PostMarcas($_POST);
        header("location:?c=marcas&a=showallmarcas");
    }
    public function DeleteMarcaController() {
        $id = $_GET["id"];
        $this->model->DeleteMarca($id);
        header("location:?c=marcas&a=showallmarcas");
    }
}