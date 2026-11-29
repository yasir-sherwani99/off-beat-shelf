document.addEventListener('alpine:init', () => {
  Alpine.data('scrollToTop', () => ({
    show: false,
    percent: 0,
    circumference: 2 * Math.PI * 22,
    updateScroll() {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      this.percent = docHeight > 0 ? Math.round((scrollTop / docHeight) * 100) : 0;
      this.show = scrollTop > 300;
    },
    scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }));
});
