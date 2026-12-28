<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('attributesContainer');
        const addButton = document.getElementById('addAttribute');

        if (!container || !addButton) {
            return;
        }

        let attributeIndex = container.querySelectorAll('.attribute-row').length;

        addButton.addEventListener('click', function (event) {
            event.preventDefault();

            const row = document.createElement('div');
            row.className = 'attribute-row row g-2 mb-2';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="attributes[${attributeIndex}][attribute_name]" class="form-control" placeholder="Attribute name e.g. Color">
                </div>
                <div class="col-md-5">
                    <input type="text" name="attributes[${attributeIndex}][attribute_value]" class="form-control" placeholder="Value e.g. Black">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removeAttribute" aria-label="Remove attribute">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;

            container.appendChild(row);
            attributeIndex++;
        });

        container.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.removeAttribute');

            if (!removeButton) {
                return;
            }

            event.preventDefault();
            removeButton.closest('.attribute-row')?.remove();
        });
    });
</script>
