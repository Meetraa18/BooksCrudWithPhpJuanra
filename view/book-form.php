<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Libro - Juan Ramón Serrano</title>
    <link rel="stylesheet" href="../css/book-form.css">
</head>
<body>

<header class="header-div">
    <h3>Nuevo Registro - Juan Ramón Serrano</h3>
</header>

<main class="form-container">
    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlentities($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="book-form">
        <h3>Añade un nuevo libro a la colección</h3>
        <form method="post">
            <label>ISBN</label>
            <input type="text" name="isbn" value="<?= htmlentities($isbn ?? '') ?>">

            <label>Título</label>
            <input type="text" name="title" value="<?= htmlentities($title ?? '') ?>">

            <label>Autor</label>
            <input type="text" name="autor" value="<?= htmlentities($autor ?? '') ?>">

            <label>Editorial</label>
            <input type="text" name="publisher" value="<?= htmlentities($publisher ?? '') ?>">

            <label>Páginas</label>
            <input type="text" name="pages" value="<?= htmlentities($pages ?? '') ?>">

            <div class="form-actions">
                <input type="hidden" name="form-submitted" value="1">
                <button type="submit" class="btn-submit">Guardar Libro</button>
                <button type="button" onclick="location.href='index.php'" class="btn-alt">Volver</button>
            </div>
        </form>
    </section>
</main>

<footer class="footer-div">
    <p>Desarrollado con pasión por Juan Ramón Serrano.</p>
</footer>
</body>
</html>