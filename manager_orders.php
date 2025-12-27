<?php 
include 'template/head.php';
include 'template/nav.php';

$mysqli = new mysqli("localhost", "root", "", "avtomagazin");

if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

$query = "SELECT p.*, c.name AS category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.is_available = 1";
$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров</title>
    <!-- Подключаем Bootstrap 5 -->
    <link href="cdn.jsdelivr.net" rel="stylesheet">

</head>
<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Каталог запчастей</h1>
        <p class="text-muted">Только качественные детали для вашего авто</p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($item = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card h-100 product-card shadow-sm">
                        
                        <div class="card-img-wrapper">
                            <span class="category-badge">
                                <?= htmlspecialchars($item['category_name'] ?? 'Запчасти') ?>
                            </span>
                           
                            <img src="<?= !empty($item['image']) ? $item['image'] : 'via.placeholder.com' ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">
                                <?= htmlspecialchars($item['name']) ?>
                            </h5>
                            <p class="card-text text-muted flex-grow-1" style="font-size: 0.9rem;">
                                <?= mb_strimwidth(htmlspecialchars($item['description']), 0, 85, "...") ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="price-tag">
                                    <?= number_format($item['price'], 0, '.', ' ') ?> <small>₽</small>
                                </div>
                                <a href="product_details.php?id=<?= $item['id'] ?>" 
                                   class="btn btn-outline-primary btn-sm btn-view">
                                    Детали
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-light shadow-sm">Товары временно отсутствуют.</div>
            </div>
        <?php endif; ?>
    </div>
</div>


</body>
</html>
