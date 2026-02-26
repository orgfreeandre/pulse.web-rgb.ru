const pulseFilterState = {
    price: {
        min: null,
        max: null
    },
    options: {}
};

document.addEventListener('DOMContentLoaded', function () {

    const applyBtn = document.getElementById('pulse-apply-filter');

    if (!applyBtn) return;

    applyBtn.addEventListener('click', function () {

        pulseFilterState.price.min =
            document.getElementById('pulse-price-min').value;

        pulseFilterState.price.max =
            document.getElementById('pulse-price-max').value;

        document.querySelectorAll('[data-option]').forEach(input => {
            if (input.checked) {
                if (!pulseFilterState.options[input.dataset.option]) {
                    pulseFilterState.options[input.dataset.option] = [];
                }
                pulseFilterState.options[input.dataset.option].push(input.value);
            }
        });

        applyPulseFilter();
    });

});

function applyPulseFilter() {

    fetch('index.php?route=product/pulse_filter', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(pulseFilterState)
    })
    .then(response => response.json())
    .then(data => {
        renderPulseProducts(data.products);
    });

}
