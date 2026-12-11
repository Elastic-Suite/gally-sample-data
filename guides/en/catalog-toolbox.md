# Hardware - catalog data

> Catalog data sheet. To run the demo, use [`demo-toolbox.md`](demo-toolbox.md).

A DIY and hardware shop: 525 products, one price list in euros, one catalog behind three shopfronts
(`toolbox_fr`, `toolbox_en`, `toolbox_de`). French is the reference language. Vector search is
strongest in English (`toolbox_en`); in French it works on short phrases, as demo step 2.3 shows.

The demos are listed in [README.md](README.md). The English demo runs on the English shop
(`toolbox_en`), with English search words; the French demo runs on `toolbox_fr`.

## At a glance

| Item | In this shop |
|---|---|
| Products | 525, all sold as a single item - no variants |
| Departments | 11: hand tools, power tools, batteries and chargers, accessories, paint, plumbing, electrical, hardware, garden, safety, workshop machines |
| Languages | French `toolbox_fr`, English `toolbox_en`, German `toolbox_de` |
| Categories | 85, three levels, one of them built by a rule |
| Prices | 3.90 € to 699.90 € |
| Out of stock | 11 products |
| On promotion | 38 products |
| Articles | 15 |
| Product types | simple only; 48 filters, 6 of them sortable specifications |
| Autocomplete attributes | brand only |

## Categories

Product counts from the fixtures (`toolbox_fr`), except the rule-built one.

| Category | Id | Products | What is special |
|---|---|---|---|
| Outillage électroportatif (Power Tools) | `cat_tbx_10` | 61 | densest filters: Sans fil, Tension, Type de moteur, Vitesses, Marque; no power value, so a power sort does nothing |
| Perceuses & Visseuses (Drills & Drivers) | `cat_tbx_11` | 10 | drills; the cordless ones lead a `perceuse` search |
| Batteries & Chargeurs (Batteries & Chargers) | `cat_tbx_19` | 25 | 12V, 18V, 36V batteries and chargers |
| Protection des yeux (Eye Protection) | `cat_tbx_69` | 5 | part of Sécurité & EPI (Safety & PPE, 35 products) |
| Machines d'atelier (Workshop Machines) | `cat_tbx_76` | 49 | sort by "Puissance (W)" works here, smallest machine first |
| Rénover sa salle de bain (Bathroom makeover) | `cat_tbx_85` | 38 | rule-built on the Projet attribute: every product for a bathroom, from 7 universes; in the main menu only |

## Products worth knowing

| SKU | Name or type | Why |
|---|---|---|
| `TBX-ELP-PV-001` | Perceuse-visseuse sans fil ForceMax 18V 50 Nm | one of the 31 cordless products the boost lifts; has related, cross-sell and upsell rules |
| `TBX-MAT-TM-002` | Fraiseuse d'établi AtelierPro | 699.90 €, top of the price range |
| `TBX-PEI-BA-003` | Ruban de masquage peintre bleu | 3.90 €, bottom of the price range |
| `TBX-ELP-SE-008` | Scie à onglet 216 mm 1500W | out of stock, so "add to cart" is disabled |
| `TBX-OAM-TV-005` | Jeu de 7 tournevis isolés 1000V | on promotion, 34.90 € down from 39.90 € |

## Searches worth knowing

| Term | Language | Measured result | What it shows |
|---|---|---|---|
| `perceuse` | `toolbox_fr` | all five suggestion sections: popular searches, brand, products, category, articles | cordless boost fires; article "Bien choisir sa perceuse-visseuse" suggested |
| `ponceuse` | `toolbox_fr` | plain relevance order | no boost on this term |
| `disqueuse` | `toolbox_fr` | the angle grinders | synonym `disqueuse` = `meuleuse` |
| `Bohrschruber` | `toolbox_de` | the right products | misspelling recovered |
| `sandre` | `toolbox_en` | the right products | misspelling of "sander" taken from real search logs, recovered |
| `forcemax` | `toolbox_fr` | three suggestion sections, brand and its products | a brand name |
| "protect my eyes while drilling" | `toolbox_en` | 0 from the search box; vector search page returns safety goggles, a face visor, safety glasses | no product text contains "eyes" or all of the words |

## Recommendations in the shop

Starting state, before demo steps 2.11-2.12, measured live on `toolbox_fr` on 2026-12-09. The links
open the French shop (`toolbox_fr`); the same SKUs give the same products in `toolbox_en` and
`toolbox_de`. The strips are titled:

| Strip | French | English |
|---|---|---|
| Product page, related | Dans le même rayon | In the same aisle |
| Product page, upsell | Pour les bricoleurs les plus exigeants | For the most demanding DIYers |
| Cart | N'oubliez pas | Don't forget |

The product page asks for related products and falls back to cross-sell, up to 6, then for
upsell, up to 6, in a second strip. The cart asks for the cross-sell of every product in it and
merges the lists, up to 8.

The rules work on categories and price, not on lists of products, so a product added later is
covered too:

- **Related:** the same family first, for 20 families of hand tools, power tools and accessories: all
  but the measuring tools. Then
  the same universe (Outillage à main, Peinture...).
- **Cross-sell:** 13 pairings between families, such as drills to batteries, chargers, bits
  and safety glasses.
- **Upsell:** the same universe, in two price tiers. The most expensive products of a universe
  get no upsell.

Targets keep in-stock products only, in a fixed order. All 525 products show a strip on their
page, 447 an upsell, and 227 show a strip in the cart.

| Where | Open or add | What shows | Why |
|---|---|---|---|
| Product page | [Perceuse-visseuse sans fil ForceMax 18V 50 Nm](https://demo.gally.dev/example/toolbox_fr/product/TBX-ELP-PV-001) (`TBX-ELP-PV-001`) | related, 6 drills: the same drill as a kit 2x4Ah, ForceMax 18V Brushless 82 Nm and its kit, ForceMax 12V 30 Nm, TurboTec 18V 55 Nm and its kit. Upsell, 6: the 50 Nm kit, the Brushless 82 Nm and its kit, the TurboTec kit, an impact driver 350 Nm, an impact wrench 400 Nm | family rule of Perceuses & Visseuses; upsell rule of the power tools from 110 € |
| Product page, universe fallback | [Mètre ruban 5 m](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`) | related, 6 screwdrivers, from Jeu de 6 tournevis plat et cruciforme to Tournevis dynamométrique réglable 1-5 Nm. Upsell, 6: two screwdriver sets, a bit holder, two spanner sets, an adjustable spanner | measuring tools have no family rule, so the hand-tools rule fills the strip. It is the "before" of demo step 2.11 |
| Cart | add the drill `TBX-ELP-PV-001` | cross-sell, 8 batteries: ForceMax 18V 2.0, 4.0, 5.0 and 8.0 Ah, TurboTec 18V 2.0, 4.0, 5.0 and 6.0 Ah | drills pairing. The batteries come first in its fixed order and take the 8 places, so bits and glasses do not show |
| Cart, two products | add the drill and the hammer drill `TBX-ELP-PV-010` | the same 8 batteries | both are drills: one pairing, merged without duplicates |

- **No cart strip:** hand tools have no cross-sell. A cart holding only
  [a screwdriver](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-001)
  (`TBX-OAM-TV-001`) or the tape measure shows no strip. The screwdriver is the "before" of demo
  step 2.12.
- **No upsell:** [Peinture murale mat blanc 10 L PeintExpress](https://demo.gally.dev/example/toolbox_fr/product/TBX-PEI-PM-001)
  (`TBX-PEI-PM-001`), 49.90 €, is above the top paint tier (40 €), so it shows only the related
  strip.
- **The same product in two strips:** the drill's related and upsell strips share four products.
  A rule cannot leave out what another strip already shows.

## Merchandising configured

- **Boosts**
  - "tbx: cordless first in Power tools" - active, +100, all three shopfronts. Lifts products with Sans fil = yes on
    searches containing `perceuse` or `drill`, and in the category Outillage électroportatif `cat_tbx_10`.
  - "Demo tbx 2.4: brushless first" - inactive, +80, motor type = brushless, on any search. Shipped off so it
    can be switched on from the admin.
  - "Demo tbx 2.5: promotions first" - inactive, +100, Promotion = yes, on any search,
    all three shopfronts. Shipped off for demo step 2.5.
- **Thesaurus**
  - synonyms, one thesaurus per shopfront: `disqueuse` = `meuleuse` (fr), `spanner` = `wrench` (en), `flex` = `winkelschleifer` (de)
  - expansion `visseuse` -> `perceuse`, `tournevis` (`toolbox_fr` only, one way)
  - shipped off for demo steps 2.1 and 2.2, `toolbox_fr` only: the synonym `clé anglaise` =
    `clé à molette` and the expansion `printemps` to `tondeuse`, `taille-haie`, `arrosage`,
    `sécateur`, `terreau`. Their names start with "Demo tbx 2.1 fr" and "Demo tbx 2.2 fr".
  - shipped off for the English demo, steps 2.1 and 2.2, `toolbox_en` only: "Demo tbx 2.1 en:
    faucet = tap" and "Demo tbx 2.2 en: lawn care + lawnmower, hedge trimmer, ...", which expands
    `lawn care` to `lawnmower`, `hedge trimmer`, `sprinkler`, `secateurs`, `compost`.
- **Rule-built (virtual) category** - "Rénover sa salle de bain" `cat_tbx_85`, 38 products. Rule:
  Projet contains Salle de bain. It gathers taps, sealants, wet-room paint, tile drill bits, sealed
  lights, fixings and gloves from 7 universes the category tree keeps apart.
  - Projet (`tbx_project`) is a multi-select filter set on 268 products: Salle de bain, Repeindre
    une pièce, Jardin & terrasse, Électricité, Premier logement, Atelier bois. A product can serve
    several projects.
- **Recommenders** - 66 rules on categories and price, for the three shopfronts. The storefront
  shows all three kinds.
  - related: 20 family rules, priority 10, then 11 universe rules, priority 100
  - cross-sell: 13 pairings between families
  - upsell: 22 rules, two price tiers per universe
  - two more rules shipped off for the demo, all three shopfronts, priority 0: "Demo tbx 2.11" (related,
    Mesure & Traçage to Mesure & Traçage) and "Demo tbx 2.12" (cross-sell, Tournevis to Embouts de
    vissage). The 66 above are the active ones.
- **Autocomplete attributes** - `tbx_brand` only, so the section added in step 2.9 (Voltage)
  stands out. The other attributes stay facets.
- **Vector search** - the vector search page offers suggested queries measured on this shop: the
  first ones return 0 from the search box, the last one is a control that keyword search handles.

## Known gaps

- "Rénover sa salle de bain" is not listed in the category filter of the top category, "Bricolage".
- No product has variants, so there is no size or colour picker.
- Power tools carry no power value; sorting them by power does nothing.
- The vector model is English-first. In French, short phrases work: `outillage jardin` brings garden
  tools first, `anti-bruit` the ear defenders (measured 2026-12-11). Long sentences in French or German
  were not measured, so keep to short phrases there.
- Some SKUs carry a different product name per language, with the same price, stock and category:
  `TBX-ELP-SE-008` is "Scie à onglet 216 mm 1500W" in French and "Cordless reciprocating saw 18V
  body only ForceMax" in English; `TBX-OAM-TV-005` is a set of 7 insulated screwdrivers in French
  and a single stubby screwdriver in English.
- Recommendations are rules on categories and price, not learned from tracking data. They come
  in a fixed order: a measuring tool shows six screwdrivers, and the drill's cart shows
  only batteries. A rule cannot say "the same brand" or "more expensive than this product".

## Sources and reproducing

Figures carried over from the earlier demo script (measurement date not recorded). Category
counts, boosts and thesaurus recounted from the fixtures (`src/DataFixtures/00_toolbox/`) on
2026-11-02; recommender counts and coverage on 2026-12-09.

**Measured live on 2026-11-27**, on a fresh load of this branch:

- synonyms: `disqueuse` and `meuleuse` 12 each in `toolbox_fr`, `spanner` and `wrench` 10 in
  `toolbox_en`, `flex` and `winkelschleifer` 17 in `toolbox_de`
- vector search in `toolbox_fr`: `outillage jardin`, `matériel électricien`, `anti-bruit` return 0,
  then garden tools, electrical gear or ear defenders first once "Use on no result" is on (demo
  step 2.3)

**Reproducing**

- Load it with `make fixtures_load catalogs=00_toolbox`. It erases the database and asks for
  confirmation. Do not pipe `y` into it without `catalogs=`: the load is skipped with no message.
  Boosts, thesauri, recommenders and vector search need the premium bundles.
- A figure is **expected** (read from the fixtures in `src/DataFixtures/00_toolbox/`) unless this
  section says it was **measured** live, with its date.
- Measure on a fresh load, or after the demo guide's Reset section. What the demo changes live
  (the "Demo" items it enables and the settings named in its steps) is not in the committed state, and it changes
  search results.
