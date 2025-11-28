<?php require_once __DIR__ . '/../../../app/Core/Flash.php'; ?>

<h1>Modifier un service</h1>
<?= Flash::get('success') ?>
<?= Flash::get('error') ?>


<form method="POST" action="/update/<?= $service->id ?>">

    <input type="text" name="title" value="<?= $service->title ?>" required><br><br>

    <textarea name="description"><?= $service->description ?></textarea><br><br>

    <input type="number" name="price" value="<?= $service->price ?>" required><br><br>

    <select name="category_id">
        <?php foreach($categories as $c): ?>
            <option value="<?= $c->id ?>" <?= $c->id == $service->category_id ? "selected" : "" ?>>
                <?= $c->name ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Mettre à jour</button>
</form>
