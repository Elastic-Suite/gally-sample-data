# Fashion - catalog data

> Catalog data sheet. To run the demo, use [`demo-fashion.md`](demo-fashion.md).

An apparel shop: 433 products, almost all sold in several colours and sizes, one price list in
euros, one catalog behind three shopfronts (`fashion_fr`, `fashion_en`, `fashion_de`). French is the
reference language and works for search and suggestions. Vector search works best in English:
the model is English-first. In French, keep to short phrases, as demo step 2.3 does.

The demos are listed in [README.md](README.md).

## At a glance

| Item | In this shop |
|---|---|
| Products | 433, of which 409 sold in several colours or sizes |
| Departments | 6: Femme 201, Homme 55, Chaussures 50, Sacs & Maroquinerie 35, Accessoires & Bijoux 52, Sport & Performance 40 |
| Languages | French `fashion_fr`, English `fashion_en`, German `fashion_de` |
| Categories | 63, four levels deep, the most of any shop, shared with papershop and Luma |
| Prices | 12.90 € to 349.90 € |
| Out of stock | 20 products, spread across every department |
| On promotion | 72 products, each with its old price struck through |
| Articles | 15, found by the same search box as the products |
| Product types | widest product: 27 colour and size combinations, on each of 50 shoes |
| Autocomplete attributes | brand only |

## Categories

Product counts from the fixtures; facets measured live on `fashion_en`.

| Category | Id | Products | What is special |
|---|---|---|---|
| root | `cat_fsh_1` | 433 | facets: Category, Price, Availability, New, On sale, Colour, Brand |
| Robes & Combinaisons (Dresses & Jumpsuits) | `cat_fsh_16` | 40 | adds Clothing size, Dress length, Occasion, Dress fabric, Backless, Dress colour; the promotions boost applies here |
| Robes de soirée (Evening Dresses) | `cat_fsh_20` | 8 | matches the article "Choisir sa robe de soirée" |
| Chaussures (Shoes) | `cat_fsh_44` | 50 | adds Shoe size, Heel height, Shoe material, Sole type, Vegan |
| Baskets & Sneakers (Trainers & Sneakers) | `cat_fsh_45` | 8 | home of the 27-variant trainer |
| Accessoires & Bijoux (Accessories & Jewelry) | `cat_fsh_54` | 52 | no Colour facet, only Brand |

## Products worth knowing

| SKU | Name | Why |
|---|---|---|
| `FSH-CHA-BA-001` | Basket minimaliste en cuir blanc Essential | 27 colour and size combinations on one card, like 49 other shoes |
| `FSH-FRO-RC-001` | Robe courte en lin lavé Riviera | eight filters, the most of any product - 40 dresses tie |
| `FSH-MAN-BC-001` | Perfecto en cuir d'agneau Rebel | 349.90 €, top of the range |
| `FSH-LIN-CS-002` | String en microfibre Seconde Peau | 12.90 €, bottom of the range |
| `FSH-FTP-BL-001` | Blouse en soie col lavallière Éléonore | related: 6 other women's tops; in the cart: 8 bottoms; no upsell, at 89.90 € it is above the top tier of women's tops |
| `FSH-FTP-BL-002` | Top fluide imprimé floral Printemps | on promotion, 39.90 € with 49.90 € struck through |
| `FSH-FTP-BL-003` | Blouse à volants col montant Victoire | out of stock, so "add to cart" is disabled |
| `FSH-FTP-TS-001` | T-shirt col rond basique coton bio | related and cross-sell rules, like the blouse |

## Searches worth knowing

| Term | Language | Measured result | What it shows |
|---|---|---|---|
| `lin` | `fashion_fr` | six of the seven suggestion sections, all but popular searches | richest suggestion panel |
| `robe` | `fashion_fr` | top 6 all on promotion | promotions boost fires; 8 popular-search suggestions |
| `jupe` | `fashion_fr` | plain relevance order | no boost on this term |
| `chandail` | `fashion_fr` | the jumpers | synonym `chandail` = `pull` |
| `dress` | `fashion_en` | top 6 all on promotion; 9 popular-search suggestions | boost; popup offers Colour and Brand |
| `bracellet`, `dres`, `neckless`, `Ohringe` | fr, en, en, de | the right products | misspellings recovered |
| `robe de soirée` | `fashion_fr` | 10 products and 2 articles | editorial and products in one search |
| `leather` | `fashion_en` | 100, 22 of them LuxeLine | the query where the inactive LuxeLine boost shows when switched on |
| "something to wear to the beach" | `fashion_en` | 0 from the search box; vector page: a beach poncho, swim shorts | search by meaning |
| "tenue de soirée" | `fashion_fr` | 0 from the search box; vector page: two evening dresses in the top four | French short phrases work |

## Recommendations in the shop

Starting state, before demo steps 2.11-2.12, measured live on `fashion_fr` on 2026-12-09. The links
open the French shop (`fashion_fr`); the same SKUs give the same products, translated, in
`fashion_en` and `fashion_de`. The strips are titled:

| Strip | French | English |
|---|---|---|
| Product page, related | Dans le même esprit | In the same spirit |
| Product page, upsell | Pièces d'exception | Statement pieces |
| Cart | Pour compléter la tenue | Complete the look |

The product page asks for related products and falls back to cross-sell, up to 6, then for
upsell, up to 6, in a second strip. The cart asks for the cross-sell of every product in it and
merges the lists, up to 8.

The rules work on categories and price, not on lists of products, so a product added later is
covered too. They work on sections (Femme > Hauts, Homme > Bas, Chaussures...), which keep women's
and men's clothes apart:

- **Related:** the same family first, for 8 families of bags and accessories, where a section
  mixes things that do not replace each other. Then the same section.
- **Cross-sell:** 13 outfit pairings, such as women's tops to bottoms, belts and handbags, or
  dresses to pumps, sandals, handbags and jewellery.
- **Upsell:** the same section, in two price tiers. The most expensive products of a section get
  no upsell.

Targets keep in-stock products only, in a fixed order. All 433 products show a strip on their
page, 344 an upsell, and 343 show a strip in the cart.

| Where | Open or add | What shows | Why |
|---|---|---|---|
| Product page | [Blouse en soie col lavallière Éléonore](https://demo.gally.dev/example/fashion_fr/product/FSH-FTP-BL-001) (`FSH-FTP-BL-001`) | related, 6 tops: Top fluide imprimé floral Printemps, Top cache-cœur en jersey Milano, Top à épaules dénudées Capri, Blouse satinée Lumière col V, Top péplum en crêpe Alma, Blouse en lin lavé Côte d'Azur. No upsell | section rule of Femme > Hauts. At 89.90 € the blouse is above the top tier of the section (70 €) |
| Product page, with upsell | [T-shirt col V coton pima](https://demo.gally.dev/example/fashion_fr/product/FSH-FTP-TS-002) (`FSH-FTP-TS-002`) | related, 6 tops, starting with the blouse Éléonore. Upsell, 6: the blouse Éléonore, Blouse satinée Lumière col V, Blouse en lin lavé Côte d'Azur, Top asymétrique drapé Soir, Chemisier en popeline blanche classique Hélène, Chemisier oversize en coton rayé Marin | section rule; upsell of women's tops from 50 € |
| Product page, section fallback | [Collant opaque 80 deniers Everyday](https://demo.gally.dev/example/fashion_fr/product/FSH-LIN-CC-001) (`FSH-LIN-CC-001`) | related, 6 bras, from Soutien-gorge triangle en dentelle florale Poème to Soutien-gorge bustier en dentelle Couture. Upsell, 6: two bras and four pieces of nightwear | tights have no rule of their own, so the Lingerie & Homewear rule fills the strip. It is the "before" of demo step 2.11 |
| Cart | add the blouse `FSH-FTP-BL-001` | cross-sell, 8 bottoms: Pantalon cigarette 7/8 en crêpe Bureau, Pantalon palazzo fluide Liberté, Pantalon cargo large poches latérales Scout, Pantalon habillé à pinces Tailleur, Jogging en molleton premium Détente, Pantalon flare taille haute années 70 Retro, Pantalon en cuir vegan Rebel, Jean skinny taille haute Power Stretch | pairing of women's tops. The bottoms come first in its fixed order and take the 8 places, so belts and handbags do not show |

- **No cart strip:** capes and ponchos have no active cross-sell: their
  demo rule ships disabled. A cart holding only
  [Cape en laine mélangée Élégance](https://demo.gally.dev/example/fashion_fr/product/FSH-MAN-CP-001)
  (`FSH-MAN-CP-001`) shows no strip. It is the "before" of demo step 2.12.
- **The same product in two strips:** the T-shirt's related and upsell strips share the blouse
  Éléonore. A rule cannot leave out what another strip already shows.

## Merchandising configured

- **Boosts**
  - "fsh: sale items first in Dresses & Jumpsuits" - active, +100, all three shopfronts. Lifts products on sale on searches
    containing `robe` or `dress`, and in `cat_fsh_16`. Switched off, `dress` becomes a flat,
    mixed order.
  - "Demo fsh 2.4: leather first" - inactive, +80, Leather (`fsh_is_leather`) = true (82 of 433
    products), on any search. Switched on: the four leather clutches take the top 4 of `clutch`;
    `bag` barely changes, because nearly every bag is leather already.
  - "Demo fsh 2.5: new products first" - inactive, +100, Nouveauté = true,
    all three shopfronts, on any search. Shipped disabled for demo step 2.5.
- **Thesaurus**
  - synonyms, one thesaurus per shopfront: `chandail` = `pull` (fr), `sweater` = `jumper` (en), `portemonnaie` = `geldbörse` (de)
  - expansion `veste` -> `manteau`, `trench` (`fashion_fr` only, one way)
  - disabled, for demo steps 2.1 and 2.2 (`fashion_fr` only): "Demo fsh 2.1 fr: stiletto = talon aiguille",
    and the expansion "Demo fsh 2.2 fr: réveillon + soirée, sequins, ..." (also paillettes,
    fourreau, taffetas)
  - disabled, for the English demo steps 2.1 and 2.2 (`fashion_en` only): "Demo fsh 2.1 en:
    pantyhose = tights", and the expansion "Demo fsh 2.2 en: nye + evening, sequin, ..." (also
    taffeta). The English demo guide runs on `fashion_en`, with English search words.
- **Rule-built (virtual) categories** - none.
- **Recommenders** - 56 active rules on categories and price, for the three shopfronts. The
  storefront shows all three kinds.
  - related: 8 family rules, priority 10, then 12 section rules, priority 100
  - cross-sell: 13 outfit pairings
  - upsell: 23 rules, two price tiers per section (one for Homme > Manteaux & Vestes, 8 products)
  - disabled, for demo steps 2.11 and 2.12 (all three shopfronts, priority 0): related Collants &
    Chaussettes to the same category, cross-sell Capes & Ponchos to Chapeaux & Bonnets
- **Autocomplete attributes** - `fsh_brand` only, so the section added in step 2.9 (Dress
  length) stands out. The other attributes stay facets.
- **Vector search** - the vector search page offers suggested queries measured on this shop: the
  first ones return 0 from the search box, the last one is a control that keyword search handles.
  In German only the first two return 0: `Abendkleid` finds four.

## Known gaps

- No sortable product specification. The sort list offers relevance, name, price, availability and
  creation date, plus Accessory_brand and Date_of_manufacture, raw labels from another shop.
- No rule-built category. The Hardware and Stationery catalogs each have one.
- Recommendations are rules on categories and price, not learned from tracking data. They come
  in a fixed order: tights show bras, and a blouse's cart shows only bottoms. A rule cannot say
  "the same brand" or "more expensive than this product".
- Some SKUs carry a different product name per language, with the same price, stock and category:
  `FSH-FTP-BL-002` is "Top fluide imprimé floral Printemps" in French and "Cold shoulder V-neck top
  Grace" in English; `FSH-FTP-BL-003` is "Blouse à volants col montant Victoire" and "Sheer chiffon
  blouse with ribbon collar Cloud".
- The article pages do not link to products.
- The vector model is English-first: keep French and German queries to short phrases.

## Sources and reproducing

Figures carried over from the earlier demo script (measurement date not recorded). Facets, boosts,
suggestions and recommenders of `fashion_en` / `fashion_fr` checked live on 2026-11-02. Category
counts and thesaurus recounted from the fixtures (`src/DataFixtures/01_fashion/`); recommender
counts, coverage and the recommendation examples measured on 2026-12-09.

**Measured live on 2026-11-27**, on a fresh load of this branch:

- synonyms: `chandail` and `pull` 19 each in `fashion_fr`, `sweater` and `jumper` 13 in
  `fashion_en`, `portemonnaie` and `geldbörse` 6 in `fashion_de`

**Reproducing**

- Load it with `make fixtures_load catalogs=01_fashion`. It erases the database and asks for
  confirmation. Do not pipe `y` into it without `catalogs=`: the load is skipped with no message.
  Boosts, thesauri, recommenders and vector search need the premium bundles.
- A figure is **expected** (read from the fixtures in `src/DataFixtures/01_fashion/`) unless this
  section says it was **measured** live, with its date.
- Measure on a fresh load, or after the demo guide's Reset section. What the demo changes live
  (the "Demo fsh 2.x" items it enables, and the settings named in its steps) changes search results.
  The "Demo fsh 2.x" items ship disabled.
