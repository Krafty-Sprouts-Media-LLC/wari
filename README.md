# Wari

A calm magazine theme for [Teme](https://github.com/temecms/teme), for sites about home and everyday life.

It was designed for [Home Quirer](https://homequirer.com/), by [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site will be able to use it.

> **Not released yet.** Version 0.1.0 is ready and waits for its release. [PLAN.md](PLAN.md) says what is done and what is next.

![The front page: a lead story with the editor's picks beside it, then a block for a section](screenshots/front.png)

## What it looks like

- **A side menu** that stays in view on computers: the logo, search, the site's sections and its follow icons. Phones get a menu button instead.
- **A front page** that opens on the lead story with the editor's picks beside it, then a block for each section the site chooses, and the latest stories last.
- **Articles** in one comfortable reading column, with the most-read stories beside it. A wide picture runs across the column; a square, portrait or small one sits beside the headline; an article with no picture still looks finished.
- **Section, writer, search and "page not found" pages** of their own.
- **A line at the top** that says who publishes the site and opens a list of its sister sites.
- **Places for ads** that belong to no ad network and take no room while they are empty.

| An article | A section | On a phone |
|---|---|---|
| ![An article with the most read beside it](screenshots/article.png) | ![A section with buttons for its topics](screenshots/section.png) | ![The front page on a phone](screenshots/phone.png) |

The stories and pictures in these are made up.

## Set it up

1. Add the theme's folder to `TEME_THEME_PATHS`, or install the package, then check it: `php artisan teme:theme:check wari`.
2. Choose it under **Themes**.
3. Under **Content › Navigation**, give its places a menu. Each is optional:
   - **Side menu**: your sections. The words in a link's name choose its icon, in English: "Food+Drink" gets a fork and knife. A section's topics go under it.
   - **Publisher line**: your sister sites.
   - **Footer**: pages such as About and Contact.
   - **Follow icons**: links to your social pages.
4. Under **Content › Regions**, add what you want beside articles, after them and on the front page. An empty place shows nothing.

## Places for ads

| Place | Size | Where |
|---|---|---|
| Top of every page | 728x90, 320x100 on phones | Above the date. Not on plain pages, "page not found", errors or password pages |
| Front page, above the latest stories | 728x90 | The front page |
| Between the stories of a list | 728x90 | Sections, writers, tags, dates and search |
| Beside the article | 300x600 | Computers only. It stays in view while the reader scrolls |

## Setting up the front page

The first story is the newest one you pinned, and the next three pinned are the editor's picks. With nothing pinned, the newest stories are used.

Under them come your own blocks. Add Featured posts cards to the region "Front page, under the first stories". What a block looks like depends on how many stories it holds:

| Stories | What it looks like |
|---|---|
| 1 | A wide coloured band. Leave the heading empty |
| 2 or 3 | A row of cards |
| 4 or more | One large story, then the rest as cards |
| Any number, with pictures off | A numbered list. Choose the stories yourself: Wari doesn't count reads |

Give a block the same name as its section, such as House & Home, and it gets a link to all of that section's stories.

## Settings

| Setting | What it does |
|---|---|
| Publisher | The name in "A … publication" at the top. Leave it empty to show none |
| Show the site's name beside the logo | For a logo that is only a mark |
| Copyright name | The name after © at the foot. Leave it empty to use the site's name |
| Show how long a story takes to read | On articles and on every list |
| Show the sharing row | On articles |
| Show the writer under an article | Only for a writer who has written a bio |
| Show "Keep reading" under an article | Related stories |

## Colours and type

White pages, near-black text and an olive green accent. Headlines and articles are set in Newsreader.

## Licence

MIT. See [LICENSE](LICENSE).
