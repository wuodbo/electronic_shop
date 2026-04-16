<?php
include "header.php";

$id = $_GET['id'];
$product = $connect->query("SELECT * FROM products WHERE id = '$id'")->fetch_assoc();
?>

<section class="product-page">
    <div class="tovar-img-page">
        <img src="./img/<?php echo $product['photo'] ?>" alt="" width="450px" height="450">
    </div>
    
    <div class="tovar-info-page">
        <h1><?php echo $product['name'] ?></h1>

        <p><b>Описание</b></p>
        <p><?php echo $product['description'] ?></p>
        
        <div class="price">
            <?php echo $product['price'] ?>руб.
        </div>
        
        <ul>
            <p class="paragraph">Действия для администраторов</p>
            <li><a href="form_update_product.php?id=<?php echo $product['id'] ?>">Обновить</a></li>
            <li>
                <a href="./scripts/delete.php?id=<?php echo $product['id']; ?>" 
                   onclick="return confirm('Удалить товар?');">
                    Удалить
                </a>
            </li>
        </ul>

        <button id="buyBtn">Купить</button>
    </div>
</section>

<script>
    const btn = document.getElementById('buyBtn');
    const title = document.querySelector('h1');
    btn.addEventListener('click', (e) => {
        alert(`Поздравляем с покупкой ${title.textContent}!`);
    });
</script>

<?php
include "footer.php";
?>