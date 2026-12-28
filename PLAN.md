# Plan

What is done, what is next, and what the owner decided.

**The theme is built one stage at a time.** Each stage ends with something to look at, and the next starts only on the owner's yes.

## Stages

| Stage | What | State |
|---|---|---|
| 0 | The design, the name, the repository and these documents | Done, 24/12/2026 |
| 1 | The frame of every page (side menu, top line, footer, header ad) and the article page | Done, 24/12/2026 |
| 2 | The front page: lead, editor's picks, section blocks, most read, latest stories | Done, 24/12/2026 |
| 3 | Section, writer, search, plain page and "page not found" | Done, 24/12/2026 |
| 4 | Comments, password pages, error pages and the theme's settings | Done, 24/12/2026 |
| 5 | Checks on real content, screenshots and version 0.1.0 | Done, released 24/12/2026 |

## Decided

The design in `design/` is what the owner approved. These are the choices behind it.

**Every page**

- Wari is a theme of its own, not a skin of Egberipiribo. The skins there share almost nothing, and Teme has no child themes.
- White pages. The side menu is a very light neutral grey.
- The logo is on one line, with the tagline under it and nowhere else.
- The header ad is above everything else in the page's column.
- The publisher's line opens a list of sister sites. They are not repeated in the footer.
- On computers, follow icons are in the side menu only, small and plain. Phones show them in the footer too, because the side menu is hidden there.
- The footer is the sections, centred, then the copyright and the page links.
- No label, icon or button without a clear purpose.

**Front page**

- The lead picture is modest, so more stories show on the first screen.
- Latest articles come last, because that list has more pages.

**Articles**

- No contents list.
- The picture is as wide as the text. Portrait, square and small pictures sit beside the headline. No picture is fine too.
- Sharing is a labelled row: Facebook, X, Pinterest and Copy link. No bookmarks.

**Lists**

- A section page opens with one large story. Its topics are buttons under the title.
- In its own section, a story shows its topic and not the section's name again.
- Pages are numbered.
- No ads on plain pages or "page not found".

## Open

Nothing.

## Settled while building

- **Section icons** are chosen from the words in a section's name: "Food+Drink" gets a fork and knife. A name with no match gets a plain page. See `FINDINGS.md`.
- **The date** is written by the reader's browser, because Teme keeps saved copies of pages.
- **The section's name over an article's title** is left out. The trail above it, Home / House & Home, already says it.
- **Topics in the side menu** show under a section while the reader is in it, when the menu has them.
- **On phones, what stands beside an article** comes after it, so the most read isn't lost. The ad there is for computers only.
- **The front page's parts** are six named places in the design's order, each with a switch, from 0.4.0. The owner fills them with Featured posts cards, because a theme can't list a category chosen in its settings yet ([teme#1888](https://github.com/temecms/teme/issues/1888)). The place from 0.1.0, under the first stories, stays above them. The demo is `design/front/`.
- **Latest articles has no switch**, because it leads to the older pages. Wari says "articles" everywhere, not "stories", from 0.4.1: the owner's sites publish guides and answers too; "Latest posts" is Teme's own name for its group of settings.
- **"All House & Home"** shows when a block's heading is the name of its stories' section. Any other heading has no link, so a link never leads somewhere the heading doesn't say.
- **The editor's picks** are the pinned stories: the newest pinned one leads, the next three are the picks. With none pinned, the newest story leads and the next three stand beside it as "Also new".
- **The front page's second ad** sits above the latest stories. An ad between two blocks would be a card in that region.
- **Lists where no story has a picture** show words only, not a row of empty boxes.
- **A list's first row is wider** when its stories don't divide by three, so no row ends with a gap. Teme gives twelve to a page, and a section's first page shows one of them large.
- **Inside a topic**, the buttons under the title are the section above it and the topic itself. The design showed the topic's neighbours too; Teme doesn't give them (`FINDINGS.md`).
- **A search with no matches** has no "Popular right now", because Teme counts no reads and gives a search no other stories.
- **Each kind of list has its own shape**, from 0.2.0: a section opens with three stories, a topic with one, a tag is read down, and dates are grouped. A content type's own page looks like a section's. The design is in `design/archive/`.
- **On a tag's page the ad for lists comes after the list**, not in the middle as in the design: beside the right column it would be cut.
- **The Team page and the box about a writer** are designed in `design/writers/`, from 0.3.0. A person's role decides whether they are team or writer, because Teme doesn't say who is staff. The box can't show a role: Teme gives it to the Team page only (`FINDINGS.md`).
- **A section page with a block for each topic** is designed (`design/archive/section-topics.html`) and waits for [teme#1888](https://github.com/temecms/teme/issues/1888).
- **A page used as the front page** is followed by the front page's parts.
- **The comment form is Teme's own**, only styled, so its order (comment first, then name and email) and its words follow Teme.
- **Comments have no pictures.** A comment by the article's writer says "Writer of this article".
- **On phones, replies step in once.** Deeper ones stay at that step, and "In reply to" says who they answer.
- **Password, error and comment-reply pages have no ads.**
- **The settings** are only things a site may want to turn off or name. Colours stay with the design.
- **The site's name** in the side menu is sized by how wide its letters are, so it stays on one line. Only a very long one takes two.
- **The screenshots** use made-up stories and drawings, because the repository is public.
- **The menu font is DM Sans**, as in the design, from 0.1.1. Version 0.1.0 went out with Manrope.
- **"Advertisement"** is written over each ad.
- **The right column has an ad at its top and another at its bottom**, from 0.1.5, and there is one under the text, which phones show too. That one is 300x250 because the text column is too narrow for 728x90.
