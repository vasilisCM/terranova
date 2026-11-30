class Accordion {
  constructor({
    element = null,
    accordionSelector = ".accordion",
    itemSelector = ".accordion__item",
    buttonSelector = ".accordion__button",
    contentSelector = ".accordion__content",
    itemActiveClass = "accordion__item--active",
    buttonActiveClass = "accordion__button--active",
    iconSelector = ".accordion__icon",
    iconActiveText = "+",
    iconHiddenText = "-",
    isFirstItemOpen = true,
    scrollToItem = false,
    scrollOffset = -60,
  } = {}) {
    this.element = element;
    this.accordionSelector = accordionSelector;
    this.itemSelector = itemSelector;
    this.buttonSelector = buttonSelector;
    this.contentSelector = contentSelector;
    this.itemActiveClass = itemActiveClass;
    this.buttonActiveClass = buttonActiveClass;
    this.iconSelector = iconSelector;
    this.iconActiveText = iconActiveText;
    this.iconHiddenText = iconHiddenText;
    this.isFirstItemOpen = isFirstItemOpen;
    this.scrollToItem = scrollToItem;
    this.scrollOffset = scrollOffset;

    this.accordionElement = null;
    this.handleAccordionClick = null;
  }

  init() {
    console.log("Accordion.init() called");

    this.accordionElement =
      this.element || document.querySelector(this.accordionSelector);

    if (!this.accordionElement) return;

    const firstItem = this.accordionElement.querySelector(this.itemSelector);

    if (this.isFirstItemOpen && firstItem) {
      // Initialize the first accordion item as active
      const firstButton = firstItem.querySelector(this.buttonSelector);
      const firstContent = firstItem.querySelector(this.contentSelector);
      const firstIcon = firstItem.querySelector(this.iconSelector);

      firstItem.classList.add(this.itemActiveClass);
      firstIcon.innerText = this.iconHiddenText;
      firstButton.classList.add(this.buttonActiveClass);
      firstContent.style.maxHeight = firstContent.scrollHeight + "px";
    }

    this.handleAccordionClick = (e) => {
      let clickedButton = e.target.closest(this.buttonSelector);

      if (clickedButton) {
        let clickedItem = clickedButton.closest(this.itemSelector);
        let clickedContent = clickedItem.querySelector(this.contentSelector);
        let clickedIcon = clickedItem.querySelector(this.iconSelector);

        // Close all other accordions
        const allButtons = this.accordionElement.querySelectorAll(
          this.buttonSelector,
        );
        allButtons.forEach((button) => {
          if (
            button !== clickedButton &&
            button.classList.contains(this.buttonActiveClass)
          ) {
            const otherContainer = button.closest(this.itemSelector);
            const otherContent = otherContainer.querySelector(
              this.contentSelector,
            );

            // Remove Active Class and Change Text
            button.classList.remove(this.buttonActiveClass);
            if (this.iconActiveText)
              button.querySelector(`${this.iconSelector}`).innerText =
                this.iconActiveText;

            // Hide Content
            if (otherContent) {
              otherContent.style.maxHeight = "0";

              otherContent.style.maxHeight = "";
              // Remove Container Active Class
              otherContainer.classList.remove(this.itemActiveClass);
            }
          }
        });

        if (clickedButton.classList.contains(this.buttonActiveClass)) {
          // Remove Active Class and Change Text
          clickedButton.classList.remove(this.buttonActiveClass);

          if (this.iconActiveText) clickedIcon.innerText = this.iconActiveText;
          // if (iconActiveText) clickedButton.innerText = iconActiveText;

          // Hide Content
          if (clickedContent) {
            clickedContent.style.maxHeight = "0";

            clickedContent.style.maxHeight = "";
            // Remove Container Active Class
            clickedItem.classList.remove(this.itemActiveClass);
          }
        } else {
          // Add Active Class
          clickedButton.classList.add(this.buttonActiveClass);
          clickedIcon.innerText = this.iconHiddenText;

          // Show Content
          if (clickedContent) {
            const scrollHeight = clickedContent.scrollHeight;
            clickedContent.style.maxHeight = scrollHeight + "px";
            // Add Container Active Class
            clickedItem.classList.add(this.itemActiveClass);
          }

          // Scroll the opened item into view (layout needs a moment to settle)
          if (this.scrollToItem) {
            setTimeout(() => {
              this.scrollToItem.scrollTo(clickedItem, {
                offset: this.scrollOffset,
              });
            }, 200);
          }
        }
      }
    };

    this.accordionElement.addEventListener("click", this.handleAccordionClick);
  }

  destroy() {
    if (!this.accordionElement || !this.handleAccordionClick) return;

    const root = this.accordionElement;

    // Remove the event listener
    root.removeEventListener("click", this.handleAccordionClick);

    // Clear references
    this.accordionElement = null;
    this.handleAccordionClick = null;

    // Reset this accordion only (the page can have more than one)
    root.querySelectorAll(this.itemSelector).forEach((item) => {
      item.classList.remove(this.itemActiveClass);
    });

    root.querySelectorAll(this.buttonSelector).forEach((button) =>
      button.classList.remove(this.buttonActiveClass),
    );

    root
      .querySelectorAll(this.contentSelector)
      .forEach((content) => (content.style.maxHeight = 0));

    root
      .querySelectorAll(this.iconSelector)
      .forEach((icon) => (icon.textContent = "+"));
  }
}

export default Accordion;
