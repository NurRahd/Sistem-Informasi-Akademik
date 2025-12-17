document.addEventListener("DOMContentLoaded", () => {
    // Highlight menu aktif di sidebar
    const path = window.location.pathname;
    const menuItems = document.querySelectorAll(".sidebar a");

    menuItems.forEach(link => {
        if (path.includes(link.getAttribute("href"))) {
            link.classList.add("active");
        }
    });

    console.log("Dashboard loaded successfully!");
});
