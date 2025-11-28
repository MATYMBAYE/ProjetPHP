<?php
class ServiceController {

    public function index() {
        $services = Service::all();
        require "../views/services/index.php";
    }

    public function create() {
        $categories = Category::all();
        require "../views/services/create.php";
    }

    public function store() {

        // Validation
        if (!Validator::required($_POST['title'])) {
            Flash::set("error", "Le titre est obligatoire");
            header("Location: /create");
            return;
        }

        $service = new Service();
        $service->title = $_POST['title'];
        $service->description = $_POST['description'];
        $service->price = $_POST['price'];
        $service->category_id = $_POST['category_id'];

        $service->save();

        Flash::set("success", "Service ajouté !");
        header("Location: /");
    }

    public function edit($id) {
        $service = Service::find($id);
        $categories = Category::all();
        require "../views/services/edit.php";
    }

    public function update($id) {
        $service = new Service();
        $service->title = $_POST['title'];
        $service->description = $_POST['description'];
        $service->price = $_POST['price'];
        $service->category_id = $_POST['category_id'];

        $service->update($id);

        Flash::set("success", "Service modifié !");
        header("Location: /");
    }

    public function delete($id) {
        Service::deleteItem($id);

        Flash::set("success", "Service supprimé !");
        header("Location: /");
    }
}
