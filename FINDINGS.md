# Findings: Teme's gaps

What Wari needed from Teme and didn't find, and what it does until that changes.

## Open

| Issue | What | What Wari does meanwhile | Where |
|---|---|---|---|
| [teme#1412](https://github.com/temecms/teme/issues/1412) | A menu link has no icon of its own | Chooses one from the words in the link's label, in English only; a label with no match gets a plain page | `views/partials/section-icon.blade.php` |
| [teme#1407](https://github.com/temecms/teme/issues/1407) | Teme names a follow link's network, but not Pinterest or Telegram | Reads those two from the link's address | `views/partials/follow.blade.php` |
| [teme#1413](https://github.com/temecms/teme/issues/1413) | A Featured posts card can't leave out stories already on the page, so a section's newest story can also be the lead, a pick or among the latest | Nothing. The owner can choose a block's stories by hand | `views/cards/featured-posts.blade.php` |
| [teme#1403](https://github.com/temecms/teme/issues/1403) | A theme's Featured posts view isn't told which category the card lists | Links the heading to a story's section when the two have the same name | `views/cards/featured-posts.blade.php` |
| [teme#1414](https://github.com/temecms/teme/issues/1414) | A topic's page is given its section but not the section's other topics | Shows the section and the topic itself | `views/templates/archive.blade.php` |
| [teme#1870](https://github.com/temecms/teme/issues/1870) | A story in a list has no updated date | Lists show the published date; only the article says "Updated" | `views/partials/feature.blade.php` |
| [teme#1871](https://github.com/temecms/teme/issues/1871) | Any small fix moves an article's updated date | Nothing. The owner can turn the updated date off | `views/templates/single.blade.php` |
| [teme#1444](https://github.com/temecms/teme/issues/1444) | After a theme update, pages stored by the old version can still be served, for up to an hour | Nothing. The owner clears Teme's page cache after updating | |
| [teme#1888](https://github.com/temecms/teme/issues/1888) | A theme can offer a setting for choosing categories, but can't get their stories | The owner adds a Featured posts card for each section of the front page | `views/templates/latest.blade.php` |
| [teme#1891](https://github.com/temecms/teme/issues/1891) | A section's page leaves out the stories filed under its topics | Nothing. A story shows on both only when it is filed under both | `views/templates/archive.blade.php` |
| [teme#1905](https://github.com/temecms/teme/issues/1905) | A card in a region can't be hidden and kept, only removed | Nothing. The owner removes it and builds it again | |
| [teme#1904](https://github.com/temecms/teme/issues/1904) | An article is given its writer's name, bio and picture but not their role | The box about a writer shows no role | `views/partials/author-box.blade.php` |
| [teme#1903](https://github.com/temecms/teme/issues/1903) | Nobody but the person themself can set their role or picture, not even an administrator | Shows initials, and lists people with no role as writers | `views/partials/people.blade.php` |
| [adplacr#4](https://github.com/Krafty-Sprouts-Media-LLC/adplacr/issues/4), in the Ad Placr plugin | An ad wider than the article's text makes the page slide sideways on small phones | Gives ads in an article the whole width of the screen, and cuts what is wider still | `assets/css/theme.css` |

## Good to know

- **Blade pairs the first `@php` it meets with the next `@endphp`,** so an inline `@php(…)` can't stand above an `@php … @endphp` block in the same file.
- **`requires.teme` is met by Teme's version or its kit's.** `>=1.23.0 <2.0` works on Teme 2.x, whose kit is 1.x.
- **`teme:theme:check` may warn about a menu button here.** It reads every script in the folder, including `design/`, which isn't part of the theme. The released theme gives no warning.
- **A region with `minWidth` is fetched by core's script,** so its space has to be held by the theme.
