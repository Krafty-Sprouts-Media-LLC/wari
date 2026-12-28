# Wari

A calm magazine theme for [Teme](https://github.com/temecms/teme), for sites about home and everyday life.

It was designed for [Home Quirer](https://homequirer.com/), by [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site can use it.

![The front page: a lead article with the editor's picks beside it, then a block for a section](screenshots/front.png)

## What it looks like

- **A side menu** that stays in view on computers: the logo, search, the site's sections and its follow icons. Phones get a menu button instead.
- **A front page** that opens on the lead article with the editor's picks beside it, then a block for each section the site chooses, and the latest articles last.
- **Articles** in one comfortable reading column, with the most-read articles beside it. A wide picture runs across the column; a square, portrait or small one sits beside the headline; an article with no picture still looks finished.
- **Section, writer, search and "page not found" pages** of their own.
- **A line at the top** that says who publishes the site and opens a list of its sister sites.
- **Places for ads** that belong to no ad network and take no room while they are empty.

| An article | A section | On a phone |
|---|---|---|
| ![An article with the most read beside it](screenshots/article.png) | ![A section with buttons for its topics](screenshots/section.png) | ![The front page on a phone](screenshots/phone.png) |

The articles and pictures in these are made up.

## Set it up

Wari needs Teme 1.23 or newer. It was last tested on Teme 4.0.0. The menu names here are Teme 4's; before Teme 4, Navigation and Regions were under **Content**.

1. In Teme's admin, open **Themes** and choose **Add theme**.
2. Under **From GitHub**, paste `https://github.com/Krafty-Sprouts-Media-LLC/wari`, choose **Install** and type your password. Or download **Source code (zip)** from the [newest release](https://github.com/Krafty-Sprouts-Media-LLC/wari/releases/latest) and add it under **Upload a ZIP**.
3. On Wari's card, choose **Preview** to look at it privately, then **Activate**. Visitors see it at once.
4. Under **Structure › Navigation**, give its places a menu. Each is optional:
   - **Side menu**: your sections. The words in a link's name choose its icon, in English: "Food+Drink" gets a fork and knife. A section's topics go under it.
   - **Publisher line**: your sister sites.
   - **Footer**: pages such as About and Contact.
   - **Follow icons**: links to your social pages.
5. Under **Structure › Regions**, add what you want beside articles, after them and on the front page. An empty place shows nothing.
6. Under **Themes › Customise**, change the [settings](#settings).

To work on the theme instead, add its folder to `TEME_THEME_PATHS` and check it with `php artisan teme:theme:check wari`.

## Places for ads

| Place | Size | Where |
|---|---|---|
| Top of every page | 728x90, 320x100 on phones | Above the date. Not on plain pages, "page not found", errors or password pages |
| Front page, above the latest articles | 728x90 | The front page |
| Between the articles of a list | 728x90 | Sections, topics, writers and search. After the list on tags and dates |
| Under the text of an article | 300x250 | Every screen, phones included. Before the writer and the comments |
| Right column, top | 300x250 | Articles and tags, computers only. Above the most read |
| Right column, bottom | 300x600 | Computers only. It stays in view while the reader scrolls |

Fill the top of the right column, the bottom, or both. An empty place takes no room. The right column shows on screens from 1191 pixels wide.

For an ad between two paragraphs, use an ads plugin: that place belongs to the article, not the theme.

## Sections, tags and dates

Nothing to set up: the page follows what the list is about.

| Page | What it looks like |
|---|---|
| A section | One large article with two beside it, buttons for its topics, then rows |
| A topic inside a section | One wide article, then rows of three and four |
| A tag | A list to read down, with how each article opens |
| A year or a month | Grouped by month, or by day |
| Page 2 onwards | A short list with small pictures |

## A Team page

Make a page, choose **Team** as its template and publish it. What you type on the page shows first, then the people whose articles are published, with the most articles first:

- **With a role in their profile**, they are part of the team and shown large.
- **Without one**, they are in the list of writers.
- **With no bio**, they aren't shown.

Each person sets their own role and picture, under **Your account › Profile**: Teme lets nobody else do it for them.

It needs Teme 3.1 or newer.

## Setting up the front page

The first article is the newest one you pinned, and the next three pinned are the editor's picks. With nothing pinned, the newest articles are used.

Under them come six parts, in this order. Fill each under **Structure › Regions › Front page**: add a Featured posts card to its place and choose a category or the articles. An empty place shows nothing.

| Place | What it looks like | Articles to choose |
|---|---|---|
| First row | Articles side by side | 3 |
| Wide article | A coloured band. Leave the heading empty | 1 |
| Large section | One big article, then the rest as cards | 4 |
| Most read | A numbered list. Choose the articles yourself: Wari doesn't count reads | 5 |
| Second row | Articles side by side | 3 |
| Third row | Articles side by side | 3 |

Turn a part off under **Themes › Customise**, in the group **Front page**. It keeps what is in it. The latest articles always show, last, because they lead to the older pages.

For more blocks, use the place **Under the first articles**, which stands above the first row. There a block's shape follows how many articles it holds: 1 is a band, 2 or 3 a row, 4 or more open with a large one, and with pictures off it is a numbered list.

Give a block the same name as its section, such as House & Home, and it gets a link to all of that section's articles.

## Settings

| Setting | What it does |
|---|---|
| Publisher | The name in "A … publication" at the top. Leave it empty to show none |
| Show the site's name beside the logo | For a logo that is only a mark |
| Copyright name | The name after © at the foot. Leave it empty to use the site's name |
| Articles beside the first one | The editor's picks, or the next newest. Off, they join the latest articles |
| First row, Wide article, Large section, Most read, Second row, Third row | Each part of the front page, on or off. See [Setting up the front page](#setting-up-the-front-page) |
| Show reading times in lists of articles | On the front page, sections, writers' pages, search and "Keep reading". Off to begin with |
| Show the reading time | At the top of an article. Off to begin with |
| Show the updated date | An article shows one date. Once it has changed more than 7 days after it was published, that date is "Updated" and the day it changed. Off, it is always the published date |
| Show the sharing row | At the top of an article |
| Show the writer | At the end of an article, only for a writer who has written a bio |
| Show "Keep reading" | Related articles at the end of an article |

## Colours and type

White pages, near-black text and an olive green accent. Headlines and articles are set in Newsreader; menus and small text in DM Sans.

## Licence

MIT. See [LICENSE](LICENSE).
