document.addEventListener('DOMContentLoaded', () => {
    const creatorsGrid = document.getElementById('creators-grid');
    const pagination = document.getElementById('pagination');
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');

    let currentPage = 1;
    let currentSearch = searchInput.value.trim() || ''; // <-- here

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, m => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[m]);
    }

    function fetchCreators(page = 1, search = '') {
        const params = new URLSearchParams({ page });
        if (search) params.append('search', search);

        fetch(`../api/creators.php?${params.toString()}`)
            .then(response => response.json())
            .then(data => {
                renderCreators(data.users);
                renderPagination(data.currentPage, data.totalPages);
                currentPage = data.currentPage;
            })
            .catch(err => {
                creatorsGrid.innerHTML = '<p>Error loading creators.</p>';
                pagination.innerHTML = '';
                console.error(err);
            });
    }

    function renderCreators(users) {
        if (users.length === 0) {
            creatorsGrid.innerHTML = '<p>No creators found.</p>';
            return;
        }

        creatorsGrid.innerHTML = users.map(user => `
            <a href="profile.php?id=${user.id}" class="creator-card">
                <img src="${user.avatar}" alt="Profile Picture" class="creator-pic" loading="lazy">
                <h2>${escapeHtml(user.name)}</h2>
                <p>@${escapeHtml(user.username)}</p>
            </a>
        `).join('');
    }

    function renderPagination(currentPage, totalPages) {
        let html = '';

        if (currentPage > 1) {
            html += `<button class="page-btn" data-page="${currentPage - 1}">Prev</button>`;
        }

        for (let i = 1; i <= totalPages; i++) {
            html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        if (currentPage < totalPages) {
            html += `<button class="page-btn" data-page="${currentPage + 1}">Next</button>`;
        }

        pagination.innerHTML = html;

        pagination.querySelectorAll('.page-btn').forEach(button => {
            button.addEventListener('click', () => {
                const page = parseInt(button.dataset.page);
                fetchCreators(page, currentSearch);
            });
        });
    }

    searchForm.addEventListener('submit', event => {
        event.preventDefault();
        currentSearch = searchInput.value.trim();
        fetchCreators(1, currentSearch);
    });

    // Load first page on page load with the current search input value
    fetchCreators(1, currentSearch);
});
