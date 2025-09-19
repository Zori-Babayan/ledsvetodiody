import OverlayMenu from './OverlayMenu.js';
import defineScrollBarWidthCSSVar from './defineScrollBarWidthCSSVar.js'
import './NavSwiper.js';
import './BorderedGridScroll.js'
import SelectCollection from "./SelectCollection.js";
/* import ThemeSwitcher from './ThemeSwitcher.js'; */

const container = document.querySelector('.bordered-grid');
const scrollIcon = document.getElementById('scroll-icon');


// Проверяем, существуют ли элементы перед добавлением обработчиков событий
if (container && scrollIcon) {
    scrollIcon.addEventListener('click', () => {
        container.scrollTo({
            left: container.scrollWidth,
            behavior: 'smooth'
        });
        container.addEventListener('scroll', checkScrollEnd);
    });

    function checkScrollEnd() {
        if (container.scrollLeft + container.clientWidth >= container.scrollWidth) {
            scrollIcon.classList.add('visually-hidden');
            container.removeEventListener('scroll', checkScrollEnd);
        }
    }
}


class ThemeSwitcher {
    selectors = {
        switchThemeButton: '[data-js-theme-switcher]',
    }

    themes = {
        dark: 'dark',
        light: 'light',
    }

    stateClasses = {
        isDarkTheme: 'is-dark-theme',
    }

    storageKey = 'theme'

    constructor() {
        this.switchThemeButtonElements = document.querySelectorAll(this.selectors.switchThemeButton)
        this.setInitialTheme()
        this.bindEvents()
    }

    get isDarkThemeCached() {
        return localStorage.getItem(this.storageKey) === this.themes.dark
    }

    setInitialTheme() {
        const isDark = this.isDarkThemeCached
        document.documentElement.classList.toggle(
            this.stateClasses.isDarkTheme,
            isDark
        )

        // Обновляем состояние всех переключателей
        this.switchThemeButtonElements.forEach(button => {
            const checkbox = button.querySelector('input[type="checkbox"]')
            if (checkbox) {
                checkbox.checked = isDark
            }
        })
    }

    onClick = (event) => {
        const isDark = !this.isDarkThemeCached
        localStorage.setItem(this.storageKey, isDark ? this.themes.dark : this.themes.light)
        document.documentElement.classList.toggle(this.stateClasses.isDarkTheme, isDark)

        // Синхронизируем все переключатели
        this.switchThemeButtonElements.forEach(button => {
            const checkbox = button.querySelector('input[type="checkbox"]')
            if (checkbox) {
                checkbox.checked = isDark
            }
        })
    }

    bindEvents() {
        this.switchThemeButtonElements.forEach(button => {
            button.addEventListener('click', this.onClick)
        })
    }
}

new ThemeSwitcher()
new OverlayMenu()
new SelectCollection()

defineScrollBarWidthCSSVar()



const scrollToTopBtn = document.getElementById('scrollToTopBtn');

// Показываем/скрываем кнопку при скролле
window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        scrollToTopBtn.classList.add('visible');
    } else {
        scrollToTopBtn.classList.remove('visible');
    }
});

// Плавный скролл наверх при клике
scrollToTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});



// Cookie функции
function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? decodeURIComponent(match[2]) : null;
}

function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + days * 864e5);
    const expires = "expires=" + date.toUTCString();
    document.cookie = name + "=" + encodeURIComponent(value) + ";" + expires + ";path=/";
}

window.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.cookie-alert');
    const inner = document.querySelector('.cookie-alert__inner');
    const button = container?.querySelector('.cookie-alert__btn');
    const text = container?.querySelector('.cookie-alert__text');

    if (!container || !button || !text) return;

    if (!getCookie('cookie_alert')) {
        container.style.display = 'flex';
    }

    button.addEventListener('click', function () {
        text.innerHTML = 'Спасибо!';
        inner.style.background = 'rgba(2, 177, 40, 0.95)';
        button.style.display = 'none';
        setCookie('cookie_alert', 'true', 30);
        setTimeout(() => {
            container.style.display = 'none';
        }, 3000);
    });
});



