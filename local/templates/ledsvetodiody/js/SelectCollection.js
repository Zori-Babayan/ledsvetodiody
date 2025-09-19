class BaseComponent {
  constructor() {
    if (this.constructor === BaseComponent) {
      throw new Error('Невозможно создать экземпляр абстрактного класса BaseComponent!')
    }
  }

  getProxyState(initialState) {
    return new Proxy(initialState, {
      get: (target, prop) => {
        return target[prop]
      },
      set: (target, prop, newValue) => {
        const oldValue = target[prop]

        target[prop] = newValue

        if (newValue !== oldValue) {
          this.updateUI()
        }

        return true
      },
    })
  }

  /**
   * Перерисовка UI в ответ на обновление состояния
   */
  updateUI() {
    throw new Error('Необходимо реализовать метод updateUI!')
  }
}

//utils
const pxToRem = (pixels) => {
  const htmlElementFontSize = parseInt(
      getComputedStyle(document.documentElement).fontSize
  )

  return pixels / htmlElementFontSize
}

const MatchMedia = {
  mobile: window.matchMedia(`(width <= ${pxToRem(767)}rem)`),
}

const rootSelector = '[data-js-select]'

class Select extends BaseComponent {
  selectors = {
    root: rootSelector,
    originalControl: '[data-js-select-original-control]',
    button: '[data-js-select-button]',
    dropdown: '[data-js-select-dropdown]',
    option: '[data-js-select-option]',
  }

  stateClasses = {
    isExpanded: 'is-expanded',
    isSelected: 'is-selected',
    isCurrent: 'is-current',
    isOnTheLeftSide: 'is-on-the-left-side',
    isOnTheRightSide: 'is-on-the-right-side',
  }

  initialState = {
    isExpanded: false,
    currentOptionIndex: null,
    selectedOptionElement: null,
  }

  constructor(rootElement) {
    super()
    this.rootElement = rootElement
    this.originalControlElement = this.rootElement.querySelector(this.selectors.originalControl)
    this.buttonElement = this.rootElement.querySelector(this.selectors.button)
    this.dropdownElement = this.rootElement.querySelector(this.selectors.dropdown)
    this.optionElements = this.dropdownElement.querySelectorAll(this.selectors.option)

    // Находим выбранную опцию на основе текущего URL
    const selectedOptionIndex = this.findSelectedOptionIndexByURL();

    this.state = this.getProxyState({
      ...this.initialState,
      currentOptionIndex: selectedOptionIndex,
      selectedOptionElement: this.optionElements[selectedOptionIndex],
    })

    // Обновляем оригинальный select
    this.originalControlElement.selectedIndex = selectedOptionIndex;

    // Немедленно обновляем UI чтобы показать правильный выбранный вариант
    this.updateUI();

    setTimeout(this.fixDropdownPosition, 500)
    this.updateTabIndexes()
    this.bindEvents()
  }

  // Метод для поиска индекса опции, соответствующей текущему URL
  findSelectedOptionIndexByURL() {
    const currentURL = window.location.href;

    // Проверяем каждую опцию на соответствие текущему URL
    for (let i = 0; i < this.optionElements.length; i++) {
      const option = this.optionElements[i];
      const optionValue = option.getAttribute('data-value');

      if (optionValue && currentURL.includes(optionValue)) {
        return i;
      }
    }

    // Если не нашли совпадение, используем значение по умолчанию
    return this.originalControlElement.selectedIndex;
  }

  updateUI() {
    const {
      isExpanded,
      currentOptionIndex,
      selectedOptionElement,
    } = this.state

    const newSelectedOptionValue = selectedOptionElement ? selectedOptionElement.textContent.trim() : '';

    const updateOriginalControl = () => {
      if (this.originalControlElement && currentOptionIndex !== null) {
        this.originalControlElement.selectedIndex = currentOptionIndex;
      }
    }

    const updateButton = () => {
      if (this.buttonElement && newSelectedOptionValue) {
        this.buttonElement.textContent = newSelectedOptionValue;
        this.buttonElement.classList.toggle(this.stateClasses.isExpanded, isExpanded);
        this.buttonElement.ariaExpanded = isExpanded;
        if (this.optionElements[currentOptionIndex]) {
          this.buttonElement.ariaActiveDescendant = this.optionElements[currentOptionIndex].id;
        }
      }
    }

    const updateDropdown = () => {
      if (this.dropdownElement) {
        this.dropdownElement.classList.toggle(this.stateClasses.isExpanded, isExpanded);
      }
    }

    const updateOptions = () => {
      if (this.optionElements && selectedOptionElement) {
        this.optionElements.forEach((optionElement, index) => {
          const isCurrent = currentOptionIndex === index;
          const isSelected = selectedOptionElement === optionElement;

          optionElement.classList.toggle(this.stateClasses.isCurrent, isCurrent);
          optionElement.classList.toggle(this.stateClasses.isSelected, isSelected);
          optionElement.ariaSelected = isSelected;
        });
      }
    }

    updateOriginalControl();
    updateButton();
    updateDropdown();
    updateOptions();
  }

  fixDropdownPosition = () => {
    const viewportWidth = document.documentElement.clientWidth;
    const viewportCenterX = viewportWidth / 2;
    const { width, x } = this.buttonElement.getBoundingClientRect();
    const buttonCenterX = x + width / 2;
    const isButtonOnTheLeftViewportSide = buttonCenterX < viewportCenterX;

    this.dropdownElement.classList.toggle(
        this.stateClasses.isOnTheLeftSide,
        isButtonOnTheLeftViewportSide
    );

    this.dropdownElement.classList.toggle(
        this.stateClasses.isOnTheRightSide,
        !isButtonOnTheLeftViewportSide
    );
  }

  updateTabIndexes(
      isMobileDevice = MatchMedia.mobile.matches
  ) {
    this.originalControlElement.tabIndex = isMobileDevice ? 0 : -1;
    this.buttonElement.tabIndex = isMobileDevice ? -1 : 0;
  }

  toggleExpandedState() {
    this.state.isExpanded = !this.state.isExpanded;
  }

  expand() {
    this.state.isExpanded = true;
  }

  collapse() {
    this.state.isExpanded = false;
  }

  get isNeedToExpand() {
    const isButtonFocused = document.activeElement === this.buttonElement;

    return (!this.state.isExpanded && isButtonFocused);
  }

  selectCurrentOption() {
    this.state.selectedOptionElement = this.optionElements[this.state.currentOptionIndex];

    // Добавляем перенаправление при выборе опции
    const selectedValue = this.state.selectedOptionElement.dataset.value;
    if (selectedValue) {
      window.location.href = selectedValue;
    }
  }

  onMobileMatchMediaChange = (event) => {
    this.updateTabIndexes(event.matches);
  }

  onOriginalControlChange = () => {
    this.state.selectedOptionElement = this.optionElements[this.originalControlElement.selectedIndex];
    this.state.currentOptionIndex = this.originalControlElement.selectedIndex;
  }

  onButtonClick = () => {
    this.toggleExpandedState();
  }

  onOptionClick = (event) => {
    const { target } = event;
    const isOptionClick = target.matches(this.selectors.option);

    if (isOptionClick) {
      this.state.selectedOptionElement = target;
      this.state.currentOptionIndex = [...this.optionElements]
          .findIndex((optionElement) => optionElement === target);

      // Перенаправляем при клике на опцию
      const selectedValue = target.dataset.value;
      if (selectedValue) {
        window.location.href = selectedValue;
      }

      this.collapse();
    }
  }

  onClick = (event) => {
    const { target } = event;

    const isButtonClick = target === this.buttonElement;
    const isOutsideDropdownClick = target.closest(this.selectors.dropdown) !== this.dropdownElement;

    if (!isButtonClick && isOutsideDropdownClick) {
      this.collapse();
      return;
    }

    this.onOptionClick(event);
  }

  onArrowUpKeyDown = () => {
    if (this.isNeedToExpand) {
      this.expand();
      return;
    }

    if (this.state.currentOptionIndex > 0) {
      this.state.currentOptionIndex--;
    }
  }

  onArrowDownKeyDown = () => {
    if (this.isNeedToExpand) {
      this.expand();
      return;
    }

    if (this.state.currentOptionIndex < this.optionElements.length - 1) {
      this.state.currentOptionIndex++;
    }
  }

  onSpaceKeyDown = () => {
    if (this.isNeedToExpand) {
      this.expand();
      return;
    }

    this.selectCurrentOption();
    this.collapse();
  }

  onEnterKeyDown = () => {
    if (this.isNeedToExpand) {
      this.expand();
      return;
    }

    this.selectCurrentOption();
    this.collapse();
  }

  onEscapeKeyDown = () => {
    this.collapse();
  }

  onKeyDown = (event) => {
    const { code } = event;

    const action = {
      ArrowUp: this.onArrowUpKeyDown,
      ArrowDown: this.onArrowDownKeyDown,
      Space: this.onSpaceKeyDown,
      Enter: this.onEnterKeyDown,
      Escape: this.onEscapeKeyDown,
    }[code];

    if (action) {
      event.preventDefault();
      action();
    }
  }

  bindEvents() {
    MatchMedia.mobile.addEventListener('change', this.onMobileMatchMediaChange);
    this.originalControlElement.addEventListener('change', this.onOriginalControlChange);
    this.buttonElement.addEventListener('click', this.onButtonClick);
    document.addEventListener('click', this.onClick);
    this.rootElement.addEventListener('keydown', this.onKeyDown);
  }
}

class SelectCollection {
  constructor() {
    this.init();
  }

  init() {
    document.querySelectorAll(rootSelector).forEach((element) => {
      new Select(element);
    });
  }
}

// Функция для отладки - покажет какой option был выбран
function debugSelectedOption() {
  const selects = document.querySelectorAll(rootSelector);
  selects.forEach((select, index) => {
    const options = select.querySelectorAll('[data-js-select-option]');
    const currentURL = window.location.href;

    console.log(`Select #${index + 1}:`);
    options.forEach((option, optIndex) => {
      const optionValue = option.getAttribute('data-value');
      const isMatch = optionValue && currentURL.includes(optionValue);
      console.log(`  Option ${optIndex}: ${option.textContent.trim()} - ${optionValue} - ${isMatch ? 'MATCH' : 'no match'}`);
    });
  });
}

// Запускаем отладку при загрузке (можно удалить после тестирования)
/*document.addEventListener('DOMContentLoaded', () => {
  setTimeout(debugSelectedOption, 1000);
});*/

export default SelectCollection;