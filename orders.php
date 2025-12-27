<?php 
include 'template/head.php';
include 'template/nav.php';

$mysqli = new mysqli("localhost", "root", "", "avtomagazin");

if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}


$query = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    <link href="cdn.jsdelivr.net" rel="stylesheet">
 
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold">История заказов</h1>
            <p class="text-muted">Управляйте своими покупками и отслеживайте статус</p>
        </div>
        <a href="index.php" class="btn btn-primary">Вернуться в магазин</a>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle bg-white shadow-sm rounded-3 overflow-hidden">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID Заказа</th>
                                <th>Дата</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th class="text-end pe-4">Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">#<?= $order['id'] ?></td>
                                    <td class="order-date"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td class="fw-bold text-primary"><?= number_format($order['total_price'], 0, '.', ' ') ?> ₽</td>
                                    <td>
                                        <span class="status-badge <?= $order['status'] == 'completed' ? 'status-completed' : 'status-pending' ?>">
                                            <?= $order['status'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-secondary">Просмотр</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-md-none">
                    <?php 
                    $result->data_seek(0); 
                    while ($order = $result->fetch_assoc()): 
                    ?>
                        <div class="card order-card mb-3 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Заказ #<?= $order['id'] ?></span>
                                    <span class="status-badge <?= $order['status'] == 'completed' ? 'status-completed' : 'status-pending' ?>">
                                        <?= $order['status'] ?>
                                    </span>
                                </div>
                                <div class="text-muted small mb-3"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></div>
                              
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="text-center py-5">
                    <img src="cdn-icons-png.flaticon.com" width="80" class="mb-3 opacity-50" alt="Пусто">
                    <h4>Заказов пока нет</h4>
                    <p class="text-muted">Самое время что-нибудь выбрать в нашем каталоге!</p>
                    <a href="catalog.php" class="btn btn-primary mt-3">Перейти к покупкам</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
