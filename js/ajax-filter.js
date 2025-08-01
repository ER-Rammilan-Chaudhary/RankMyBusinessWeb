document.addEventListener("DOMContentLoaded", function () {
    function setupFilter({ selector, action, resultID }) {
        const checkboxes = document.querySelectorAll(selector);
        const results = document.getElementById(resultID);

        function getSelected() {
            return Array.from(checkboxes)
                .filter(cb => cb.checked && cb.value !== 'all')
                .map(cb => cb.value);
        }

        function updateFilter(event) {
            const all = document.querySelector(`${selector}[value="all"]`);
            const selected = getSelected();

            // Handle 'All' checkbox behavior
            if (this.value === 'all' && this.checked) {
                checkboxes.forEach(cb => {
                    if (cb.value !== 'all') cb.checked = false;
                });
            } else {
                if (all) all.checked = false;
            }

            const data = new FormData();
            data.append('action', action);
            data.append('filters', JSON.stringify(getSelected()));

            fetch(ajaxfilter.ajaxurl, {
                method: 'POST',
                body: data
            })
                .then(res => res.text())
                .then(html => {
                    results.innerHTML = html;

                    // ✅ Refresh Locomotive Scroll
                    if (window.locoScroll && typeof window.locoScroll.update === 'function') {
                        window.locoScroll.update();
                    }

                    // ✅ Optional: Scroll to the results section
                    if (window.locoScroll && typeof window.locoScroll.scrollTo === 'function') {
                        window.locoScroll.scrollTo(results, {
                            offset: 0,
                            duration: 600,
                            easing: [0.25, 0.00, 0.35, 1.00],
                        });
                    }
                })
                .catch(err => console.error('AJAX error', err));
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateFilter));
    }

    // ✅ Initialize for 'post' filters
    setupFilter({
        selector: '.post-filter',
        action: 'filter_posts',
        resultID: 'post-results'
    });

    // ✅ Initialize for 'cases' filters
    setupFilter({
        selector: '.cases-filter',
        action: 'filter_cases',
        resultID: 'cases-results'
    });
});
