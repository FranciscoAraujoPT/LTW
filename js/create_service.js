document.addEventListener("DOMContentLoaded", () => {
    const categoryInput = document.getElementById("category-search");
    const suggestions = document.getElementById("suggestions");
    const selectedContainer = document.getElementById("selected-categories");
    const hiddenInputs = document.getElementById("hidden-category-inputs");

    // Map<id or string, name>
    let selectedCategories = new Map();

    // Initial selected IDs from server (IDs only, names unknown yet)
    const selectedFromServer = JSON.parse(document.getElementById("category-selector").dataset.selected || "[]");

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, m => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[m]);
    }

    // Fetch category suggestions from backend
    async function fetchSuggestions(query) {
        const res = await fetch(`/api/category_search.php?q=${encodeURIComponent(query)}`);
        const data = await res.json();
        return data; // [{id, name}]
    }

    // Render suggestions dropdown
    async function showSuggestions(query) {
        const items = await fetchSuggestions(query);
        suggestions.innerHTML = "";
        suggestions.style.display = items.length ? "block" : "none";

        items.forEach(item => {
            const div = document.createElement("div");
            div.className = "suggestion-item";
            // Use textContent + escapeHtml to prevent XSS
            div.textContent = escapeHtml(item.name);
            div.onclick = () => {
                addCategory(item.id.toString(), item.name);
                categoryInput.value = "";
                suggestions.style.display = "none";
            };
            suggestions.appendChild(div);
        });
    }

    // Add category chip + hidden input
    function addCategory(id, name) {
        if (selectedCategories.has(id)) return; // already added

        selectedCategories.set(id, name);

        // Create chip
        const chip = document.createElement("div");
        chip.className = "category-chip";
        chip.textContent = escapeHtml(name);

        // Remove button
        const removeBtn = document.createElement("span");
        removeBtn.className = "remove-category";
        removeBtn.textContent = "×";
        removeBtn.title = "Remove category";
        chip.appendChild(removeBtn);

        removeBtn.onclick = () => {
            selectedCategories.delete(id);
            selectedContainer.removeChild(chip);
            // Remove associated hidden input
            const hiddenInput = hiddenInputs.querySelector(`input[value="${/^\d+$/.test(id) ? id : escapeHtml(name)}"]`);
            if (hiddenInput) hiddenInputs.removeChild(hiddenInput);
        };

        selectedContainer.appendChild(chip);

        // Create hidden input
        const hiddenInput = document.createElement("input");
        hiddenInput.type = "hidden";
        hiddenInput.name = "categories[]";

        // Store ID as number if numeric, else name for new categories
        hiddenInput.value = /^\d+$/.test(id) ? parseInt(id) : name;

        hiddenInputs.appendChild(hiddenInput);
    }

    categoryInput.addEventListener("input", e => {
        const query = e.target.value.trim();
        if (query.length > 0) showSuggestions(query);
        else suggestions.style.display = "none";
    });

    categoryInput.addEventListener("keydown", e => {
        if (e.key === "Enter") {
            e.preventDefault(); // just prevent form submit
        }
    });

    // On page load: resolve names for preselected categories from server IDs
    (async () => {
        if (selectedFromServer.length === 0) return;

        const res = await fetch("/api/category_list.php");
        const data = await res.json(); // [{id, name}]

        // Clear containers (important to overwrite, not add)
        selectedCategories.clear();
        selectedContainer.innerHTML = "";
        hiddenInputs.innerHTML = "";

        for (const id of selectedFromServer) {
            const cat = data.find(c => c.id.toString() === id.toString());
            if (cat) {
                addCategory(cat.id.toString(), cat.name);
            }
        }
    })();
});
