// Wari's script. Everything works without it: it writes today's date, copies a story's link, and folds the open menus.
const $$ = (q) => [...document.querySelectorAll(q)];

// Teme keeps saved copies of pages, so the date is written here, in the page's own language.
$$('[data-today]').forEach((el) => {
    el.textContent = new Date().toLocaleDateString(document.documentElement.lang || undefined, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
});

// The search field says what it is until the reader types.
$$('.find input').forEach((input) => {
    input.placeholder = input.labels[0]?.textContent ?? '';
});

if (navigator.clipboard?.writeText)
    $$('[data-copy]').forEach((button) => {
        const words = button.textContent;
        const status = button.parentElement.querySelector('[role=status]');
        let timer;
        button.hidden = false;
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
            } catch {
                return;
            }
            button.textContent = status.textContent = button.dataset.done;
            clearTimeout(timer);
            timer = setTimeout(() => {
                button.textContent = words;
                status.textContent = '';
            }, 2500);
        });
    });

// Escape and a click elsewhere fold an open menu; opening the search moves to its field.
const folds = $$('details.fold');
addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    folds
        .filter((d) => d.open)
        .forEach((d) => {
            d.open = false;
            d.firstElementChild.focus();
        });
});
addEventListener('click', (e) =>
    folds.forEach((d) => {
        if (d.open && !d.contains(e.target)) d.open = false;
    }),
);
folds
    .filter((d) => d.matches('.search'))
    .forEach((d) =>
        d.addEventListener('toggle', () => {
            if (d.open) d.querySelector('input').focus();
        }),
    );
