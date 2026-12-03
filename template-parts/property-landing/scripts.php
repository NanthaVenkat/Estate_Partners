<script>
    /* Page-specific interactions not covered by main.js.
       Repeated shared JS (gallery swiper, process swiper, tabs, FAQ toggle,
       accordion, WPForms submit text) lives in assets/js/main.js. */

    var fpTypes = document.querySelectorAll('.fp-type');
    var fpPanels = document.querySelectorAll('.fp-panel');

    fpTypes.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = btn.getAttribute('data-fp-type');
            fpTypes.forEach(function(item) {
                var active = item === btn;
                item.classList.toggle('bg-gold', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('bg-white', !active);
                item.classList.toggle('text-[#302F5A]', !active);
            });
            fpPanels.forEach(function(panel) {
                panel.classList.toggle('hidden', panel.getAttribute('data-fp-panel') !== id);
            });
        });
    });

    document.querySelectorAll('.fp-plan').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var panel = btn.closest('.fp-panel');
            if (!panel) return;

            panel.querySelectorAll('.fp-plan').forEach(function(item) {
                var active = item === btn;
                item.classList.toggle('bg-gold', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('bg-white', !active);
                item.classList.toggle('text-[#302F5A]', !active);
            });

            var image = panel.querySelector('.fp-image');
            var imageUrl = btn.getAttribute('data-fp-plan');
            if (image && imageUrl) image.src = imageUrl;
        });
    });

    document.querySelectorAll('[data-send-otp]').forEach(function(button) {
        button.addEventListener('click', function() {
            button.textContent = 'Coming soon';
        });
    });
</script>
