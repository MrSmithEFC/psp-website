# PSP wow displays

Memorable ways to show things on a website, made to be sold singly or in sets for PSP Tokens.
`index.html` is the browsing page. It needs a web server (it will not run from a double-click on every browser).
This folder is left out of the website upload zips (`.gitattributes`).

## Put one on a site

1. Copy the `wow/` folder to the site.
2. Add to the page: `<link rel="stylesheet" href="wow/wow.css">` and `<script src="wow/wow.js" defer></script>`.
3. Write the content as ordinary HTML:

```html
<section class="wow" data-wow="window" data-shop="Harrow &amp; Vale">
  <header class="wow-head"><h2>Homes in our window</h2><p>Take one down for a closer look.</p></header>
  <div class="wow-items">
    <article data-price="£485,000" data-tag="New">
      <img src="photos/one.jpg" alt="Stone cottage"><h3>Thatch End</h3><p>Three bedrooms and a walled garden.</p>
    </article>
  </div>
</section>
```

Only the display that a page uses is downloaded. Without JavaScript, or if a display fails, visitors see that plain list. Every display also has a "See as a plain list" button, works by touch, mouse and keyboard buttons, and calms down for people who have asked their device for less movement.

**Colours and fonts** come from the site's own `--bg --text --primary --accent --panel --head --body` (all 250 example sites have them). To override, set `--wow-bg --wow-ink --wow-brand --wow-accent --wow-panel --wow-head --wow-body` on the section. Handwriting in Postcards and The Sealed Letter uses the Google font Caveat if the page loads it, and a system script font if not.

**Options** for each display are listed in the comment at the top of `wow/displays/<name>.js`.

## Add a new display

1. `wow/displays/<id>.js`: `Wow.add('<id>', { mount: function (api) { ... } });` and `wow/displays/<id>.css`. Copy a small one such as `fan` to start. `api` gives the items, stage, buttons, dragging, animation loop, readable colours and the "calm" flag; see `wow/wow.js`.
2. Add an entry at the end of `WOW` in `catalogue.js` (sample words, photos, suggested tokens) and, if wanted, to a set in `WOW_SETS`.
3. Add `covers/<id>.jpg`, 800 x 600.

A display can also be shown in several kinds of business: give its entry a `uses` list (see `billboard`), and each one gets its own link, such as `#billboard/2`.

The Pop-Up Book, The Washing Line and The Snow Globe draw in 3D (WebGL 2). Where that is missing, visitors get the plain list. Sound (board, camera, records, sweets) is always off until the visitor turns it on.

Prices and sets in `catalogue.js` are suggestions until Mr Smith decides.
Photos: Pixabay, listed in `photos/PHOTO CREDITS.md`. Never use a client's photos here.
