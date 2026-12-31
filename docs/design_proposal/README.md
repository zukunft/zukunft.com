# Design proposal for the website

A sample of how zukunft.com could look, to talk about it. No existing file is changed.

The layout of three pages, each in English and in German:

| page | new file in `src/test/resources/web/html` | made from |
|---|---|---|
| start page | `start_page/start_page_proposal.html` and `_de.html` | the start page `index.html` |
| global problems | `start_page/global_problems_proposal.html` and `_de.html` | `views_by_id/start_page/1_start_page_details.html` and `use_cases/start_page_details_de.html` |
| nuclear vote | `use_cases/npp_ch_vote_proposal.html` and `_de.html` | `use_cases/npp_ch_vote_simple.html` and `_de.html` |

The files have new names, because the existing files are compared by the tests. No test reads the new files.

While the user scrolls the start page, numbers turn into letters and the letters spell the slogan "calc with words". Then
they become the title of the most recent example, the Swiss vote on new nuclear power plants, and at the end the names of
the five biggest global problems.

![the start page while scrolling](img/scroll.gif)

| today | proposal |
|---|---|
| ![start page today](img/start_before.png) | ![start page proposal](img/start_after.png) |
| ![global problems today](img/problems_before.png) | ![global problems proposal](img/problems_after.png) |
| ![calculator today](img/vote_before.png) | ![calculator proposal](img/vote_after.png) |

The start page after some scrolling:

| the vote | the five biggest problems |
|---|---|
| ![the vote on the start page](img/start_vote.png) | ![the problems on the start page](img/start_problems.png) |

On a phone, today on the left and the proposal on the right:

![start page on a phone](img/phone_before_after.png)

## How to look at it

Clone the branch and open `../../src/test/resources/web/html/intro_page/index_color_sample_de.html` or
`start_page_proposal.html` in a browser. No server and no database is needed.

- the links of the start page lead to the two other pages or to www.zukunft.com; in the two other pages most links and the
  calculate button do nothing
- the nuclear vote has the same html with one added stylesheet. The results are now beside the assumptions, so that the
  effect of a change is seen at once
- the global problems have a new table: the problem, the loss with its range, the solution and the gain. The columns for the
  reason are left out. All bars have the same scale, so that a gain can be compared with the loss
- `theme.css` in this folder is the whole design
- `build_letters.php` writes the flying letters into the two start pages after a change of the slogan, the title, the labels
  or the numbers: `php docs/design_proposal/build_letters.php`

## How the scroll animation works

- it is css only (`animation-timeline`), without javascript, and follows the scroll position in both directions
- the browser versions needed are Chrome and Edge 115, Safari 26 and Firefox 159; an older browser, a user who has
  selected less motion and a very low screen get the same content without the animation
- nearly all letters of the slogan are also part of the title or of a label; the few others fade out
- the numbers are numbers of the sample pages and the title and the labels are normal links
- another example can take the place of the vote by changing its texts in the start pages and in `build_letters.php`

## What works well today

- the calculator pages have a clear structure: arguments, assumptions, result, verdict
- the pages are plain html, need no javascript and load nothing from other servers
- the font and the colours are set at one place, in `config.yaml`, so that a new look needs few changes

## What looks old, and what the proposal does

| today | proposal |
|---|---|
| light grey text `#9ea09e` on white has a contrast of 2.6; the accessibility guideline WCAG AA asks for 4.5 | dark text with a contrast of 9.8 |
| grey buttons look inactive | blue buttons, and an outline for the second choice |
| everything is centred, so the eye has no line to follow | one left edge; numbers are right aligned |
| the start page is a list of links and does not show what "calc with words" means | the scroll animation and a calculation with words, taken from [the idea](../idea_and_intro.md) |
| the name "new CH npp" needs an explanation | "new nuclear power plants" |
| on a phone the text uses about half of the width | the full width |

## What stays

- the logo without a change, the slogan, the blue and the yellow of the verdict
- plain html and css without javascript
- no external server: the font of the headlines is in the folder `font` (SIL Open Font License)

## If you like it

Small steps that can be reviewed one by one, on a branch from `develop`:

1. the colours and the font in `config.yaml` and the fallbacks in `def`
2. the rules of `theme.css` merged into `style_html.css`, replacing the old rules instead of adding to them
3. the start page: the template, the texts in `config.yaml` and the translations
4. a class and the length of the bar for the number cells written by `table.php`

## Open points

- `theme.css` was laid over the 193 pages of `views_by_id`: at a width of 1440 px no page gets wider than the screen
  because of it. At 390 px three get a few pixels wider: `57_formula_update_1`, `104_other` and `133_other`
- only the light mode is designed, and only English and German; Arabic and Chinese need another solution for the animation,
  e.g. whole words instead of letters
- the animation is tested in Chromium only, not yet in Safari and Firefox
- the numbers and the order of the global problems are from the pages above; all of them are marked as assumed
- the results of the vote are from the three presets of the calculator (`use_cases/npp_ch_vote_simple_js.html`). All three
  are shown, so that the start page does not take a side; they need an update if the calculator changes
- the area of 41'285 km² in the sample calculation is not from the project and needs a source
- the calculator writes "17.3 Milliarde CHF" in German; the plural "Milliarden" would be correct
