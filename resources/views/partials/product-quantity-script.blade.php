<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.product-quantity').forEach(function (container) {
            const minusButton = container.querySelector('.quantity-minus');
            const plusButton = container.querySelector('.quantity-plus');
            const quantityInput = container.querySelector('.quantity-input');
            const form = container.closest('.home-cart-form') || container.closest('form');
            const totalElement = form ? form.querySelector('.selected-total') : null;
            const price = totalElement ? parseFloat(totalElement.dataset.price) : 0;
            const maxStock = parseInt(container.dataset.max, 10) || 1;

            function updateTotal() {
                const quantity = parseInt(quantityInput.value, 10) || 1;
                if (totalElement) {
                    totalElement.textContent = 'Rs. ' + (price * quantity).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
                minusButton.disabled = quantity <= 1;
                plusButton.disabled = quantity >= maxStock;
            }

            minusButton.addEventListener('click', function () {
                let quantity = parseInt(quantityInput.value, 10) || 1;
                if (quantity > 1) {
                    quantityInput.value = quantity - 1;
                    updateTotal();
                }
            });

            plusButton.addEventListener('click', function () {
                let quantity = parseInt(quantityInput.value, 10) || 1;
                if (quantity < maxStock) {
                    quantityInput.value = quantity + 1;
                    updateTotal();
                }
            });

            updateTotal();
        });
    });
</script>
