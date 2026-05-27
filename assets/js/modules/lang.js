class LangDrop {
  constructor() {
    this.triggers = document.querySelectorAll(".lang");
    this.isOpen = false;
    this.closeBound = this.closeLang.bind(this);
    
    if (this.triggers.length > 0) {
      this.init();
      console.log("work");
    }
  }

  init() {
    this.triggers.forEach((trigger) => {
      this.addTriggerListener(trigger);
    });
  }

  // Добавляем обработчик открытия на триггер
  addTriggerListener(trigger) {
    trigger.addEventListener("click", (e) => {
      e.stopPropagation();
      this.toggleLang(trigger);
    });
  }

  // Метод для переключения модального окна
  toggleLang(lang) {
    if (lang.classList.contains("active")) {
      this.closeLang();
    } else {
      this.openLang(lang);
    }
  }

  // Метод для открытия модального окна
  openLang(lang) {
    lang.classList.add("active");
    this.isOpen = true;
    
    // Добавляем обработчик закрытия только один раз
    setTimeout(() => {
      window.addEventListener('click', this.closeBound);
    }, 0);
  }

  // Метод для закрытия модального окна
  closeLang(event) {
    if (event && event.target.closest('.lang')) {
      return; // Не закрываем, если клик внутри дропдауна
    }
    
    this.triggers.forEach(trigger => {
      trigger.classList.remove("active");
    });
    
    this.isOpen = false;
    window.removeEventListener('click', this.closeBound);
  }

  forceClose() {
    this.closeLang();
  }
}

export default LangDrop;