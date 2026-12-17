<button
    class="back-to-top"
    id="backToTop"
    type="button"
    aria-label="Kembali ke bagian atas halaman"
    title="Kembali ke atas"
>
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

<script>
    (function () {
        const backToTopButton = document.getElementById('backToTop');

        if (!backToTopButton) {
            return;
        }

        function updateBackToTopButton() {
            const shouldShow = window.scrollY >= 400;

            backToTopButton.classList.toggle('is-visible', shouldShow);
        }

        window.addEventListener('scroll', updateBackToTopButton, { passive: true });

        backToTopButton.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        updateBackToTopButton();
    })();
</script>
