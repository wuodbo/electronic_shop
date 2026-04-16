<?php
include "header.php";
?>

<section class="popular-tovar">
    <h3>Популярные товары</h3>

    <div class="tovar-list">
        <?php 
        $products = $connect->query("SELECT * FROM products WHERE price <= 20000")->fetch_all(MYSQLI_ASSOC);
        
        foreach ($products as $product): ?>
        
            <div class="card" style="width: 18rem;">
                <img src="./img/<?php echo $product['photo'] ?>" class="card-img-top" alt="<?php echo $product['name'] ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $product['name'] ?></h5>
                    <p class="card-text">Цена: <?php echo $product['price'] ?> руб.</p>
                    <a href="product.php?id=<?php echo $product['id'] ?>" class="btn btn-primary">Подробнее</a>
                </div>
            </div>
            
        <?php endforeach; ?>
    </div>
</section>

<?php
include "footer.php";
?>