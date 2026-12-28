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
| `FINDINGS.md` | Teme's gaps, and what Wari does meanwhile |
| `teme-theme.json` | The manifest: menus, regions, settings, version |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/` | One file for each kind of page |
| `views/partials/` | The pieces. Each opens with a comment saying what it is given |
| `assets/css/theme.css`, `assets/js/theme.js` | The sources |
| `public/build/` | What `node build.mjs` writes. Committed, never edited by hand |
| `tests/` | The checks, below |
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

A gap in Teme goes on temecms/teme's issues and into `FINDINGS.md`, never worked around in silence.

## Change and check it

```bash
node build.mjs                      # after any change to assets/
node tests/version.mjs              # one version, within Teme's budgets
node tests/browser/screenshots.mjs  # the pictures in screenshots/, with the preview running
node tests/browser/preview.mjs      # balafama wearing Wari, at http://127.0.0.1:8198/. Ctrl+C stops it
```

The preview is read-only: it wears Wari, with made-up menus and ads, in its own memory only. The front page there shows articles picked for having pictures. Add `?bare` to an address to leave out the made-up regions and see the front page's real newest stories, or `?unpinned` for a front page with nothing pinned. `?off=picks,row_1,wide,large,read,row_2,row_3` switches parts of the front page off, `?count=7` gives each part that many stories, `?empty` leaves them empty and `?own` fills the place above them. Add `?sample` to a section, a writer or a search to fill it with stories that have pictures and with sample words, `?sample=in` to see a topic inside a section, `?sample=tag` a tag and `?sample=few` a tag with two stories, each with `&count=7` for another number; on an article it gives the writer a bio. `?settings` turns the theme's settings the other way. Password, error and comment pages are at `/_teme/comments/pending?show=locked`, `wrong`, `error`, `refused`, `older` and `team` (add `&sample` for bios and roles). Balafama's own theme is never changed.

And from `balafama/`, while Wari isn't in its `.env`: `TEME_THEME_PATHS=workshop/themes/wari php artisan teme:theme:check wari`.

Look at the changed pages yourself, on a phone and a computer: an article with a wide picture, a square one, a small one and none.

If a preview page comes out in another theme, load it again: something in Teme read the site's own theme afresh.

## Release it

1. Every change but documentation is a new version, with a `CHANGELOG.md` heading for it and the same version in `teme-theme.json` and `composer.json`. Teme refuses an uploaded ZIP whose `composer.json` has no version.
2. Ordinary commits may be pushed at any time. **A release waits for the owner's yes, every time.**
3. On the yes: date the heading (`## 1.2.3 - dd/MM/yyyy`), commit, push, wait until the Checks workflow passes on `main`, then `git tag -a v1.2.3 -m "Wari 1.2.3"` and push the tag. The workflow checks it and publishes the release. Never move or delete a pushed tag.
4. Check that the release is there, and update `PLAN.md`. Listing it in Teme's directory is a separate yes.

## Talking to the owner

Plain words, no jargon, short. Say what was not checked.
