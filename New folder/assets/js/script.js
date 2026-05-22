document.addEventListener('DOMContentLoaded', function () {

    // Toggle Password Visibility
    const togglePasswordBtn = document.querySelectorAll('.toggle-password');
    togglePasswordBtn.forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Qty Selector
    const qtyMinuses = document.querySelectorAll('.qty-minus');
    const qtyPluses = document.querySelectorAll('.qty-plus');

    qtyMinuses.forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.nextElementSibling;
            let val = parseInt(input.value);
            if (val > 1) {
                input.value = val - 1;
                updateCartTotal(input);
            }
        });
    });

    qtyPluses.forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.previousElementSibling;
            let val = parseInt(input.value);
            let max = parseInt(input.getAttribute('max')) || 99;
            if (val < max) {
                input.value = val + 1;
                updateCartTotal(input);
            }
        });
    });

    // Update Cart Total via AJAX (Dummy/Simple Implementation)
    function updateCartTotal(inputEl) {
        // Here you would normally send an AJAX request to update session/db
        const productId = inputEl.getAttribute('data-id');
        const qty = inputEl.value;
        const form = inputEl.closest('form');

        // If inside cart form, maybe auto submit or calculate on frontend
        if (form && form.classList.contains('cart-update-form')) {
            // For now, we can just submit the form on change
            form.submit();
        }
    }
});
