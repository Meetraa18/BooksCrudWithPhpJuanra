<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle: <?php echo htmlentities($book->title); ?></title>
    <link rel="stylesheet" href="../css/book-view.css">
</head>
<body>

<header class="header-div">
    <h3>Gestión de Biblioteca - Juan Ramón Serrano</h3>
</header>

<main class="main-div">
    <section class="book-card">
        <h1><?php echo htmlentities($book->title); ?></h1>

        <div class="book-info">
            <p><strong>ISBN:</strong> <?php echo htmlentities($book->isbn); ?></p>
            <p><strong>Título:</strong> <?php echo htmlentities($book->title); ?></p>
            <p><strong>Autor:</strong> <?php echo htmlentities($book->autor); ?></p>
            <p><strong>Editorial:</strong> <?php echo htmlentities($book->publisher); ?></p>
            <p><strong>Páginas:</strong> <?php echo htmlentities($book->pages); ?> págs.</p>
        </div>

        <nav class="actions">
            <a href="index.php" class="back-button">← Volver al listado</a>
        </nav>
    </section>
</main>

<footer class="footer-div">
    <p>&copy; <?php echo date('Y'); ?> - Desarrollado por Juan Ramón Serrano.</p>
</footer>

</body>
</html>