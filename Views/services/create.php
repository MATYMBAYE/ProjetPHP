<?php require_once __DIR__ . '/../../../app/Core/Flash.php'; ?>


<h1>Ajouter un service</h1>
<?= Flash::get('success') ?>
<?= Flash::get('error') ?>


<?php if ($msg = Flash::get("error")): ?>
    <p style="color: red;"><?= $msg ?></p>
<?php endif; ?>

<form method="POST" action="/store">

    <input type="text" name="title" placeholder="Titre" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="number" name="price" placeholder="Prix" required><br><br>

    <select name="category_id">
        <option value="">Choisir une catégorie</option>
        <?php foreach($categories as $c): ?>
            <option value="<?= $c->id ?>"><?= $c->name ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Enregistrer</button>
</form>
