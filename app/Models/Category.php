<?php
class Category {
    public $id;
    public $name;

    public static function all() {
        $db = Database::connect();
        return $db->query("SELECT * FROM categories")
                  ->fetchAll(PDO::FETCH_CLASS, Category::class);
    }
}
