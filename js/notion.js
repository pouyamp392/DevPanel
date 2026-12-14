const sabtNot = document.getElementById('sabt');

async function insertData() {
    const title = document.getElementById('title').value;
    const selectedColor = document.getElementById('selectedColor').value;


    if (title.length >= 1) {
        const formData = new FormData();
        formData.append('notionBtn', true);
        formData.append('title', title);
        formData.append('color', selectedColor);
        const response = await fetch('./notion-api/insert-notion.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (data.insert) {
            createModal.classList.remove("show");
            document.getElementById('title').value = '';
            document.getElementById('selectedColor').value = 'blue';

            addNoteCard(data);
        }

    }


}

sabtNot.addEventListener('click', e => {


    insertData()
})



function addNoteCard(data) {
    const colors = {
        blue: '#5b7cfa', green: '#10b981', purple: '#8b5cf6',
        pink: '#ec4899', orange: '#f97316', cyan: '#06b6d4'
    };
    const accent = colors[data.color] ?? colors['blue'];

    const card = document.createElement('a');
    card.href = `single-post.php?select_id=${data.id}`;
    card.className = 'note-card';
    card.style.setProperty('--accent', accent);

    card.innerHTML = `
        <div class="note-card-top">
            <div class="note-icon"><i class="fas fa-file-lines"></i></div>
            <div>
                <h3>${data.title}</h3>
                <div class="note-meta"><i class="fas fa-clock"></i> همین الان</div>
                <p class="note-empty-text">متنی وجود ندارد!</p>
            </div>
        </div>
        <div class="note-actions">
            <button type="button" class="action-btn edit"
                onclick="event.preventDefault(); window.location='single-post.php?select_id=${data.id}'">
                <i class="fas fa-pen"></i>ویرایش
            </button>
            <form method="post" style="display:inline" onsubmit="event.stopPropagation(); return confirm('حذف شود؟')">
                <input type="hidden" name="delete_id" value="${data.id}">
                <button type="submit" class="action-btn delete"><i class="fas fa-trash"></i></button>
            </form>
        </div>
    `;

    // اگه grid وجود نداره، بسازش
    let grid = document.querySelector('.notes-grid');
    if (!grid) {
        grid = document.createElement('div');
        grid.className = 'notes-grid';
        document.querySelector('.empty-state')?.remove();
        document.querySelector('.notion-app').appendChild(grid);
    }

    grid.prepend(card);

    // آپدیت شمارنده
    const counter = document.querySelector('.notes-title p');
    const count = document.querySelectorAll('.note-card').length;
    counter.textContent = `${count} یادداشت ذخیره شده`;
}







document.addEventListener('click', async e => {
    const deleteBtn = e.target.closest('.action-btn.delete');
    if (!deleteBtn) return;

    e.preventDefault();
    e.stopPropagation();

    if (!confirm('حذف شود؟')) return;

    const form = deleteBtn.closest('form');
    const id = form.querySelector('[name="delete_id"]').value;
    const card = deleteBtn.closest('.note-card');

    const formData = new FormData();
    formData.append('delete_id', id);

    const response = await fetch('./notion-api/delete-notion.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.delete) {
        card.classList.add('removing');
        setTimeout(() => {
            card.remove();

            const remaining = document.querySelectorAll('.note-card').length;
            const counter = document.querySelector('.notes-title p');
            if (counter) counter.textContent = `${remaining} یادداشت ذخیره شده`;

            if (remaining === 0) {
                document.querySelector('.notes-grid')?.remove();
                document.querySelector('.notion-app').insertAdjacentHTML('beforeend', `
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-note-sticky"></i></div>
                        <h2>هنوز یادداشتی نداری</h2>
                        <p>اولین یادداشتت رو ایجاد کن</p>
                    </div>
                `);
            }
        }, 350);
    }
});