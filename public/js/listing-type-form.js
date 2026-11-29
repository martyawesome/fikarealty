document.addEventListener('DOMContentLoaded', function () {
    const selectElement = document.getElementById('listing_type');
    const leaseFields = document.getElementById('lease_fields');

    // If elements aren't on the current page, exit early
    if (!selectElement || !leaseFields) return;

    function toggleLeaseFields() {
        if (selectElement.value === FOR_LEASE) {
            leaseFields.style.display = 'block';
        } else {
            leaseFields.style.display = 'none';
        }
    }

    // Event listener on selection change
    selectElement.addEventListener('change', toggleLeaseFields);

    // Initial check on page load (for edit forms or validation redirects)
    toggleLeaseFields();
});