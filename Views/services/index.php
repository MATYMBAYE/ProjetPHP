<?php require_once __DIR__ . '/../../../app/Core/Flash.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des services</title>
</head>
<body>

<h1>Liste des services</h1>

<!-- 🔵 AFFICHAGE DES MESSAGES FLASH -->
<?= Flash::get('success') ?>
<?= Flash::get('error') ?>

<a href="/create">Ajouter un service</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($services as $service): ?>
        <tr>
            <td><?= $service->id ?></td>
            <td><?= $service->title ?></td>
            <td><?= $service->description ?></td>
            <td><?= $service->price ?></td>
            <td>
                <a href="/edit/<?= $service->id ?>">Modifier</a> |
                <a href="/delete/<?= $service->id ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
