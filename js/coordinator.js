document.addEventListener("DOMContentLoaded", function () {
    const confirmActionLinks = document.querySelectorAll(".sc-confirm-action");
    
    confirmActionLinks.forEach(link => {
        link.addEventListener("click", function (event) {
            const actionText = this.getAttribute("data-confirm-msg") || "Are you sure you want to proceed with this action?";
            if (!confirm(actionText)) {
                event.preventDefault(); 
            }
        });
    });

    
    const campaignForm = document.querySelector("#sc-campaign-form");
    if (campaignForm) {
        const startDateInput = document.querySelector("#start_date");
        const endDateInput = document.querySelector("#end_date");

        campaignForm.addEventListener("submit", function (event) {
            if (startDateInput && endDateInput) {
                const start = new Date(startDateInput.value);
                const end = new Date(endDateInput.value);

                if (end < start) {
                    alert("Validation Error: Campaign End Date cannot be earlier than the Start Date.");
                    event.preventDefault();
                }
            }
        });
    }

    
    const tableSearchInput = document.querySelector("#sc-table-search");
    if (tableSearchInput) {
        tableSearchInput.addEventListener("keyup", function () {
            const filterValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll(".sc-table tbody tr");

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(filterValue)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }

});
