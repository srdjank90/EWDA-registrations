// Handle toggle sidebar button
function toggleSidebar() {
    const sidebar = document.getElementById("mainWrapper");
    const isSmallSidebar = sidebar.classList.toggle("small-sidebar");
    localStorage.setItem("isSmallSidebar", isSmallSidebar ? "true" : "false");
}

// Set initial sidebar state from localStorage
document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("mainWrapper");
    const isSmallSidebar = localStorage.getItem("isSmallSidebar") === "true";
    if (isSmallSidebar) {
        sidebar.classList.add("small-sidebar");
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
sidebarToggleBtn.addEventListener("click", toggleSidebar);
