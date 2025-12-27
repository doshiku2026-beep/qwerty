<?php
include 'template/head.php';
include 'template/nav.php';

$mysqli = new mysqli("localhost", "root", "", "avtomagazin");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $mysqli->real_escape_string($_POST['name']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $image = $mysqli->real_escape_string($_POST['image']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $sql = "INSERT INTO products (name, description, price, category_id, image, is_available) 
            VALUES ('$name', '$description', $price, $category_id, '$image', $is_available)";

    if ($mysqli->query($sql)) {
        echo "<div class='alert alert-success'>Товар успешно добавлен!</div>";
    } else {
        echo "<div class='alert alert-danger'>Ошибка: " . $mysqli->error . "</div>";
    }
}


$categories = $mysqli->query("SELECT * FROM categories");
?>


    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Добавить новый товар</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Название товара</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category_id" class="form-select" required>
                                <?php while($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Описание</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Цена (₽)</label>
                            <input type="number" name="price" step="0.01" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ссылка на изображение</label>
                            <input type="text" name="image" class="form-control" placeholder="https://example.com/img.jpg">
                        </div>

                    

                        <button type="submit" class="btn btn-primary w-100">Сохранить товар</button>
                    </form>
                </div>
          
        </div>
    </div>
</div>
