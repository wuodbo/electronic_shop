<?php
include 'header.php';
$id = $_GET['id'];

$product = $connect->query("SELECT * FROM products WHERE id = '$id'")->fetch_assoc();
?>
 
<div class="container">
    <h2>Обновить товар</h2>
<form action="./scripts/update_product.php?id=<?php echo $product['id']?>" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Название</label>
    <input type="text" name="name" id="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Цена</label>
    <input type="number" name="price" id="price" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Описание</label>
    <br>
     <textarea id="description" name="description" required></textarea>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Изображение</label>
    <input type="file" id="image" name="image" required>
  </div>
 
  <button type="submit" class="btn btn-primary">Обновить</button>
</form>
    
    <a href="product.php?id=<?php echo $product['id']?>" class="back-link">← Назад к товару</a>
</div>

<?php
include 'footer.php';
?>