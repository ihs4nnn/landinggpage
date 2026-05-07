<?php
class HomeController extends Controller {
    public function index() {
        $menuModel = $this->model("menu"); 
        $data["menu"] = $menuModel->getMenu();
        $this->view("home", $data);
    }
}