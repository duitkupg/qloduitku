<style>
.btn-lg.btn-square {
    border-radius: 0;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const retryUrl = '{$retry_url|escape:"htmlall":"UTF-8"}';
    const container = document.getElementById("order_detail_container") || document.getElementById("order-detail-content");

    if (!container) return;

    const paymentTitle = "Payment Details";

    // Search for element with the exact text "Payment Details"
    const elements = container.querySelectorAll("*");

    elements.forEach((el) => {
        if (el.innerText.trim() === paymentTitle) {
            // Ensure the container can hold text + button inline
            el.style.display = "flex";
            el.style.justifyContent = "space-between";
            el.style.alignItems = "center";

            const retryLink = document.createElement("a");
            retryLink.href = retryUrl;
            retryLink.title = "Retry Payment";
            retryLink.classList.add(
                "btn", "btn-default", "btn-review", "pull-right", // existing button styles
                "btn-lg", "btn-square"    // Bootstrap 3 large button
                );
            retryLink.innerText = "Retry Payment";

            // Append the button directly next to "Payment Details"
            el.appendChild(retryLink);
        }
    });
});
</script>
