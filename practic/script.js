// Глобальная корзина синхронизируется с PHP $_SESSION
let cart = {};

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount(); // Загружаем актуальный счетчик с сервера
    initAddToCartButtons(); // Подключаем кнопки "В корзину"
    initCarousel(); // Инициализируем слайдер
});

// 🔄 Обновление счетчика корзины с сервера (PHP $_SESSION)
function updateCartCount() {
    fetch(window.location.href + '?update_cart_count=1')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newCount = doc.querySelector('#cart-count')?.textContent || '0';
            document.querySelectorAll('#cart-count').forEach(el => {
                el.textContent = newCount;
            });
        })
        .catch(err => console.log('Не удалось обновить счетчик:', err));
}

// 🛒 Добавление в корзину для ВСЕХ кнопок
function initAddToCartButtons() {
    // Обычные товары + карусель
    document.querySelectorAll('.add-to-cart, .carousel-add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (this.classList.contains('disabled')) return;
            
            const productId = this.dataset.id;
            addToCart(productId, this);
        });
    });
}

// ➕ AJAX добавление в корзину (PHP $_SESSION)
function addToCart(id, button) {
    const formData = new FormData();
    formData.append('action', 'add_to_cart');
    formData.append('id', id);
    
    // Анимация кнопки
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;
    
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        // Обновляем счетчик с сервера
        updateCartCount();
        
        // Меняем кнопку на галочку
        button.innerHTML = '<i class="fas fa-check"></i> Добавлено!';
        button.style.background = '#28a745';
        
        // Возвращаем кнопку через 2 сек
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.style.background = '';
            button.disabled = false;
        }, 2000);
        
        showNotification('Товар добавлен в корзину!');
    })
    .catch(error => {
        console.error('Ошибка:', error);
        button.innerHTML = originalHTML;
        button.disabled = false;
        showNotification('Ошибка добавления', 'error');
    });
}

// 🔔 Уведомления
function showNotification(message, type = 'success') {
    // Удаляем старые
    document.querySelectorAll('.notification').forEach(n => n.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'}"></i>
        ${message}
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 10);
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// 🛍️ Переключение корзины
function toggleCart() {
    document.getElementById('cart-sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}

// 🎠 КАРУСЕЛЬ (упрощенная рабочая версия)
function initCarousel() {
    const carouselTrack = document.getElementById('carouselTrack');
    if (!carouselTrack) return;
    
    const slides = carouselTrack.querySelectorAll('.carousel-item');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    const dotsContainer = document.getElementById('carouselDots');
    
    if (slides.length === 0) return;
    
    let currentIndex = 0;
    let slideWidth = 360; // Базовая ширина слайда + gap
    let maxIndex = Math.max(0, slides.length - 3); // Максимум 3 видимых слайда
    
    // Создание точек
    function createDots() {
        dotsContainer.innerHTML = '';
        for (let i = 0; i <= maxIndex; i++) {
            const dot = document.createElement('button');
            dot.className = `carousel-dot ${i === 0 ? 'active' : ''}`;
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
    }
    
    // Пересчет размеров
    function calculateSizes() {
        const firstSlide = slides[0];
        if (firstSlide) {
            slideWidth = firstSlide.offsetWidth + 20; // ширина + gap
            maxIndex = Math.max(0, slides.length - 3);
            updateSlider();
            createDots();
        }
    }
    
    // Обновление слайдера
    function updateSlider() {
        const translateX = -currentIndex * slideWidth;
        carouselTrack.style.transform = `translateX(${translateX}px)`;
        
        // Обновление кнопок
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= maxIndex;
        
        // Обновление точек
        const dots = dotsContainer.querySelectorAll('.carousel-dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    
    // Навигация
    function goToSlide(index) {
        currentIndex = Math.max(0, Math.min(index, maxIndex));
        updateSlider();
    }
    
    // Следующий слайд
    function nextSlide() {
        if (currentIndex < maxIndex) {
            currentIndex++;
            updateSlider();
        }
    }
    
    // Предыдущий слайд
    function prevSlide() {
        if (currentIndex > 0) {
            currentIndex--;
            updateSlider();
        }
    }
    
    // Обработчики событий
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Touch свайпы
    let startX = 0;
    carouselTrack.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });
    carouselTrack.addEventListener('touchend', (e) => {
        const endX = e.changedTouches[0].clientX;
        const diff = startX - endX;
        if (Math.abs(diff) > 50) {
            if (diff > 0) nextSlide();
            else prevSlide();
        }
    });
    
    // Автопрокрутка
    let autoPlay = setInterval(nextSlide, 4000);
    
    // Пауза при hover
    const carouselWrapper = document.querySelector('.carousel-wrapper');
    carouselWrapper.addEventListener('mouseenter', () => clearInterval(autoPlay));
    carouselWrapper.addEventListener('mouseleave', () => {
        autoPlay = setInterval(nextSlide, 4000);
    });
    
    // Адаптация при изменении размера окна
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(calculateSizes, 250);
    });
    
    // Инициализация
    calculateSizes();
}

