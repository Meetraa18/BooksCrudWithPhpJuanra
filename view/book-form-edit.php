<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro - Juan Ramón Serrano</title>
    <link rel="stylesheet" href="../css/book-form.css">
</head>
<body>

<header class="header-div">
    <h3>Modificar Registro - Juan Ramón Serrano</h3>
</header>

<main class="form-container">
    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <p><strong>Por favor, corrige los siguientes errores:</strong></p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlentities($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="book-form">
        <h3>Actualizar Información del Libro</h3>
        <form method="post">
            <div class="input-group">
                <label>ISBN</label>
                <input type="text" name="isbn" value="<?= htmlentities($book->isbn) ?>">
            </div>
            
            <div class="input-group">
                <label>Título</label>
                <input type="text" name="title" value="<?= htmlentities($book->title) ?>">
            </div>

            <div class="input-group">
                <label>Autor</label>
                <input type="text" name="autor" value="<?= htmlentities($book->autor) ?>">
            </div>

            <div class="input-group">
                <label>Editorial</label>
                <input type="text" name="publisher" value="<?= htmlentities($book->publisher) ?>">
            </div>

            <div class="input-group">
                <label>Páginas</label>
                <input type="number" name="pages" value="<?= htmlentities($book->pages) ?>">
            </div>

            <div class="form-footer">
                <input type="hidden" name="form-submitted" value="1">
                <button type="submit" class="btn-save">Actualizar Datos</button>
                <button type="button" class="btn-cancel" onclick="location.href='index.php'">Cancelar</button>
            </div>
        </form>
    </section>
</main>

<footer class="footer-div">
    <p>Sistema desarrollado por Juan Ramón Serrano.</p>
</footer>
</body>
</html>