# Findings: Teme's gaps

What Wari needed from Teme and didn't find, and what it does until that changes.

## Open

| Issue | What | What Wari does meanwhile | Where |
|---|---|---|---|
| Not filed yet | A menu link has no icon of its own | Chooses one from the words in the link's label, in English only; a label with no match gets a plain page | `views/partials/section-icon.blade.php` |
| Not filed yet | Teme names a follow link's network, but not Pinterest or Telegram | Reads those two from the link's address | `views/partials/follow.blade.php` |
| Not filed yet | A Featured posts card can't leave out stories already on the page, so a section's newest story can also be the lead, a pick or among the latest | Nothing. The owner can choose a block's stories by hand | `views/cards/featured-posts.blade.php` |
| Not filed yet | A theme's Featured posts view isn't told which category the card lists | Links the heading to a story's section when the two have the same name | `views/cards/featured-posts.blade.php` |
| Not filed yet | A topic's page is given its section but not the section's other topics | Shows the section and the topic itself | `views/templates/archive.blade.php` |

## Good to know

- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **`requires.teme` is met by Teme's version or its kit's.** `>=1.23.0 <2.0` works on Teme 2.x, whose kit is 1.x.
- **`teme:theme:check` gives one warning.** It takes Wari's Escape key for a menu button of its own; the menus are plain `<details>` and open with no script.
- **A region with `minWidth` is fetched by core's script,** so its space has to be held by the theme.
