const $$ = (q) => [...document.querySelectorAll(q)];
$$('[data-today]').forEach((el) => {
el.textContent = new Date().toLocaleDateString(document.documentElement.lang || undefined, {
weekday: 'long',
day: 'numeric',
month: 'long',
year: 'numeric',
});
});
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
