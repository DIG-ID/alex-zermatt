# Alex Zermatt theme — working notes

## Arrow buttons (`.btn--arrow-right`, `--arrow-left`, `--arrow-down`, …)

Used in ~44 templates. The arrow is **not markup** — it is a `::after`
pseudo-element defined in `assets/sass/_components/_buttons.sass`:

```sass
&::after
  @apply block absolute bottom-0 -right-14 w-[141px] h-[14px] …
  content: url("data:image/svg+xml,…")
```

Two properties make it fragile, and both are intentional:

- It is `position: absolute` with `right: -3.5rem`, so it **deliberately sticks
  out ~56px to the right** of the button box.
- Inside its 14px-tall box, the horizontal line is drawn at `y ≈ 13.56` — i.e.
  flush with the **bottom edge**.

So anything that clips an ancestor will eat part of the arrow. The usual
symptom is the long underline disappearing while the small hook survives,
because the hook rises up away from the clipping edge.

### Rules when adding or editing a section with one of these buttons

1. **Bottom spacing on the section must be `padding`, not `margin`.** Sections
   in this theme carry `overflow-hidden` (it stops GSAP's `x`/`y` tweens from
   causing horizontal scroll). Margin sits *outside* the clipping box, so when
   the button is the last element the arrow lands exactly on the clip boundary
   and the line is shaved off. Use `pb-*`; `template-parts/pages/home/unplugged.php`
   hit this, `template-parts/pages/stay/seminare.php` is the correct reference.
2. **Leave horizontal room to the right** of the button's grid column, so the
   56px overhang has somewhere to go.
3. **Check all three breakpoints.** The button wrapper usually flips alignment
   (`text-right xl:text-left mr-16 xl:mr-0`), which moves the overhang around.

### Related: don't re-enable WP Rocket's Automatic Lazy Rendering

The same arrows were being clipped sitewide in production by WP Rocket's
"Automatic Lazy Rendering", which puts `content-visibility: auto` on
below-the-fold sections — that applies CSS containment, which clips exactly
this kind of overflowing pseudo-element. It is switched off from
`functions.php` with `add_filter( 'rocket_lrc_optimization', '__return_false', 999 )`.
That feature has no toggle in the WP Rocket settings screen, so the filter is
the only thing holding it back. Leave it in place.

## Misc

- `.btn-wrapper` carries no styling — it exists purely as a GSAP animation hook
  (`assets/js/gsap.js`).
- ACF field groups live **only in the database**; there is no `acf-json` sync in
  this theme, so new fields have to be created by hand in wp-admin.
