document.addEventListener("DOMContentLoaded", function () {
    const page = document.querySelector(".about-page");

    if (!page) return;

    const elements = page.querySelectorAll(".about-reveal");

    // Fallback jika browser tidak mendukung animasi
    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
        elements.forEach((element) => {
            element.classList.add("is-visible");
        });

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.08,
        },
    );

    page.classList.add("about-motion");

    elements.forEach((element) => {
        observer.observe(element);
    });
});
