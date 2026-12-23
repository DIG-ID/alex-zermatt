# Changelog

All notable changes to this theme are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.6.17] - 2026-12-23

### Fixed

- On the wedding page (Hochzeit), the "Räumlichkeiten" subtitle is now only
  one heading in the page code. The desktop copy is no longer a heading, so
  search engines no longer see it twice. Nothing changes on screen.

## [1.6.16] - 2026-12-23

### Changed

- Bullet lists in body text (from WYSIWYG fields) now show a small bullet, and
  wrapped lines line up with the text rather than starting under the bullet.
  The list has a blank line of space above and below it.

### Fixed

- On the wedding page (Hochzeit), the spa section's text keeps the normal body
  text size and line height when the description field is a WYSIWYG field.

## [1.6.15] - 2026-12-22

### Changed

- The cross in the ticked privacy checkbox on the feedback forms is drawn
  with a thicker line.

## [1.6.14] - 2026-12-22

### Changed

- On the feedback form pages, the privacy checkbox now shows a thin blue cross
  when ticked, instead of a filled square.

## [1.6.13] - 2026-12-22

### Changed

- On the wedding page (Hochzeit), the "Apéro auf der Terrasse" section no
  longer has a photo or the "Unsere Räumlichkeiten" subtitle. The title now
  sits above two text columns on desktop and tablet, and everything is stacked
  on mobile. The text is split over two fields: the existing description
  (left) and a new "raumlichkeiten_description_right" field (right).

## [1.6.12] - 2026-12-22

### Changed

- On the wedding page (Hochzeit), the decoration section now comes before the
  party section.

## [1.6.11] - 2026-12-21

### Changed

- The Neutral and Unzufrieden feedback form pages have their own top spacing
  again: 144px on mobile, 256px on tablet and 424px on desktop. The smiley
  page keeps the same top spacing as the Jobs page.

## [1.6.10] - 2026-12-21

### Changed

- Both feedback pages (the smiley page and the Neutral and Unzufrieden form
  pages) now have the same top spacing as the Jobs page: 112px on mobile and
  tablet, and 384px on desktop.

## [1.6.9] - 2026-12-21

### Changed

- The feedback form pages (Neutral and Unzufrieden) start closer to the top:
  112px on mobile instead of 150px, 160px on tablet instead of 260px and
  320px on desktop instead of 424px.

## [1.6.8] - 2026-12-21

### Fixed

- On mobile, the feedback form's send button now sits 36px below the text
  above it instead of 16px, the same spacing as on tablet and desktop.

## [1.6.7] - 2026-12-21

### Fixed

- On mobile, the feedback form's message box now sits 36px below the send
  button instead of 16px, the same spacing as on tablet and desktop.
- On tablet and desktop, the text in that message box keeps the same line
  height as on mobile. Since 1.6.2 the lines had been sitting closer together.

## [1.6.6] - 2026-12-18

### Changed

- While the feedback form is sending, a loading circle now shows in the middle
  of the form and the form fades out until the answer comes back. The small
  Contact Form 7 loader next to the send button is no longer shown.

## [1.6.5] - 2026-12-18

### Changed

- The feedback form's message box now uses Contact Form 7's own red for its
  border when something went wrong. The error text under the fields keeps its
  slightly darker red.

## [1.6.4] - 2026-12-18

### Fixed

- The error text under the feedback form fields is back to the same red as
  before 1.6.2, which is also the red of the error message box. Since 1.6.2 it
  had been showing Contact Form 7's own, lighter red.

## [1.6.3] - 2026-12-18

### Changed

- The feedback form's message box now has a red border when something went
  wrong (missing fields, privacy box not ticked, sending failed or spam) and
  stays gold when the message was sent.

## [1.6.2] - 2026-12-18

### Changed

- The feedback form's error and confirmation messages now use the site's body
  text style, and the message box lines up with the form fields, with the
  same side padding and a 1px gold border.

## [1.6.1] - 2026-12-18

### Fixed

- The send button on the feedback form can now be clicked anywhere on its
  arrow and a little around it, not only on the word itself.

## [1.6.0] - 2026-12-18

### Added

- A new "Feedback Template" page template for the guest feedback page: a title,
  a short text and three smileys (Zufrieden, Neutral, Unzufrieden), each
  linking to its own page. The smiley turns gold on hover.
- A new "Feedback Form Template" page template, shared by the Neutral and
  Unzufrieden feedback pages: a title, a short text, the chosen rating with its
  smiley, a back link to the feedback page and a Contact Form 7 form. The
  rating chosen on the page is sent along with the form, so one form serves
  both pages.

## [1.5.1] - 2026-12-14

### Changed

- The wedding page (Hochzeit) now matches the design on desktop, tablet and
  mobile: the spacing between sections, the text widths and the image heights
  were adjusted, the room image moved one column to the left on desktop, and
  on tablet and mobile the room photo now comes before its text.
- On tablet, the Alex Grill text now sits on the left and its title on the
  right, and the decoration title now comes before its text.
- The line under the side subtitles (for example "Unsere Räumlichkeiten") now
  always sits 44px below the text, also when the subtitle runs over two lines.
  This also moves the line a few pixels on the Le Jardin, Lounge & Bar and
  Bodega pages.

## [1.5.0] - 2026-12-14

### Added

- A new "Eat & Drink - Hochzeit Template" page template for the wedding page,
  with sections for the intro, the venues (Le Jardin and Alex Grill), the
  party, the decoration, a photo gallery, the hotel rooms and the spa.

## [1.4.1] - 2026-12-14

### Changed

- On tablet, the wedding button on the Bankette page now sits in the right
  column, under the second paragraph, instead of under the first one.

## [1.4.0] - 2026-12-14

### Added

- An optional button under the wedding text on the Bankette page. It comes
  from a new `wedding_link` link field and only shows once that field is
  filled in; until then the section looks exactly as before.

## [1.3.2] - 2026-12-10

### Changed

- On tablet, the room description on the rooms page (/zimmer/) now keeps a
  little space on its right, so it no longer runs right up to the room tabs.

## [1.3.1] - 2026-12-10

### Fixed

- On the rooms page (/zimmer/), switching between rooms on tablet and mobile
  no longer stacks the new room's text on top of the previous rooms' text.
  Only the active room is now shown in the Zimmer and Suite sliders.

## [1.3.0] - 2026-12-09

### Added

- An optional button (e.g. "Tisch reservieren") under the intro text on the
  Alex Grill, Le Jardin and Bodega Bacchus pages. It comes from a new
  `intro_link` link field on each page and fades in with the rest of the
  intro. While the field is empty the intro looks exactly as before.

## [1.2.1] - 2026-11-30

### Changed

- Tightened the spacing below the image in the Zermatt Unplugged section on
  desktop, bringing it closer to the text underneath.

## [1.2.0] - 2026-11-30

### Added

- A "Zermatt Unplugged Package 2027" section on the home page, between the
  Kultur section and the Alex Museum block. It holds a full-width image, the
  package dates, a title, a short description and a link, all editable from the
  home page's own fields, and it fades in on scroll like the sections around
  it. On tablet and mobile it follows the same layout as the Seminare section
  on the Stay page.

### Changed

- Development-only files (notes, build configuration, lint script) are no
  longer included in the package that gets installed on the server. They stay
  in the repository.

## [1.1.0] - 2026-11-27

### Added

- A "Hide Angebot archive" switch in Theme Options that takes the Angebote
  section off the public site in one go: the archive, the individual offers,
  the navigation entries and the offers slider on the rooms archive all
  disappear together, and come back by switching it off again. No code change
  is needed either way. While hidden, the URLs redirect to the home page of the
  visitor's language instead of returning a "page not found".

### Changed

- The Activities and Angebote archives now show the winter slider before the
  summer one.

### Fixed

- The Events and News lists in the WordPress admin no longer stop at 4 and 9
  entries respectively, which made it look as though posts were missing. The
  rule that paginates these archives on the public site was also being applied
  to the admin.

## [1.0.0] - 2026-09-22

### Added

- Simple Booking Syncro Box v4 on room pages, so the handoff to the booking
  engine can carry marketing parameters and the visitor's consent state.
- A noindex test page template for trying the booking widget in isolation.
- `npm run php:lint`, a dependency-free syntax check over the theme's PHP.

### Changed

- The booking widget is no longer rendered on room pages while the tracking
  results are being evaluated. The integration stays in place and the test page
  template still renders it, so it can be switched back on with a single line.

### Fixed

- The visitor's consent state now reaches the booking engine. The widget
  defaults ForwardConsentState to false and tests it strictly, so it has to be
  declared explicitly even though the vendor documentation states otherwise.
