
(function () {
    'use strict';

    function initBloomForms() {
        document.querySelectorAll('.bloom-form').forEach(function (form) {
            const status = form.querySelector(
                '[name="funding_status"]'
            );

            const type = form.querySelector(
                '[name="funding_type"]'
            );

            const wrapper = form.querySelector(
                '.bloom-funding-type'
            );

            if (!status || !type || !wrapper) {
                return;
            }

            function updateFundingType() {
                const approved = status.value === 'Approved';

                wrapper.hidden = !approved;
                type.disabled = !approved;
                type.required = approved;

                if (!approved) {
                    type.value = '';
                }
            }

            status.addEventListener(
                'change',
                updateFundingType
            );

            updateFundingType();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initBloomForms
        );
    } else {
        initBloomForms();
    }
})();
