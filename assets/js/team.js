document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");

    if (!searchInput) return;

    searchInput.addEventListener("input", function () {
        const term = this.value.toLowerCase();

        // Fetch cards dynamically each time to avoid stale references
        const cards = document.querySelectorAll(".team-grid .card");

        cards.forEach(card => {
            const nameElement = card.querySelector("h3");
            const roleElement = card.querySelector(".role");

            const name = nameElement ? nameElement.textContent.toLowerCase() : "";
            const role = roleElement ? roleElement.textContent.toLowerCase() : "";

            // Use correct display type for grid layout
            if (name.includes(term) || role.includes(term)) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    });
});