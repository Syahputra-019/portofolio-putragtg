import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.data('tiltCard', () => ({
    rotateX: 0,
    rotateY: 0,
    tilt(event) {
        const rect = this.$el.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        this.rotateX = ((y - rect.height / 2) / (rect.height / 2)) * -8;
        this.rotateY = ((x - rect.width / 2) / (rect.width / 2)) * 8;
    },
    reset() {
        this.rotateX = 0;
        this.rotateY = 0;
    },
}));

const revealObserver = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.15 },
);

document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));

Alpine.start();
