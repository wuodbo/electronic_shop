<?php
include 'header.php';
?>

<div class="container">
    <h2>Добавить товар</h2>
    <form action="./scripts/add_product.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Название</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Цена</label>
            <input type="number" name="price" id="price" class="form-control">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea id="description" name="description" required class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Изображение</label>
            <input type="file" id="image" name="image" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Добавить</button>
    </form>
    <a href="index.php" class="back-link">← Назад к списку товаров</a>
</div>

<?php
include 'footer.php';
?>