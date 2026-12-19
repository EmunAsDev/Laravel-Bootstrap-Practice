document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('popAndToolTipModal');

    // Initialize Popovers and Tooltips when modal opens
    modal.addEventListener('shown.bs.modal', function () {

        // Initialize Popovers
        const popoverTriggerList = modal.querySelectorAll(
            '[data-bs-toggle="popover"]'
        );

        popoverTriggerList.forEach(el => {
            bootstrap.Popover.getOrCreateInstance(el, {
                container: 'body'
            });
        });

        // Initialize Tooltips
        const tooltipTriggerList = modal.querySelectorAll(
            '[data-bs-toggle="tooltip"]'
        );

        tooltipTriggerList.forEach(el => {
            bootstrap.Tooltip.getOrCreateInstance(el, {
                container: 'body'
            });
        });

    });

    // Dispose Popovers and Tooltips when modal closes
    modal.addEventListener('hidden.bs.modal', function () {

        modal.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
            bootstrap.Popover.getInstance(el)?.dispose();
        });

        modal.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            bootstrap.Tooltip.getInstance(el)?.dispose();
        });

    });

});
