function setupSidebarTooltips() {
    if (typeof bootstrap === "undefined") return;

    const sidebarLinks = document.querySelectorAll(".sidebar .sidebar-menu a");
    sidebarLinks.forEach((link) => {
        if (link.getAttribute("data-bs-toggle") === "collapse") return;
        if (!link.querySelector(".menu-icon")) return;

        const menuTitle = link.querySelector(".menu-title");
        const tooltipText = menuTitle?.textContent?.trim();
        if (!tooltipText) return;

        link.setAttribute("data-bs-toggle", "tooltip");
        link.setAttribute("data-bs-placement", "right");
        link.setAttribute("data-bs-title", tooltipText);
        bootstrap.Tooltip.getOrCreateInstance(link, {
            container: "body",
            trigger: "hover focus",
        });
    });
}

function syncSidebarTooltipsState() {
    if (typeof bootstrap === "undefined") return;
    const wrapper = document.getElementById("mainWrapper");
    if (!wrapper) return;

    const isSmallSidebar = wrapper.classList.contains("small-sidebar");
    const sidebarLinks = document.querySelectorAll(".sidebar .sidebar-menu a");
    sidebarLinks.forEach((link) => {
        const tooltip = bootstrap.Tooltip.getInstance(link);
        if (!tooltip) return;

        if (isSmallSidebar) {
            tooltip.enable();
        } else {
            tooltip.disable();
            tooltip.hide();
        }
    });
}

// Handle toggle sidebar button
function toggleSidebar() {
    const sidebar = document.getElementById("mainWrapper");
    if (!sidebar) return;
    const isSmallSidebar = sidebar.classList.toggle("small-sidebar");
    localStorage.setItem("isSmallSidebar", isSmallSidebar ? "true" : "false");
    syncSidebarTooltipsState();
}

// Set initial sidebar state from localStorage
document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("mainWrapper");
    if (!sidebar) return;
    const isSmallSidebar = localStorage.getItem("isSmallSidebar") === "true";
    if (isSmallSidebar) {
        sidebar.classList.add("small-sidebar");
    }
    setupSidebarTooltips();
    syncSidebarTooltipsState();
});

// Browser-style back button for create/edit pages.
document.addEventListener("click", (event) => {
    const backButton = event.target.closest(".history-back-btn");
    if (!backButton) return;

    event.preventDefault();

    if (window.history.length > 1) {
        window.history.back();
        return;
    }

    const fallbackUrl = backButton.dataset.fallback;
    if (fallbackUrl) {
        window.location.href = fallbackUrl;
    }
});

// Handle buttons with loading
const buttons = document.querySelectorAll(".btn-loader");
buttons.forEach((button) => {
    button.addEventListener("click", function () {
        if (button.classList.contains("btn-loader")) {
            button.classList.add("loading");
        }
    });
});

// Add event listener to sidebar toggle button
const sidebarToggleBtn = document.getElementById("sidebarToggleBtn");
if (sidebarToggleBtn) {
    sidebarToggleBtn.addEventListener("click", toggleSidebar);
}
