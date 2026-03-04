<?php
class HomeController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /project-folder/app/views/home.php');
            exit;
        }
        $this->view('home', ['fullname' => $_SESSION['fullname']]);
    }
}