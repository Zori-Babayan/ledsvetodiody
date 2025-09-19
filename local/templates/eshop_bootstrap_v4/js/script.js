document.addEventListener('DOMContentLoaded', function () {
    // Находим элементы
    const dropdownToggle = document.querySelector('.contact__left--show-phone');
    const dropdownMenu = document.querySelector('.contact__left--ul');

    // Проверяем, что элементы существуют
    if (dropdownToggle && dropdownMenu) {
        // Обработчик клика по кнопке
        dropdownToggle.addEventListener('click', function (e) {
            e.preventDefault();

            // Переключаем состояние меню
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            dropdownMenu.classList.toggle('show');
        });

        // Закрытие при клике вне меню
        document.addEventListener('click', function (e) {
            if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownToggle.setAttribute('aria-expanded', 'false');
                dropdownMenu.classList.remove('show');
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const burgerBtn = document.querySelector('.top-links__burger');
    const mobileMenu = document.querySelector('.top-links__ul');

    if (burgerBtn && mobileMenu) {
        burgerBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileMenu.classList.toggle('active');
        });
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function() {
        if (mobileMenu && mobileMenu.classList.contains('active')) {
            mobileMenu.classList.remove('active');
        }
    });

    // Prevent menu from closing when clicking inside
    if (mobileMenu) {
        mobileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }

    // Account dropdown toggle
    const accountBtn = document.querySelector('#account .dropdown-toggle');
    const accountMenu = document.querySelector('#account .dropdown-menu');

    if (accountBtn && accountMenu) {
        accountBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            accountMenu.classList.toggle('show');
        });
    }

    // Close dropdowns when window resizes above mobile breakpoint
    window.addEventListener('resize', function() {
        if (window.innerWidth > 767) {
            if (mobileMenu && mobileMenu.classList.contains('active')) {
                mobileMenu.classList.remove('active');
            }
            if (accountMenu && accountMenu.classList.contains('show')) {
                accountMenu.classList.remove('show');
            }
        }
    });
});
