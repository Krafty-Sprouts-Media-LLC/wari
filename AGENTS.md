# AGENTS.md: Wari

Read this before changing the theme. The workshop's own rules are in `../../AGENTS.md`.

## What this is

A magazine theme for Teme (`krafty-sprouts/wari`, code `wari`), designed for homequirer.com and meant for any Teme site.

`PLAN.md` says what is done, what is next and what the owner decided. `README.md` is for the people who run a site.

## Where things are

| Path | What |
|---|---|
| `PLAN.md` | The stages, the owner's decisions and the open questions |
| `CHANGELOG.md` | What changed, for the people who run a site |
| `design/` | The approved design as working pages. Open `design/index.html` in a browser. **Not in the repository:** it holds a site's own articles, so git ignores it |

In `design/`, `astra.css` is an unchanged copy of the Astra prototype the design started from, `hq.css` is everything changed since, `hq.js` is the behaviour and `stories.js` is the sample content. To see how the article page treats a picture, add `?cover=portrait`, `square`, `small` or `none` to `article.html`; `index.html?noimage` leaves some pictures out.

## Rules

1. **One stage at a time.** Build only the stage the owner said yes to, show it, and stop.
2. **The design and the theme match.** A change the owner asks for goes into both, or into `PLAN.md` with the reason.
3. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`. Never Teme's own `App\` classes.
4. **No Tailwind, no Alpine, no libraries, no inline scripts.** Pages work with no script; the script only adds to them. Follow Livery (`../livery`), which is built this way.
5. **Ads belong to no network.** The places are regions, and an empty one shows nothing.
6. **Menus and categories are the owner's.** Draw what they give and change neither.
7. **Invent no words for the site:** no slogans, no made-up counts or claims.
8. **Every printed word goes through `__()`,** in plain English.
9. **Never commit a site's articles, people or pictures.** This repository is public.
10. **Never run Teme's tests on balafama.** They empty its database.
11. **A release waits for the owner's yes, every time.**

A gap in Teme goes on temecms/teme's issues and into a `FINDINGS.md` here, never worked around in silence.

## Talking to the owner

Plain words, no jargon, short. Say what was not checked.
