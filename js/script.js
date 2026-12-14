/* ==========================
   PAGE SECTIONS
========================== */

const notion = document.querySelector(".notion-app");
const task = document.querySelector(".tasks-app");
const snippet = document.querySelector(".snippets-app");
const dashboard = document.querySelector(".dashboard-app");
const bookmarks = document.querySelector(".bookmarks-app");

function hideAllSections() {
    notion.style.display = "none";
    task.style.display = "none";
    snippet.style.display = "none";
    dashboard.style.display = "none";
    bookmarks.style.display = "none";

    menuItems.forEach(item => {
        item.classList.remove('active')
    })
}

function notionFunc() {

    hideAllSections();

    if (notion) {
        notion.style.display = "flex";
        document.getElementById('notes').classList.add('active')
    }

}

function taskFunc() {

    hideAllSections();

    if (task) {

        task.style.display = "block";
        document.getElementById('tasks').classList.add('active')

    }

}

function snippetFunc() {

    hideAllSections();

    if (snippet) {

        snippet.style.display = "block";
        document.getElementById('snippet').classList.add('active')

    }

}


function dashboardFunc() {

    hideAllSections();

    if (dashboard) {
        dashboard.style.display = "block";
        document.getElementById('dashboard').classList.add('active')

    }
}
function bookmarksFunc() {

    hideAllSections();

    if (bookmarks) {

        bookmarks.style.display = "block";
        document.getElementById('bookmarks').classList.add('active')

    }
}

/* ==========================
   SIDEBAR MENU
========================== */

const menuItems = document.querySelectorAll(".menu-item");

menuItems.forEach(item => {

    item.addEventListener("click", (e) => {

        e.preventDefault();

        menuItems.forEach(i => {

            i.classList.remove("active");

        });

        item.classList.add("active");


        const section = item.dataset.section = item.id;

        localStorage.setItem("section", section);

        switch (section) {

            case "dashboard":
                dashboardFunc();
                break;

            case "notes":
                notionFunc();
                break;

            case "tasks":
                taskFunc();
                break;

            case "snippet":
                snippetFunc();
                break;
            case "bookmarks":
                bookmarksFunc();
                break;

            default:
                dashboardFunc();
                break;
        }

    });

});


/* ==========================
   RESTORE LAST PAGE
========================== */

const savedSection =
    localStorage.getItem("section") || "notes";

switch (savedSection) {


    case "dashboard":
        dashboardFunc();
        break;

    case "notes":
        notionFunc();
        break;

    case "tasks":
        taskFunc();
        break;

    case "snippet":
        snippetFunc();
        break;
    case "bookmarks":
        bookmarksFunc();
        break;

    default:
        notionFunc();
        break;
}

// menuItems.forEach(item => {

//     if(item.dataset.section === savedSection){

//         item.classList.add("active");

//     }else{

//         item.classList.remove("active");

//     }

// });


/* ==========================
   SIDEBAR COLLAPSE
========================== */

const userBox = document.getElementById('userBox');
const userPopup = document.getElementById('userPopup');
const userMore = document.querySelector('.more');
const sidebar = document.getElementById("sidebar");
const toggleSidebar = document.getElementById("toggleSidebar");
const brandLogo = document.querySelector(".brand-logo");
const mainContent = document.querySelector(".main-content");


if (toggleSidebar && sidebar) {

    toggleSidebar.addEventListener("click", () => {

        const collapsed = sidebar.classList.toggle("collapsed");
        localStorage.setItem("sidebarCollapsed", sidebar.classList.contains("collapsed"));
        if (collapsed) {
            userMore.style.display = 'none';
            userBox.style.gap = 0
            mainContent.style.marginRight = '80px'
        } else {
            userMore.style.display = 'flex ';
            userBox.style.gap = '12px'
            mainContent.style.marginRight = '280px'
        }
        collapsed ? brandLogo.style.display = 'none' : brandLogo.style.display = 'flex'
    });

    if (localStorage.getItem("sidebarCollapsed") === "true") {
        sidebar.classList.add("collapsed");
        brandLogo.style.display = 'none'
        userMore.style.display = 'none';
        userBox.style.gap = 0;
        mainContent.style.marginRight = '80px';
    } else {
        mainContent.style.marginRight = '280px';

    }

}






















const createModal =
    document.getElementById("createModal");

const openCreateModal =
    document.getElementById("openCreateModal");

const closeCreateModal =
    document.getElementById("closeCreateModal");

if (openCreateModal) {

    openCreateModal.addEventListener("click", () => {

        createModal.classList.add("show");

    });

}

if (closeCreateModal) {

    closeCreateModal.addEventListener("click", () => {

        createModal.classList.remove("show");

    });

}

window.addEventListener("click", (e) => {

    if (e.target === createModal) {

        createModal.classList.remove("show");

    }

});



// Color picker — modal
document.querySelectorAll('.cp-dot').forEach(dot => {
    dot.addEventListener('click', () => {
        document.querySelectorAll('.cp-dot').forEach(d => d.classList.remove('active'));
        dot.classList.add('active');
        document.getElementById('selectedColor').value = dot.dataset.color;
    });
});










const snippetModal = document.getElementById('snippetModal');
const snippetModalBtn = document.getElementById('openSnippetModal');
const closeSnippetModal = document.getElementById('closeSnippetModal');
const copyBtn = document.querySelectorAll('.copy-btn');



snippetModalBtn.addEventListener('click', e => {
    snippetModal.style.display = 'flex';
})


closeSnippetModal.addEventListener('click', e => {
    snippetModal.style.display = 'none';
})


copyBtn.forEach(item => {
    item.addEventListener('click', () => {
        navigator.clipboard.writeText(item.dataset.code)

    })

})




userBox.addEventListener('click', (e) => {
    e.stopPropagation();
    userPopup.classList.toggle('show');

});

document.addEventListener('click', () => {
    userPopup.classList.remove('show');
});



// modal
const bmModal = document.getElementById('bookmarkModal');
const bmOpen = document.getElementById('openBookmarkModal');
const bmClose = document.getElementById('closeBookmarkModal');

bmOpen?.addEventListener('click', () => {
    bmModal.classList.add('show');
    document.getElementById('bmUrl')?.focus();
});

bmClose?.addEventListener('click', () => bmModal.classList.remove('show'));

window.addEventListener('click', (e) => {
    if (e.target === bmModal) bmModal.classList.remove('show');
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') bmModal.classList.remove('show');
});

// favicon preview در modal
const bmUrlInput = document.getElementById('bmUrl');
const bmFaviconPreview = document.getElementById('bmFaviconPreview');
const bmFaviconFallback = document.getElementById('bmFaviconFallback');

let faviconTimer;
bmUrlInput?.addEventListener('input', () => {
    clearTimeout(faviconTimer);
    faviconTimer = setTimeout(() => {
        let url = bmUrlInput.value.trim();
        if (!url) return;
        if (!/^https?:\/\//.test(url)) url = 'https://' + url;
        try {
            const domain = new URL(url).hostname;
            if (domain) {
                bmFaviconPreview.src = `https://www.google.com/s2/favicons?domain=${domain}&sz=32`;
                bmFaviconPreview.style.display = 'block';
                bmFaviconFallback.style.display = 'none';
                bmFaviconPreview.onerror = () => {
                    bmFaviconPreview.style.display = 'none';
                    bmFaviconFallback.style.display = 'block';
                };
            }
        } catch (e) { }
    }, 600);
});

// باز کردن همه لینک‌های یه گروپ
document.querySelectorAll('.bm-open-all').forEach(btn => {
    btn.addEventListener('click', () => {
        const links = JSON.parse(btn.dataset.links || '[]');
        links.forEach(url => window.open(url, '_blank'));
    });
});



window.addEventListener('load', () => {
    const loader = document.getElementById('pageLoader');
    loader.classList.add('hide');
    setTimeout(() => loader.remove(), 400);
});