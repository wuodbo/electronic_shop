<?php
include "header.php";
?>

<section class="popular-tovar">
    <h3 class="text-center mb-4">Наши товары</h3>

    <div class="container mt-4">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 justify-content-center">
            <?php 
            $products = $connect->query("SELECT * FROM products")->fetch_all(MYSQLI_ASSOC);
            foreach ($products as $product): ?>
                <div class="col d-flex justify-content-center">
                    <div class="card" style="width: 100%; max-width: 22rem;">
                        <img src="./img/<?= htmlspecialchars($product['photo']) ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             style="width: 100%; height: 200px; object-fit: contain; background-color: #f8f9fa;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text">Цена: <?= number_format($product['price'], 0, ',', ' ') ?> ₽</p>
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-purple">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>