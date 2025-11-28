<?php
session_start();
require "../app/Core/autoload.php";

$uri = explode("?", $_SERVER['REQUEST_URI'])[0]; // enlever ?query
$method = $_SERVER['REQUEST_METHOD'];

// ROUTES SERVICES ===============================

// Liste
if ($uri === "/" || $uri === "/services") {
    $controller = new ServiceController();
    $controller->index();
    exit;
}

// Formulaire création
if ($uri === "/create") {
    $controller = new ServiceController();
    $controller->create();
    exit;
}

// Enregistrer service
if ($uri === "/store" && $method === "POST") {
    $controller = new ServiceController();
    $controller->store();
    exit;
}

// Formulaire édition avec ID
if (preg_match("#^/edit/([0-9]+)$#", $uri, $match)) {
    $controller = new ServiceController();
    $controller->edit($match[1]);
    exit;
}

// Update service
if (preg_match("#^/update/([0-9]+)$#", $uri, $match) && $method === "POST") {
    $controller = new ServiceController();
    $controller->update($match[1]);
    exit;
}

// Delete service
if (preg_match("#^/delete/([0-9]+)$#", $uri, $match)) {
    $controller = new ServiceController();
    $controller->delete($match[1]);
    exit;
}

echo "404 – Page introuvable";
