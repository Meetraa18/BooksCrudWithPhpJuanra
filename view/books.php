<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Libros - Juan Ramón Serrano</title>
    <link rel="stylesheet" href="../css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="header-div">
    <h3>Biblioteca Digital | Juan Ramón Serrano</h3>
</header>

<main class="main-container">
    <div class="toolbar">
        <a class="btn-add" href="index.php?op=new">
            <img src="../icons/add.svg" class="icon"> Nuevo Libro
        </a>

        <form class="sort-filter">
            <select name="orderby">
                <?php 
                $fields = ['id', 'isbn', 'title' => 'Título', 'autor' => 'Autor', 'publisher' => 'Editorial', 'pages' => 'Páginas'];
                foreach ($fields as $key => $label): 
                    $val = is_int($key) ? $label : $key;
                ?>
                    <option value="<?= $val ?>"><?= ucfirst($label) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="orderoption">
                <option value="ASC">Ascendente</option>
                <option value="DESC">Descendente</option>
            </select>

            <button type="submit" class="btn-sort">Ordenar</button>
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ISBN</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Editorial</th>
                <th>Páginas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $b): ?>
            <tr>
                <td><?= htmlentities($b->isbn) ?></td>
                <td><strong><?= htmlentities($b->title) ?></strong></td>
                <td><?= htmlentities($b->autor) ?></td>
                <td><?= htmlentities($b->publisher) ?></td>
                <td><?= htmlentities($b->pages) ?></td>
                <td class="action-cells">
                    <a href="index.php?op=edit&id=<?= $b->id ?>" title="Editar"><img class="icon" src="../icons/edit.svg"></a>
                    <a href="index.php?op=delete&id=<?= $b->id ?>" title="Eliminar" onclick="return confirm('¿Confirmas la eliminación?')"><img class="icon" src="../icons/delete.svg"></a>
                    <a href="index.php?op=show&id=<?= $b->id ?>" title="Ver"><img class="icon" src="../icons/show.svg"></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <nav class="pagination-container">
        <div class="page-info">
            Página <strong><?= $page ?></strong> de <?= $totalPages ?>
        </div>
        
        <div class="page-links">
            <?php if ($page > 1): ?>
                <a href="index.php?op=list&page=1&orderby=<?= $orderby ?>">« Inicio</a>
                <a href="index.php?op=list&page=<?= $page - 1 ?>&orderby=<?= $orderby ?>">Anterior</a>
            <?php endif; ?>

            <?php if ($page < $totalPages): ?>
                <a href="index.php?op=list&page=<?= $page + 1 ?>&orderby=<?= $orderby ?>">Siguiente</a>
                <a href="index.php?op=list&page=<?= $totalPages ?>&orderby=<?= $orderby ?>">Final »</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="export-area">
        <a href="index.php?op=pdf&page=<?= $page ?>&orderby=<?= $orderby ?>" class="btn-pdf">Descargar Listado (PDF)</a>
    </div>
</main>

<footer class="footer-div">
    <p>Panel de Administración diseñado por Juan Ramón Serrano.</p>
</footer>

</body>
</html>