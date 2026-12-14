/* =========================================
   TASK MODAL
========================================= */

const taskModal = document.getElementById("taskModal");

const openTaskModal = document.getElementById("openTaskModal");

const closeTaskModal = document.getElementById("closeTaskModal");

if (openTaskModal) {

    openTaskModal.addEventListener("click", () => {

        taskModal.classList.add("show");

        const input =
            taskModal.querySelector("input");

        if (input) {

            setTimeout(() => {

                input.focus();

            }, 100);

        }

    });

}

if (closeTaskModal) {

    closeTaskModal.addEventListener("click", () => {

        taskModal.classList.remove("show");

    });

}


/* =========================================
   CLICK OUTSIDE
========================================= */

window.addEventListener("click", (e) => {

    if (e.target === taskModal) {

        taskModal.classList.remove("show");

    }

});


/* =========================================
   ESC CLOSE
========================================= */

document.addEventListener("keydown", (e) => {

    if (e.key === "Escape") {

        taskModal.classList.remove("show");

    }

});



async function getDataDelete(con, deletId, card) {
    if (con) {
        const formData = new FormData();

        formData.append('delete_task_id', deletId);
        const response = await fetch('./task-api/delete-task.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json()

        if (data.delete) {
            const colKey = card.closest('.kanban-col').className.match(/col-(\w+)/)[1];
            card.style.animation = 'fadeOut 0.3s forwards';
            setTimeout(() => {
                card.remove();
                updateUI(colKey);
            }, 300);
        }

    }
}

function updateUI(colKey) {
    const col = document.querySelector(`.col-${colKey} .col-cards`);
    if (!col) return;

    const count = col.querySelectorAll('.kanban-card').length;

    const countEl = document.querySelector(`.col-${colKey} .col-count`);
    if (countEl) countEl.textContent = count;

    const stat = document.querySelector(`.tstat.${colKey}`);
    if (stat) {
        const labels = { todo: 'انجام نشده', doing: 'در جریان', done: 'تموم شده' };
        stat.textContent = `${count} ${labels[colKey]}`;
    }

    let emptyDiv = col.querySelector('.col-empty');
    if (count === 0 && !emptyDiv) {
        col.insertAdjacentHTML('beforeend', `
            <div class="col-empty" style="display:flex;">
                <i class="fas fa-inbox"></i>
                <span>خالیه</span>
            </div>
        `);
    } else if (count > 0 && emptyDiv) {
        emptyDiv.remove();
    }
}


window.addEventListener('click', e => {
    const deleteBtn = e.target.closest('.card-delete');
    if (!deleteBtn) return;

    if (!confirm('حذف شود؟')) return;

    const deletId = deleteBtn.dataset.id;
    const card = deleteBtn.closest('.kanban-card');
    getDataDelete(true, deletId, card);
});



async function getDataInsert() {
    const title = document.getElementById('title-task').value;
    const popt = document.querySelector('input[name="priority"]:checked').value
    const date = document.querySelector('input[name="due_date"]').value
    const category = document.querySelector('input[name="category"]').value

    const formData = new FormData();

    formData.append('sabt', true)
    formData.append('title', title)
    formData.append('priority', popt)
    formData.append('due_date', date)
    formData.append('category', category)

    console.log(title);
    

    const response = await fetch('./task-api/insert-task.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.insert) {
        taskModal.classList.remove("show");
        createCard(data);
    }

}


const modalSubmit = document.querySelector('.modal-submit');

modalSubmit.addEventListener('click', e => {
    getDataInsert()
})



function createCard(data) {
    const pColors = { low: '#10b981', medium: '#f59e0b', high: '#ef4444' };
    const pLabels = { low: 'کم', medium: 'متوسط', high: 'زیاد' };
    const color = pColors[data.popt] || pColors.medium;
    const label = pLabels[data.popt] || pLabels.medium;

    let categoryHtml = '';
    if (data.category) {
        categoryHtml = `<span class="card-tag"><i class="fas fa-tag"></i>${data.category}</span>`;
    }

    let dueHtml = '';
    if (data.date) {
        const d = new Date(data.date);
        const dueText = d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
        dueHtml = `<span class="card-due"><i class="fas fa-calendar-days"></i>${dueText}</span>`;
    }

    const cardHtml = `
        <div class="kanban-card" style="--p:${color}">
            <div class="card-top">
                <p class="card-title">${data.title}</p>
                <button class="card-delete" data-id="${data.id}">
                    <i class="fas fa-xmark" data-id="${data.id}"></i>

                </button>
            </div>
            <div class="card-meta">
                <span class="card-priority" style="color:${color};border-color:${color}4d">${label}</span>
                ${categoryHtml}
                ${dueHtml}
            </div>
<button type="button" class="card-move-btn" data-idd="${data.id}" data-next="doing">شروع کن<i class="fas fa-arrow-left"></i></button>
        </div>
    `;

    const todoCol = document.querySelector('.col-todo .col-cards');
    const emptyDiv = todoCol.querySelector('.col-empty');
    if (emptyDiv) emptyDiv.remove();

    todoCol.insertAdjacentHTML('beforeend', cardHtml);
    updateUI('todo');
}



window.addEventListener('click', async e => {
    const btn = e.target.closest('.card-move-btn');
    if (!btn) return;

    const moveId = btn.dataset.idd;
    const moveStatus = btn.dataset.next;
    const card = btn.closest('.kanban-card');
    const oldColKey = card.closest('.kanban-col').className.match(/col-(\w+)/)[1];

    const formData = new FormData();
    formData.append('move_id', moveId);
    formData.append('move_status', moveStatus);

    const response = await fetch('./task-api/move-task.php', {
        method: 'POST',
        body: formData
    });
    const data = await response.json();

    if (data.move) {
        const newCol = document.querySelector(`.col-${moveStatus} .col-cards`);
        const newColEmpty = newCol.querySelector('.col-empty');
        if (newColEmpty) newColEmpty.remove();

        card.remove();
        newCol.appendChild(card);

        updateUI(oldColKey);
        updateUI(moveStatus);
    }
    const colMeta = {
        todo: { next: 'doing', label: 'شروع کن' },
        doing: { next: 'done', label: 'تموم شد' },
        done: { next: null, label: null }
    };

    const nextMeta = colMeta[moveStatus];
    const moveBtn = card.querySelector('.card-move-btn');

    if (nextMeta.next) {
        moveBtn.dataset.next = nextMeta.next;
        moveBtn.innerHTML = `${nextMeta.label}<i class="fas fa-arrow-left"></i>`;
    } else {
        moveBtn.remove();
    }
});