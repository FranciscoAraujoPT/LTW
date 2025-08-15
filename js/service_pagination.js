document.addEventListener("DOMContentLoaded", function () {
    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        return String(text).replace(/[&<>"']/g, function (m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[m];
        });
    }

    const serviceList = document.getElementById("service-list");
    const pagination = document.getElementById("pagination");

    const params = new URLSearchParams(window.location.search);
    const search = params.get("search") || '';
    const tag = params.get("tag") || '';
    const order = params.get("order") || '';

    function loadServices(page = 1) {
        fetch(`../api/services.php?page=${page}&search=${encodeURIComponent(search)}&tag=${encodeURIComponent(tag)}&order=${encodeURIComponent(order)}`)
            .then(response => response.json())
            .then(data => {
                renderServices(data.services);
                renderPagination(data.currentPage, data.totalPages);
            });
    }

    function renderServices(services) {
        serviceList.innerHTML = ''; // Clear previous

        const section = document.createElement('section');
        section.className = 'cards';

        services.forEach(service => {
            const card = document.createElement('a');
            card.href = `service.php?id=${encodeURIComponent(service.id)}`;
            card.className = 'card';

            const img = document.createElement('img');
            img.src = service.image && service.image !== '' ? service.image : '../images/default_user_image.jpg';
            img.alt = service.title ? escapeHtml(service.title) : 'Default Image';
            img.className = 'card-img';
            img.loading = 'lazy';

            const h2 = document.createElement('h2');
            h2.textContent = escapeHtml(service.title);

            const p = document.createElement('p');
            p.textContent = escapeHtml(service.introduction);

            const small = document.createElement('small');
            small.textContent = `By ${escapeHtml(service.author)} | ${escapeHtml(service.published)}`;

            card.appendChild(img);
            card.appendChild(h2);
            card.appendChild(p);
            card.appendChild(small);

            section.appendChild(card);
        });

        serviceList.appendChild(section);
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

        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('click', () => loadServices(parseInt(btn.dataset.page)));
        });
    }

    loadServices();
});
