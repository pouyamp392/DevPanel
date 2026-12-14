// --- INSERT ---
document.querySelector('#bookmarkModal form').addEventListener('submit', async e => {
    e.preventDefault();

    const formData = new FormData(e.target);
    formData.append('save_bookmark', true);

    const response = await fetch('./bookmark-api/insert-bookmark.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.insert) {
        bmModal.classList.remove('show');
        e.target.reset();
        document.getElementById('bmFaviconPreview').style.display = 'none';
        bmAddCard(data);
    }
});

function bmGetDomain(url) {
    try { return new URL(url).hostname; } catch { return url; }
}

function bmAddCard(data) {
    const domain = bmGetDomain(data.url);
    const favicon = `https://www.google.com/s2/favicons?domain=${domain}&sz=32`;

    const card = document.createElement('div');
    card.className = 'bm-card';
    card.dataset.id = data.id;
    card.innerHTML = `
        <a href="${data.url}" target="_blank" class="bm-card-link">
            <img src="${favicon}" alt="" class="bm-favicon" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="bm-favicon-fallback"><i class="fas fa-globe"></i></div>
            <div class="bm-card-info">
                <div class="bm-card-title">${data.title}</div>
                <div class="bm-card-url">${domain}</div>
            </div>
        </a>
        <form method="post" class="bm-delete-form">
            <input type="hidden" name="delete_bookmark_id" value="${data.id}">
            <button type="button" class="bm-delete-btn">
                <i class="fas fa-xmark"></i>
            </button>
        </form>
    `;

    // پیدا کردن گروپ یا ساختن گروپ جدید
    let group = [...document.querySelectorAll('.bm-group')].find(
        g => g.querySelector('.bm-group-title')?.textContent.trim() === data.group_name
    );

    if (!group) {
        document.querySelector('.bm-empty')?.remove();

        let groups = document.querySelector('.bm-groups');
        if (!groups) {
            groups = document.createElement('div');
            groups.className = 'bm-groups';
            document.querySelector('.bookmarks-app').appendChild(groups);
        }

        group = document.createElement('div');
        group.className = 'bm-group';
        group.innerHTML = `
            <div class="bm-group-header">
                <div class="bm-group-title">
                    <i class="fas fa-folder"></i>${data.group_name}
                </div>
                <div class="bm-group-actions">
                    <span class="bm-group-count">0 لینک</span>
                    <button class="bm-open-all"><i class="fas fa-arrow-up-right-from-square"></i>باز کردن همه</button>
                </div>
            </div>
            <div class="bm-links"></div>
        `;
        groups.appendChild(group);
    }

    group.querySelector('.bm-open-all')?.addEventListener('click', () => {
        const links = [...group.querySelectorAll('.bm-card-link')].map(a => a.href);
        links.forEach(url => window.open(url, '_blank'));
    });
    group.querySelector('.bm-links').prepend(card);
    bmUpdateCounter();
    bmUpdateGroupCounter(group);
}

// --- DELETE ---

document.querySelector('.bookmarks-app').addEventListener('click', async e => {


    const deleteBtn = e.target.closest('.bm-delete-btn');
    if (!deleteBtn) return;

    e.preventDefault();

    if (!confirm('حذف شود؟')) return;

    const form = deleteBtn.closest('form');
    const id = form.querySelector('[name="delete_bookmark_id"]').value;
    const card = deleteBtn.closest('.bm-card');
    const group = card.closest('.bm-group');

    const formData = new FormData();
    formData.append('delete_bookmark_id', id);

    const response = await fetch('./bookmark-api/delete-bookmark.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.delete) {
        card.classList.add('bm-removing');
        card.addEventListener('animationend', () => {
            card.remove();
            bmUpdateCounter();

            // اگه گروپ خالی شد، حذفش کن
            if (!group.querySelector('.bm-card')) {
                group.classList.add('bm-removing');
                group.addEventListener('animationend', () => group.remove());
            } else {
                bmUpdateGroupCounter(group);
            }

            // اگه هیچ لینکی نموند
            if (!document.querySelector('.bm-card')) {
                document.querySelector('.bm-groups')?.remove();
                document.querySelector('.bookmarks-app').insertAdjacentHTML('beforeend', `
                    <div class="bm-empty">
                        <div class="bm-empty-icon"><i class="fas fa-bookmark"></i></div>
                        <h2>هنوز لینکی نداری</h2>
                        <p>لینک‌های پرکاربردت رو اینجا ذخیره کن</p>
                    </div>
                `);
            }
        });
    }
});

function bmUpdateCounter() {
    const count = document.querySelectorAll('.bm-card').length;
    document.querySelector('.bm-title p').textContent = `${count} لینک ذخیره شده`;
}

function bmUpdateGroupCounter(group) {
    const count = group.querySelectorAll('.bm-card').length;
    group.querySelector('.bm-group-count').textContent = `${count} لینک`;
}