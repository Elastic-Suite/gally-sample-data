# Stationery - catalog data

> Catalog data sheet. To run the demo, use [`demo-papershop.md`](demo-papershop.md).

A stationery shop, a bookshop and a furniture business under one roof: 250 products, one price list
in euros, one catalog behind three shopfronts (`papershop_fr`, `papershop_en`, `papershop_de`).
French (`papershop_fr`) works best: the products are named in French and all live checks were made
there. Vector search also answers in English and German.

The demo itself is in [demo-papershop.md](demo-papershop.md). The English demo runs on the English shop,
`papershop_en`, with English search words; the French demo runs on `papershop_fr`.

## At a glance

| Item | In this shop |
|---|---|
| Products | 250 |
| Departments | 3: Écriture & papier 90, Livres 90, Mobilier 70 |
| Languages | French `papershop_fr`, English `papershop_en`, German `papershop_de` |
| Categories | 54, four levels, one of them built by a rule |
| Prices | 1.20 € to 1290 €, the widest range of the four shops |
| Out of stock | 11 products |
| On promotion | 51 products |
| Articles | 18, the most per product of any shop, each linking to real products |
| Product types | 199 simple, 51 with variants (some notebooks in three colours); each range has its own attributes |
| Autocomplete attributes | brand only |

## Categories

Ids, facets and counts measured live on `papershop_fr`.

| Category | Id | Products | What is special |
|---|---|---|---|
| Papeterie (root) | `cat_pap_1` | 250 | facets: Catégorie, Prix, Disponibilité, Nouveauté, En promotion, Marque, Pays de fabrication; its first 3 products fill the homepage "Notre sélection" |
| Écriture & papier | `cat_pap_2` | 90 | adds Matière, Couleur, Matières durables, Exclusivité; no Réglure at this level |
| Cahiers scolaires | `cat_pap_4` | 8 | adds Grammage, Réglure (6 values), Format, Reliure, Nombre de pages |
| Livres | `cat_pap_20` | 90 | adds Format, Reliure, Auteur, Nombre de pages, Année de parution. Langue du texte stays hidden: every book is in English on purpose, so one cover image serves every shopfront, and the storefront hides a filter with a single value |
| Littérature classique | `cat_pap_22` | 12 | Auteur: Charles Dickens 2, Jane Austen 2, Victor Hugo 2, and more |
| Mobilier | `cat_pap_38` | 70 | adds Matière, Couleur, Matières durables, Exclusivité, Largeur, Hauteur, Profondeur, Montage nécessaire; no Auteur |
| Bureaux | `cat_pap_40` | 8 | default sort is by position; prices 189 € to 829 € |
| Accessoires d'atelier | `cat_pap_52` | 5 | book ends only, though 25 products carry the brand Lumen Atelier |
| Sélection éco-responsable | `cat_pap_54` | 104 | rule-built: every product flagged sustainable; green "Éco" label, never on a book |

## Products worth knowing

| SKU | Name | Why |
|---|---|---|
| `PAP-PAP-AGE-008` | Agenda Vannerie, Poche | sustainable and on promotion at once - both marks on one card, opposite corners |
| `PAP-MOB-FAU-004` | Fauteuil de lecture Pigeonnier | 1290 €, top of the range, with width, height and depth |
| `PAP-PAP-CRA-003` | Crayon graphite Vannerie | 1.20 €, bottom of the range; first on a price sort |
| `PAP-LIV-CLA-001` | Orgueil et Préjugés - édition intégrale | a book: author, page count, year; no active related rule (the one of demo step 2.11 ships disabled), so the product page shows the related fallback: new arrivals |
| `PAP-PAP-CAH-001` | Cahier piqué Volute | ten filters (the most, shared by every school notebook) and three colours |
| `PAP-PAP-CRO-002` | Carnet de croquis Estampe | out of stock, so "add to cart" is disabled |
| `PAP-PAP-PLU-001` | Stylo plume Encrier | no active cross-sell rule of its own (the one of demo step 2.12 ships disabled), so a cart holding only it shows the eco-friendly fallback |

## Searches worth knowing

| Term | Language | Measured result | What it shows |
|---|---|---|---|
| `papier` | `papershop_fr` | 49; all five suggestion sections filled | sustainable boost fires; popular searches: papier dessin, papier machine, papier aquarelle |
| `atelier` | `papershop_fr` | 25: Écriture & papier 12, Livres 5, Mobilier 8 | three ranges on one page; all 25 come from the brand Lumen Atelier |
| `chêne` | `papershop_fr` | 23, all furniture | brands Chêne & Fer 15, Boisclair 5 |
| `cahier` | `papershop_fr` | 8 | popup offers Marque, Matière, Couleur, Réglure, Reliure |
| `cahir`, `stilo`, `crayom`, `ajenda` | `papershop_fr` | 39, 15, 15, 8 | typos recovered (`stilo` = `stylo`, `ajenda` = `agenda`) |
| `krayon`, `kaier`, `karnet`, `buro`, `chèze` | `papershop_fr` | 15, 35, 8, 30, 28 | phonetic matches, low scores |
| `voyage` | `papershop_fr` | 8 | name matches rank above description matches |
| `édition` | `papershop_fr` | 69 | 1 product on promotion in the top 8 (6th), on a fresh load, measured 2026-11-27 |
| `siège`, `rentrée` | `papershop_fr` | 0, 0 | no thesaurus covers them; `chaise` 8, `fauteuil` 7 |
| `calepin` | `papershop_fr` | the 23 notebooks, school notebooks and pads, like `carnet` | synonym `calepin` = `carnet`, which also gets the `carnet` expansion |
| `austen` | `papershop_fr` | 2 books in the autocomplete Products column | found by the author name; no Author section any more, only the brand is in autocomplete |
| "furnish a home office" | `papershop_en` | 0 from the search box; vector page: a desk, a desk chair, a desk lamp | intent across a range |
| "aménager mon bureau" | `papershop_fr` | 0 from the search box; vector page: desks, then a desk lamp and an office chair | intent across a range |
| "organiser son planning" | `papershop_fr` | 0 from the search box; vector page: 8 diaries in the first 9 | an intent, and the shop says "agenda" |
| "Füllfederhalter" | `papershop_de` | 0 from the search box; vector page: every fountain pen | the shop says "Füllhalter" |

## Recommendations in the shop

Starting state, before demo steps 2.11-2.12, measured live on `papershop_fr` on 2026-12-08. The
links open the French shop (`papershop_fr`); the same SKUs give the same products in `papershop_en`
and `papershop_de`. In French the strips are titled "Sur la même étagère" (product page) and
"À glisser dans votre sac" (cart); in English "On the same shelf" and "To slip into your bag".

The product page shows two strips. The first asks for related products and falls back to
cross-sell, up to 6. The second, "Nos plus belles pièces" ("Our finest pieces"), asks for upsell, up to 6. The
cart asks for the cross-sell of its products, up to 8.

Each recommender is a rule on categories and attributes, not a list of products. There are 15
active ones: specific rules for a few categories, and fallbacks that run after them and fills the
places they leave. Two more ship disabled, for demo steps 2.11 and 2.12.

- Related: Suspense & imaginaire, and Fauteuils de lecture - same family. Fallback: new arrivals,
  on every product.
- Cross-sell: Livres to Liseuses and Serre-livres; Bureaux & tables to Chaises de bureau and
  Lampes de bureau; Cahiers & carnets to Stylos bille & rollers and Crayons. Fallback:
  eco-friendly products, for products outside those three categories.
- Upsell: Littérature classique from 10 €, Stylos plume from 44 € - the pricier part of the same
  shelf. Fallbacks per universe, so a book offers books and not a desk, each
  in two price tiers:
  - Écriture & papier: under 15 € to 15 € and up, 15 to 39 € to 40 € and up;
  - Livres: under 15 € to 15 € and up, 15 to 29 € to 30 € and up;
  - Mobilier: under 500 € to 500 € and up, 500 to 999 € to 1 000 € and up.

Specific rules have priority 10 and run first, fallbacks have priority 100. A rule created in the
back office gets priority 0 and runs before both. Every target keeps in-stock products only.

| Where | Open or add | What shows | Why |
|---|---|---|---|
| Product page | [Orgueil et Préjugés](https://demo.gally.dev/example/papershop_fr/product/PAP-LIV-CLA-001) (`PAP-LIV-CLA-001`) | related, 6 new arrivals: Carnet de croquis Rémige, Calendrier Bruyère, Calendrier Clairière, Roller Colline, Crayon graphite Tourbière, Crayon graphite Genévrier. Upsell, 6: Les Misérables, De grandes espérances, Moby Dick, Faust, Notre-Dame de Paris, Contes de l'enfance et du foyer | classics have no active related rule (the one of demo step 2.11 ships disabled), so the related fallback shows; the classics upsell rule fills 5 places, the Livres fallback (15 € and up) the last one |
| Product page | [Stylo plume Encrier](https://demo.gally.dev/example/papershop_fr/product/PAP-PAP-PLU-001) (`PAP-PAP-PLU-001`) | related: the same 6 new arrivals. Upsell, 3: Stylo plume Sillage, Vasque, Pigeonnier (the only fountain pens above it in stock) | the fountain pens upsell rule (Marelle, 48 €, is out of stock); the Écriture & papier fallback (40 € and up) finds the same three pens |
| Product page | [Fauteuil de lecture Pigeonnier](https://demo.gally.dev/example/papershop_fr/product/PAP-MOB-FAU-004) (`PAP-MOB-FAU-004`) | related, 6: Fauteuil de lecture Clairière, Bastide, Tourbière, Genévrier, Lucarne, Balluchon. No upsell strip | the related rule of Fauteuils de lecture; at 1 290 € nothing in the shop costs more |
| Cart | add [Bureau Bastide](https://demo.gally.dev/example/papershop_fr/product/PAP-MOB-BUR-001) (`PAP-MOB-BUR-001`) | 8 office chairs, from Vannerie to Grisaille | the cross-sell rule of Bureaux & tables; the chairs fill the 8 places before the lamps |
| Cart | add only Stylo plume Encrier | 8 eco-friendly notebooks: Cahier piqué Volute, Marelle, Guéret, and others | no active cross-sell rule for Stylos plume (the one of demo step 2.12 ships disabled), so the eco fallback fills the strip |

- The fallbacks come in index order and are the same on every page they cover: something to show,
  not a recommendation. They will be replaced once the Recommender can match on "same attribute as
  the product shown" or on shopper behaviour.
- A cart fills its strip from its first product, in SKU order. The eco fallback leaves out the
  three categories with a cross-sell rule so it does not push theirs out, but a cart whose first
  product has no rule still shows only eco products: a Bibliothèque with a Bureau Bastide shows 8
  eco notebooks, not the chairs.
- After demo step 2.11, a classic's product page shows the related classics instead of the new
  arrivals. After step 2.12, the pen's cart shows the seven inks, and one eco notebook in the
  eighth place.

## Merchandising configured

- **Boosts**
  - "pap: eco products first in Sélection éco-responsable" - active, +100, all three shopfronts. Lifts sustainable products on
    searches containing `papier` or `paper`, and in `cat_pap_54`.
  - "Demo pap 2.4: exclusives first" - inactive, +80, Exclusivité = true, on any search. Switched on:
    `carnet` moves its two exclusive sketchbooks from 4th and 8th to the first two places, `stylo`
    moves Stylo plume Marelle from 5th to 1st.
  - "Demo pap 2.5: promotions first" - inactive, +100, `papershop_fr` only, Promotion (`sale`) = true, on any search. Demo
    step 2.5 turns it on.
- **Thesaurus**
  - synonyms, one thesaurus per shopfront: `calepin` = `carnet` (fr), `planner` = `diary` (en), `füller` = `füllhalter` (de); `polar` = `policier` (fr), **disabled**: step 2.1 of the demo turns it on
  - expansion `carnet` -> `cahier`, `bloc` (`papershop_fr` only, one way)
  - expansion `rentrée` -> `cahier`, `crayon`, `stylo`, `agenda` (`papershop_fr` only),
    "Demo pap 2.2 fr: rentrée + cahier, crayon, ...", **disabled**: step 2.2 of the demo turns it on
  - for the English demo, both `papershop_en` only and **disabled**: synonym `crime novel` =
    `detective novel`, "Demo pap 2.1 en: crime novel = detective novel" (step 2.1: 0 results
    become 5); expansion `school` -> `exercise book`, `pencil`, `pen`, `diary`, "Demo pap
    2.2 en: school + exercise book, pencil, ..." (step 2.2: 0 results become 46)
- **Rule-built (virtual) category** - "Sélection éco-responsable" `cat_pap_54`, 104 of 250 products.
- **Recommenders** - 15 rules: 2 related, 3 cross-sell and 2 upsell on categories and price, plus
  8 low-priority fallbacks (6 for upsell: two price tiers in each universe). Every product page
  shows a related strip, and an upsell strip except for the priciest products of its universe
  (40 € and up in Écriture & papier, 30 € and up in Livres, 1 000 € and up in Mobilier). Two more ship
  disabled, priority 0, `papershop_fr` only, for demo steps 2.11 and 2.12: "Demo pap 2.11: related within Littérature classique" and
  "Demo pap 2.12: cross-sell Stylos plume to Encres & recharges".
- **Autocomplete attributes** - `pap_brand` only, so the section added in step 2.9 (Pays de
  fabrication) stands out. The other attributes stay facets.
- **Popular searches** - the fixtures hold 91 `papershop_fr` search events on 48 terms, none
  misspelt. 15 found nothing, `polar` first (7 sessions), then `cartable`, `calculatrice`,
  `puzzle`, `carte cadeau`. Examples: `rom` -> roman policier, romans ados; `sey` -> seyès;
  `hug` -> hugo.
- **Vector search** - the vector search page offers suggested queries measured on this shop; in
  English and German the last one is a control that keyword search handles. In French both
  ("aménager mon bureau", "organiser son planning") return 0 by keyword and the right products
  by vector; the model is weak in French and no other candidate tried held up. "Use on no result" is
  off. Switched on, it rescues "siège de bureau", "meubler un bureau" and "histoire de détective",
  but returns exactly 100 products (the K value) for any phrase, even `zzqx` (measured 2026-12-09).

## Known gaps

- The price filter range is wrong on every page: on the whole catalog it stops at 10 euros. The
  price sort works.
- The search history has no misspellings in it. Spelling tolerance in the search itself works, see the typos above.
- All 90 books show "Langue du texte: Anglais", French titles included.
- The popularity value of every suggested search term is 0.
- In German the vector control query "Märchen" also returns 0 from the search box.
- Variants are shallow: 51 products have them, but nothing compares with the 27-variant shoe of
  the Fashion catalog.
- Recommendations come in a fixed order (the index order), not by popularity, and a rule cannot
  refer to the product shown ("same colour", "more expensive than this one"). A cart fills its
  strip from its first product before the next one.
- "Matières durables" is hidden on the root category: only 160 of 250 products carry a value.
- In the admin, the first save of a category's default sorting or virtual rule returned HTTP 500
  twice; the same save again worked.

## Sources and reproducing

Figures carried over from the earlier demo script (measurement date not recorded). Category ids,
facets, searches, boosts and recommenders measured live on `papershop_fr` on 2026-11-02.
Thesaurus and recommender counts recounted from the fixtures (`src/DataFixtures/02_papershop/`).

**Measured live on 2026-11-27**, on a fresh load of this branch:

- `édition` in `papershop_fr`: 69 books, 1 on promotion in the top 8 (6th)
- synonyms: `calepin` and `carnet` 23 each in `papershop_fr`, `planner` and `diary` 8 in
  `papershop_en`, `füller` and `füllhalter` 8 in `papershop_de`. The `calepin` pair was set over the
  API to match the fixture, not loaded from it

This catalog was generated, not written by hand (the `gally-sample-data` skill,
`references/authoring.md` §9). Its generator version and seed are not recorded.

**Reproducing**

- Load it with `make fixtures_load catalogs=02_papershop`. It erases the database and asks for
  confirmation. Do not pipe `y` into it without `catalogs=`: the load is skipped with no message.
  Boosts, thesauri, recommenders and vector search need the premium bundles.
- A figure is **expected** (read from the fixtures in `src/DataFixtures/02_papershop/`) unless this
  section says it was **measured** live, with its date.
- Measure on a fresh load, or after the demo guide's Reset section. What the demo turns on live
  (the disabled "Demo" thesaurus, boost and recommenders, and the settings named in its steps)
  changes search results.
