// ========== SNIPPETS ==========

// --- INSERT ---
document.querySelector('#snippetModal form').addEventListener('submit', async e => {
    e.preventDefault();

    const formData = new FormData(e.target);
    formData.append('save_snippet', true);

    const response = await fetch('./snippet-api/insert-snippet.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.insert) {
        document.getElementById('snippetModal').style.display = 'none';
        e.target.reset();
        snippetAddCard(data);
    }
});

function snippetAddCard(data) {
    const card = document.createElement('div');
    card.className = 'snippet-card';
    card.dataset.id = data.id;

    card.innerHTML = `
        <a href="snippet_single.php?id=${data.id}" class="snippet-card-link">
            <div class="snippet-card-header">
                <div class="snippet-card-info">
                    <span class="lang-badge">${data.language}</span>
                    <h3>${data.title}</h3>
                </div>
                <div class="snippet-card-actions">
                    <button class="snp-btn copy-btn" data-code="${data.code.replace(/"/g, '&quot;')}" title="کپی">
                        <i class="fas fa-copy"></i>
                    </button>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="delete_snippet_id" value="${data.id}">
                        <button type="button" class="snp-btn delete-btn" title="حذف">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="snippet-code-wrap">
                <pre><code class="language-${data.language}">${data.code}</code></pre>
            </div>
            <div class="snippet-card-footer">
                <span><i class="fas fa-clock"></i>${data.date}</span>
            </div>
        </a>
    `;

    let grid = document.querySelector('.snippets-grid');
    if (!grid) {
        grid = document.createElement('div');
        grid.className = 'snippets-grid';
        document.querySelector('.snippet-empty')?.remove();
        document.querySelector('.snippets-app').appendChild(grid);
    }

    grid.prepend(card);
    snippetUpdateCounter();
}

// --- DELETE ---
document.addEventListener('click', async e => {
    const deleteBtn = e.target.closest('.delete-btn');
    if (!deleteBtn) return;

    e.preventDefault();
    e.stopPropagation();

    if (!confirm('حذف شود؟')) return;

    const form = deleteBtn.closest('form');
    const id = form.querySelector('[name="delete_snippet_id"]').value;
    const card = deleteBtn.closest('.snippet-card');

    const formData = new FormData();
    formData.append('delete_snippet_id', id);

    const response = await fetch('./snippet-api/delete-snippet.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.delete) {
        card.style.animation = 'snippetFadeOut 0.3s ease forwards';

        setTimeout(() => {
            card.remove();
            snippetUpdateCounter();

            if (!document.querySelector('.snippet-card')) {
                document.querySelector('.snippets-grid')?.remove();
                document.querySelector('.snippets-app').insertAdjacentHTML('beforeend', `
                    <div class="snippet-empty">
                        <div class="snippet-empty-icon"><i class="fas fa-code"></i></div>
                        <h2>هنوز کدی نداری</h2>
                        <p>اولین اسنیپتت رو ذخیره کن</p>
                    </div>
                `);
            }
        }, 350);
    }
});

function snippetUpdateCounter() {
    const count = document.querySelectorAll('.snippet-card').length;


    document.querySelector('.snippets-title p').textContent = `${count} کد ذخیره شده`;
}