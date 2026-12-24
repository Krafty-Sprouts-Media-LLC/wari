# Findings: Teme's gaps

What Wari needed from Teme and didn't find, and what it does until that changes.

## Open

| Issue | What | What Wari does meanwhile | Where |
|---|---|---|---|
| Not filed yet | A menu link has no icon of its own | Chooses one from the words in the link's label, in English only; a label with no match gets a plain page | `views/partials/section-icon.blade.php` |
| Not filed yet | Teme names a follow link's network, but not Pinterest or Telegram | Reads those two from the link's address | `views/partials/follow.blade.php` |

## Good to know

- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **`requires.teme` is met by Teme's version or its kit's.** `>=1.23.0 <2.0` works on Teme 2.x, whose kit is 1.x.
- **`teme:theme:check` gives two warnings.** One is about plugins placing content between a list's items, which stage 3 settles. The other takes Wari's Escape key for a menu button of its own; the menus are plain `<details>` and open with no script.
- **A region with `minWidth` is fetched by core's script,** so its space has to be held by the theme.
