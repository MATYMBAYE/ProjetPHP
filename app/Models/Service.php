<?php
class Service {
    public $id;
    public $title;
    public $description;
    public $price;
    public $category_id;

    public static function all() {
        $db = Database::connect();
        return $db->query("SELECT * FROM services")
                  ->fetchAll(PDO::FETCH_CLASS, Service::class);
    }

    public static function find($id) {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchObject(Service::class);
    }

    public function save() {
        $db = Database::connect();
        $stmt = $db->prepare("
            INSERT INTO services (title, description, price, category_id)
            VALUES (?,?,?,?)
        ");
        return $stmt->execute([
            $this->title,
            $this->description,
            $this->price,
            $this->category_id
        ]);
    }

    public function update($id) {
        $db = Database::connect();
        $stmt = $db->prepare("
            UPDATE services SET title=?, description=?, price=?, category_id=?
            WHERE id=?
        ");
        return $stmt->execute([
            $this->title,
            $this->description,
            $this->price,
            $this->category_id,
            $id
        ]);
    }

    public static function deleteItem($id) {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
