<?php
session_start();
require_once 'config.php';

$currentUser = getCurrentUser($pdo);

if (isset($_GET['update_cart_count'])) {
    ob_start();
    $cartCount = array_sum($_SESSION['cart'] ?? []);
    echo "<span id='cart-count'>$cartCount</span>";
    ob_end_flush();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    try {
        if ($_POST['action'] === 'add_to_cart') {
            $id = (int)$_POST['id'];
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
            echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'])]);
            exit;
        }
        
        if ($_POST['action'] === 'remove_from_cart') {
            $id = (int)$_POST['id'];
            unset($_SESSION['cart'][$id]);
            echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
            exit;
        }
        
        if ($_POST['action'] === 'checkout') {
            $_SESSION['order_success'] = true;
            $_SESSION['cart'] = [];
            echo json_encode(['success' => true]);
            exit;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$parts = getParts($pdo, $category, $search);


$categoryImages = [
    'ram' => [
        'c:\OpenServer\domains\practic\photo\operat.webp',
        'c:\OpenServer\domains\practic\photo\op2.webp',
        'c:\OpenServer\domains\practic\photo\op3.jpg',
        'c:\OpenServer\domains\practic\photo\op4.webp',
        'c:\OpenServer\domains\practic\photo\op5.webp'
    ],
    'ssd' => [
        'c:\OpenServer\domains\practic\photo\nvme.webp',
        'c:\OpenServer\domains\practic\photo\nvme2.webp',
        'c:\OpenServer\domains\practic\photo\nvme3.jpg',
        'c:\OpenServer\domains\practic\photo\nvme4.webp',
        'c:\OpenServer\domains\practic\photo\nveme5.webp'
    ],
    'battery' => [
        'c:\OpenServer\domains\practic\photo\bp.webp',
        'c:\OpenServer\domains\practic\photo\bp2.webp',
        'c:\OpenServer\domains\practic\photo\bp3.webp',
        'c:\OpenServer\domains\practic\photo\bp4.webp',
        'c:\OpenServer\domains\practic\photo\bp5.webp'
    ],
    'cpu' => [
        'c:\OpenServer\domains\practic\photo\cp.webp',
        'c:\OpenServer\domains\practic\photo\cpu2.jpg',
        'c:\OpenServer\domains\practic\photo\cpu3.webp',
        'c:\OpenServer\domains\practic\photo\cpu4.jpg',
        'c:\OpenServer\domains\practic\photo\cpu5.webp'
    ],
    'keyboard' => [
        'c:\OpenServer\domains\practic\photo\klava.webp',
        'c:\OpenServer\domains\practic\photo\klava2.webp',
        'c:\OpenServer\domains\practic\photo\klava3.webp',
        'c:\OpenServer\domains\practic\photo\klava4.jpg',
        'c:\OpenServer\domains\practic\photo\klava5.webp'
    ]
];

$imageIndexCounter = [
    'ram' => 0, 'ssd' => 0, 'battery' => 0, 'cpu' => 0, 'keyboard' => 0
];

function getProductImage($category, &$imageIndexCounter, $categoryImages) {
    if (isset($categoryImages[$category])) {
        $images = $categoryImages[$category];
        $index = $imageIndexCounter[$category] % count($images);
        $imageIndexCounter[$category]++;
        return $images[$index];
    }
    return 'default.webp';
}

function getWebImagePath($filePath) {
    $webPath = str_replace('C:\OpenServer\domains\practic\photo\\', '', $filePath);
    $webPath = str_replace('\\', '/', $webPath);
    return '/photo/' . basename($webPath);
}

function getCartProductImage($partId, $category, $categoryImages) {
    if (isset($categoryImages[$category])) {
        $images = $categoryImages[$category];
        $index = $partId % count($images);
        return $images[$index];
    }
    return 'default.webp';
}

function getCarouselItems($pdo, $categoryImages) {
    $carouselItems = [];
    $categories = ['ram', 'ssd', 'battery', 'cpu', 'keyboard'];
    
    foreach ($categories as $category) {
        $stmt = $pdo->prepare("SELECT * FROM parts WHERE category = ? AND stock > 0 ORDER BY RAND() LIMIT 1");
        $stmt->execute([$category]);
        $item = $stmt->fetch();
        
        if ($item) {
            $item['image'] = getCartProductImage($item['id'], $category, $categoryImages);
            $carouselItems[] = $item;
        }
    }
    
    $stmt = $pdo->prepare("SELECT * FROM parts WHERE stock > 0 ORDER BY RAND() LIMIT 3");
    $stmt->execute();
    $randomItems = $stmt->fetchAll();
    
    foreach ($randomItems as $item) {
        $item['image'] = getCartProductImage($item['id'], $item['category'], $categoryImages);
        $carouselItems[] = $item;
    }
    
    return $carouselItems;
}

$cartItems = [];
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $part = $pdo->prepare("SELECT * FROM parts WHERE id = ?");
        $part->execute([$id]);
        $item = $part->fetch();
        if ($item) {
            $item['quantity'] = $qty;
            $item['subtotal'] = $item['price'] * $qty;
            $cartItems[] = $item;
            $total += $item['subtotal'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaptopParts.ru - Комплектующие для ноутбуков</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="<?= !empty($category) ? 'category-page' : '' ?>">
    <header class="header">
        <div class="container">
            <div class="nav">
                <div class="logo">
                    <i class="fas fa-laptop"></i>
                    <span>LaptopParts.ru</span>
                </div>
                <div class="search-box">
                    <form method="GET" class="search-form">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Поиск RAM, SSD, батарея...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="user-menu">
    <?php if ($currentUser): ?>
        <!-- 👤 ПОЛЬЗОВАТЕЛЬ ВОШЕЛ -->
        <div class="user-profile" onclick="toggleCart()">
            <i class="fas fa-user-circle"></i>
            <span>Привет, <?= htmlspecialchars($currentUser['name']) ?>!</span>
            <span id="cart-count"><?= array_sum($_SESSION['cart'] ?? []) ?></span>
        </div>
        <a href="auth.php?action=logout" class="logout-btn" title="Выйти">
            <i class="fas fa-sign-out-alt"></i> Выйти
        </a>
    <?php else: ?>
        <!-- 🚫 ГОСТЬ (не авторизован) -->
        <div class="cart-icon" onclick="toggleCart()">
            <i class="fas fa-shopping-cart"></i>
            <span id="cart-count"><?= array_sum($_SESSION['cart'] ?? []) ?></span>
        </div>
        <a href="login.php" class="login-btn">Войти</a>
        <a href="register.php" class="register-btn">Регистрация</a>
    <?php endif; ?>
</div>

            </div>
            <div class="categories">
                <a href="?category=ram" class="<?= $category === 'ram' ? 'active' : '' ?>">RAM</a>
                <a href="?category=ssd" class="<?= $category === 'ssd' ? 'active' : '' ?>">SSD</a>
                <a href="?category=battery" class="<?= $category === 'battery' ? 'active' : '' ?>">Батареи</a>
                <a href="?category=cpu" class="<?= $category === 'cpu' ? 'active' : '' ?>">Процессоры</a>
                <a href="?category=keyboard" class="<?= $category === 'keyboard' ? 'active' : '' ?>">Клавиатуры</a>
                <a href="?" class="<?= empty($category) ? 'active' : '' ?>">Все</a>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            
            <?php if (empty($category)): ?>
            <section class="carousel-section">
                <div class="carousel-container">
                    <div class="carousel-title">
                        <h2><i class="fas fa-star"></i> Популярные товары</h2>
                        <p>Лучшие предложения этой недели</p>
                    </div>
                    <div class="carousel-wrapper">
                        <div class="carousel-track" id="carouselTrack">
                            <?php 
                            $carouselItems = getCarouselItems($pdo, $categoryImages);
                            foreach ($carouselItems as $item): 
                                $carouselImagePath = getWebImagePath($item['image']);
                            ?>
                            <div class="carousel-item" data-id="<?= $item['id'] ?>">
                                <div class="carousel-card">
                                    <div class="carousel-image">
                                        <img src="<?= $carouselImagePath ?>" 
                                             alt="<?= htmlspecialchars($item['name']) ?>"
                                             onerror="this.src='https://via.placeholder.com/400x300/667eea/ffffff?text=<?= urlencode(substr($item['name'], 0, 20)) ?>'">
                                        <div class="carousel-badge">Спецпредложение</div>
                                        <div class="carousel-overlay">
                                            <button class="carousel-add-to-cart" data-id="<?= $item['id'] ?>">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="carousel-info">
                                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                                        <div class="carousel-price"><?= number_format($item['price'], 0, ',', ' ') ?> ₽</div>
                                        <div class="carousel-category"><?= strtoupper($item['category']) ?></div>
                                        <a href="?category=<?= $item['category'] ?>" class="carousel-view-more">
                                            <i class="fas fa-arrow-right"></i> В категорию
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-btn carousel-btn-prev" id="carouselPrev">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="carousel-btn carousel-btn-next" id="carouselNext">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="carousel-dots" id="carouselDots"></div>
                </div>
            </section>
            <?php endif; ?>
            <section id="products" class="products-grid">
                <div class="section-header">
                    <h1 class="section-title">
                        <?php if ($category): ?>
                            <i class="fas <?= 
                                $category === 'ram' ? 'fa-memory' : 
                                ($category === 'ssd' ? 'fa-hdd' : 
                                ($category === 'battery' ? 'fa-battery-full' : 
                                ($category === 'cpu' ? 'fa-microchip' : 
                                ($category === 'keyboard' ? 'fa-keyboard' : 'fa-laptop')))) ?>"></i>
                            Категория: <?= ucfirst($category) ?>
                        <?php else: ?>
                            <i class="fas fa-laptop"></i> Комплектующие для ноутбуков
                        <?php endif; ?>
                    </h1>
                    <div class="section-info">
                        <span class="product-count"><?= count($parts) ?> товаров</span>
                        <?php if ($search): ?>
                            <span class="search-query">По запросу: "<?= htmlspecialchars($search) ?>"</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (empty($parts)): ?>
                    <div class="no-results">
                        <i class="fas fa-search fa-4x"></i>
                        <h2>Ничего не найдено</h2>
                        <p>Попробуйте изменить запрос поиска или выбрать другую категорию</p>
                        <a href="?" class="btn-back">Вернуться на главную</a>
                    </div>
                <?php else: ?>
                    <div class="products" id="products-list">
                        <?php foreach ($parts as $part): 
                            $imageFile = getProductImage($part['category'], $imageIndexCounter, $categoryImages);
                            $imagePath = getWebImagePath($imageFile);
                        ?>
                        <div class="product-card" data-id="<?= $part['id'] ?>">
                            <div class="product-image">
                                <img src="<?= $imagePath ?>" 
                                     alt="<?= htmlspecialchars($part['name']) ?>"
                                     onerror="this.src='https://via.placeholder.com/400x300/667eea/ffffff?text=<?= urlencode(substr($part['name'], 0, 20)) ?>'">
                                <div class="product-badges">
                                    <div class="category-badge"><?= strtoupper($part['category']) ?></div>
                                    <?php if ($part['stock'] > 0 && $part['stock'] < 5): ?>
                                        <div class="stock-badge">Осталось мало!</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-overlay">
                                    <button class="quick-view" data-id="<?= $part['id'] ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?= htmlspecialchars($part['name']) ?></h3>
                                <div class="product-meta">
                                    <div class="stock-status <?= $part['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                                        <i class="fas <?= $part['stock'] > 0 ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                        <?= $part['stock'] > 0 ? 'В наличии' : 'Нет в наличии' ?>
                                    </div>
                                    <div class="stock-count">
                                        <?= $part['stock'] > 0 ? $part['stock'] . ' шт.' : '' ?>
                                    </div>
                                </div>
                                <div class="price-container">
                                    <div class="price"><?= number_format($part['price'], 0, ',', ' ') ?> ₽</div>
                                    <?php if ($part['stock'] > 0): ?>
                                        <button class="add-to-cart" data-id="<?= $part['id'] ?>">
                                            <i class="fas fa-cart-plus"></i> 
                                            <span>В корзину</span>
                                        </button>
                                    <?php else: ?>
                                        <button class="add-to-cart disabled" disabled>
                                            <i class="fas fa-clock"></i>
                                            <span>Ожидается</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <div class="product-features">
                                    <div class="feature">
                                        <i class="fas fa-shipping-fast"></i>
                                        <span>Бесплатная доставка</span>
                                    </div>
                                    <div class="feature">
                                        <i class="fas fa-shield-alt"></i>
                                        <span>Гарантия 12 мес.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="pagination">
                        <a href="#" class="page-nav disabled"><i class="fas fa-chevron-left"></i> Назад</a>
                        <div class="page-numbers">
                            <a href="#" class="page-number active">1</a>
                            <a href="#" class="page-number">2</a>
                            <a href="#" class="page-number">3</a>
                            <span class="page-dots">...</span>
                            <a href="#" class="page-number">10</a>
                        </div>
                        <a href="#" class="page-nav">Далее <i class="fas fa-chevron-right"></i></a>
                    </div>
                <?php endif; ?>
            </section>

            <?php if (isset($_SESSION['order_success'])): ?>
            <div id="success" class="success-message">
                <i class="fas fa-check-circle"></i>
                <h2>Заказ успешно оформлен!</h2>
                <p>Спасибо за покупку! Номер заказа будет отправлен на email.</p>
                <?php unset($_SESSION['order_success']); ?>
            </div>
            <?php endif; ?>
        </div>
    </main>


    <!-- Cart Sidebar -->
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
        <h2><i class="fas fa-shopping-cart"></i> Корзина (<span id="cart-total-items"><?= count($cartItems) ?></span>)</h2>
        <button class="close-cart" onclick="toggleCart()">&times;</button>
    </div>
    <div class="cart-items" id="cart-items">
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-3x"></i>
                <p>Ваша корзина пуста</p>
                <a href="#products" class="continue-shopping" onclick="toggleCart()">Продолжить покупки</a>
            </div>
        <?php else: ?>
            <?php foreach ($cartItems as $item): 
                $cartImageFile = getCartProductImage($item['id'], $item['category'], $categoryImages);
                $cartImagePath = getWebImagePath($cartImageFile);
            ?>
            <div class="cart-item" data-product-id="<?= $item['id'] ?>">
                <img src="<?= $cartImagePath ?>" 
                     alt="<?= htmlspecialchars($item['name']) ?>"
                     onerror="this.src='https://via.placeholder.com/80x80/667eea/ffffff?text=<?= urlencode(substr($item['name'], 0, 8)) ?>'">
                <div class="item-info">
                    <h4><?= htmlspecialchars($item['name']) ?></h4>
                    <p><?= number_format($item['price'], 0, ',', ' ') ?> ₽ × <span class="quantity"><?= $item['quantity'] ?></span></p>
                </div>
                <div class="item-total"><?= number_format($item['subtotal'], 0, ',', ' ') ?> ₽</div>
                <button class="remove-item" data-id="<?= $item['id'] ?>" title="Удалить">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($cartItems)): ?>
    <div class="cart-footer">
        <div class="total">
            <strong>Итого: <span id="cart-total-price"><?= number_format($total, 0, ',', ' ') ?></span> ₽</strong>
        </div>
        <button class="checkout-btn" onclick="checkoutCart()">
            <i class="fas fa-credit-card"></i> Оформить заказ
        </button>
    </div>
    <?php endif; ?>
</div>


    <!-- ✅ JavaScript для слайдера -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
    initCart();
});

function initCart() {
    // ✅ Удаление товара из корзины
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            e.preventDefault();
            const removeBtn = e.target.closest('.remove-item');
            const productId = removeBtn.dataset.id;
            const cartItem = removeBtn.closest('.cart-item');
            
            removeFromCart(productId, cartItem, removeBtn);
        }
        
        // ✅ Добавление в корзину
        if (e.target.closest('.add-to-cart') && !e.target.closest('.add-to-cart').disabled) {
            e.preventDefault();
            const addBtn = e.target.closest('.add-to-cart');
            const productId = addBtn.dataset.id;
            addToCart(productId, addBtn);
        }
        
        // ✅ Добавление из карусели
        if (e.target.closest('.carousel-add-to-cart')) {
            e.preventDefault();
            const addBtn = e.target.closest('.carousel-add-to-cart');
            const productId = addBtn.dataset.id;
            addToCart(productId, addBtn);
        }
    });
}

function removeFromCart(productId, cartItemElement, button) {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove_from_cart&id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // ✅ Удаляем элемент из DOM
            cartItemElement.style.opacity = '0';
            cartItemElement.style.transform = 'translateX(-30px)';
            
            setTimeout(() => {
                cartItemElement.remove();
                
                // ✅ Обновляем счетчики
                updateCartCounters(data.count);
                
                // ✅ Проверяем, пуста ли корзина
                checkEmptyCart();
            }, 300);
            
            // ✅ Анимация кнопки
            button.innerHTML = '<i class="fas fa-check"></i>';
            button.style.background = '#27ae60';
        } else {
            alert('Ошибка при удалении товара');
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Ошибка соединения');
    });
}

function addToCart(productId, button) {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add_to_cart&id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // ✅ Обновляем счетчики
            updateCartCounters(data.count);
            
            // ✅ Анимация кнопки
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Добавлено!';
            button.style.background = '#27ae60';
            
            setTimeout(() => {
                button.innerHTML = originalText;
                button.style.background = '';
            }, 2000);
        }
    })
    .catch(error => console.error('Ошибка:', error));
}

function checkoutCart() {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=checkout'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {

            document.getElementById('cart-items').innerHTML = `
                <div class="empty-cart">
                    <i class="fas fa-check-circle fa-3x" style="color: #27ae60;"></i>
                    <p>Заказ успешно оформлен!</p>
                    <a href="#products" class="continue-shopping" onclick="toggleCart()">Продолжить покупки</a>
                </div>
            `;
            document.querySelector('.cart-footer').remove();
            updateCartCounters(0);
            toggleCart();
        }
    })
    .catch(error => console.error('Ошибка:', error));
}

function updateCartCounters(count) {
    document.querySelectorAll('#cart-count, #cart-total-items').forEach(el => {
        el.textContent = count;
    });
    
    const cartIcon = document.querySelector('.cart-icon, .user-info');
    if (count === 0) {
        cartIcon.classList.remove('has-items');
    } else {
        cartIcon.classList.add('has-items');
    }
}

function checkEmptyCart() {
    const cartItems = document.querySelectorAll('.cart-item');
    if (cartItems.length === 0) {
        document.getElementById('cart-items').innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-3x"></i>
                <p>Ваша корзина пуста</p>
                <a href="#products" class="continue-shopping" onclick="toggleCart()">Продолжить покупки</a>
            </div>
        `;
        document.querySelector('.cart-footer').remove();
    }
}

function toggleCart() {
    document.getElementById('cart-sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}

function initCarousel() {
}

    </script>
</body>
</html>
