[Français](../fr/demo-toolbox.md)

# Gally demo guide - Toolbox Bricolage

> Demo script. For this shop's facts and numbers, see [`catalog-toolbox.md`](catalog-toolbox.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Toolbox Bricolage (`toolbox_fr`): power tools, hand tools, paint, garden and
  safety gear, in French. Its facts and references are in [`catalog-toolbox.md`](catalog-toolbox.md).
- **Length:** about 30 minutes, or 20 without part 3 **(estimated)**.

The guide has four parts:

1. [**The back office**](#part-1---the-back-office) - a short tour of the menus the demo uses. Nothing is changed yet.
2. [**Action and reaction**](#part-2---action-and-reaction) - 12 back office actions. Each one adds to the previous ones. Nothing
   is undone until the end of the demo.
3. [**What Gally does on its own**](#part-3---what-gally-does-on-its-own) - shop only: what works with no setting, all changes still in
   place.
4. [**The other direction**](#part-4---the-other-direction) - what the shop sends back to the back office.

---

## Before you start

1. Open the shop: `https://demo.gally.dev/example/toolbox_fr`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `clé anglaise` - **2 results**, the Torx and Allen key sets
   - search `printemps` - **0 results**
   - search `gants jardinage` - **0 results**
   - the homepage row "Notre sélection" starts with Ponceuse à bande 900W 75 x 533 mm

   The synonym, the expansion, the promotion boost and the two recommender rules of steps 2.1,
   2.2, 2.5, 2.11 and 2.12 ship disabled, with names starting with "Demo". Each step turns one on.

   If any of these differ, a previous demo was not undone. Go to [Reset](#reset) first.

Good to know:

- **A change shows when you reload the shop page.** Nothing is cached between the shop and Gally.
- **Three things need a full reload (F5):** the sort options, the category menu and the list of
  shops. The shop reads them once per browser tab.
- **Back office labels are in English** in this guide, as the back office shows them.
- **Do the steps in order, and keep every change.** Each step was checked with all the previous
  ones still in place. The order matters: for example, step 2.3 gives results to every search that
  had none, so the "0 results" steps come before it. Undo everything at the end, with [Reset](#reset).

## Two ways to search

This guide uses two different words for two different screens. Do not mix them up.

| The guide says | What you do | What you look at |
|---|---|---|
| **Type** `word` | Type the word in the search box, then stop. **Do not press Enter.** | The small window that opens under the search box (the popup): suggested searches, filters, a few products. |
| **Search** `word` | Type the word, then **press Enter**. | The results page: every matching product, with the filters on the side. |

The two screens do not always show the same products in the same order. A back office setting
can change one and not the other.

## Overview

| Step | Where | Action | What the audience sees |
|---|---|---|---|
| [1](#part-1---the-back-office) | back office | tour the menus | where each setting lives |
| [2.1](#21-enable-a-prepared-synonym) | back office | enable a prepared synonym | 2 wrong results become 3 wrenches |
| [2.2](#22-enable-a-prepared-expansion) | back office | enable a prepared expansion | 0 results become 15 garden products |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | short phrases find gloves and glasses |
| [2.4](#24-enable-a-prepared-boost) | back office | enable a prepared boost | brushless tools take the top |
| [2.5](#25-enable-the-prepared-promotion-boost) | back office | enable a prepared boost | products on promotion take the top |
| [2.6](#26-pin-a-product-on-the-homepage) | back office | pin a product | the homepage changes |
| [2.7](#27-change-a-categorys-default-sort) | back office | change a category's default sort | the category opens by price |
| [2.8](#28-force-a-facet-and-move-it-first) | back office | force a facet and move it | a hidden filter appears first |
| [2.9](#29-add-an-attribute-to-the-search-box) | back office | add an attribute to autocomplete | a new section in the search box |
| [2.10](#210-make-a-category-virtual) | back office | make a category virtual | an empty category gets 32 products |
| [2.11](#211-enable-prepared-related-products-for-a-whole-category) | back office | enable a prepared related-products rule for a category | every measuring tool shows others |
| [2.12](#212-enable-a-prepared-cross-sell-for-the-cart) | back office | enable a prepared cross-sell between categories | any screwdriver suggests bits |
| [3.1](#31-filters-that-follow-the-category) | shop | open four categories | different filters in each, with no setting |
| [3.2](#32-counts-that-stay-complete) | shop | tick a brand | counts that stay complete |
| [3.3](#33-typos-and-sound-alikes) | shop | search with typos | the right products anyway |
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `carrelage` | names ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `sci` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `peinture` | products and articles from one search box |
| [4](#part-4---the-other-direction) | both | open Analyze | the shop's activity in the back office |

---

## Part 1 - The back office

About 3 minutes, back office only. Change nothing yet: name each area, and say which step of
part 2 will use it.

1. **Analyze** - what shoppers do in the shop: [**Results**](https://demo.gally.dev/admin/analyze/results) and [**Search usage**](https://demo.gally.dev/admin/analyze/search_usage). It comes back in
   part 4.
2. **Merchandize** - what the shopper sees, and in which order:
   - [**Categories**](https://demo.gally.dev/admin/merchandize/categories): the category tree, the product order, the default sort, and categories built
     from a rule (steps 2.6, 2.7, 2.10).
   - [**Recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid): related products and cart suggestions (steps 2.11, 2.12).
   - [**Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid): rules that lift some products in search results (steps 2.4, 2.5).
3. **Search** - how a search is understood and filtered:
   - [**Configuration > Attributes**](https://demo.gally.dev/admin/search/configuration/attributes): how much each attribute counts in a search, and how its text
     is read (box of step 2.9).
   - [**Facets**](https://demo.gally.dev/admin/search/facets): which filters show, in which category, in which order (step 2.8).
   - [**Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid): synonyms and expansions (steps 2.1, 2.2).
   - [**Vector search**](https://demo.gally.dev/admin/search/vector): which attributes feed vector search (box of step 2.3).
4. **Settings** - shop-wide behaviour:
   - [**Attributes**](https://demo.gally.dev/admin/settings/attributes): which attributes are searchable, sortable, or shown in the autocomplete
     (step 2.9, box of step 2.7).
   - [**Configurations**](https://demo.gally.dev/admin/settings/configurations): vector search on no result (step 2.3), and the relevance defaults of
     step 3.3.

There is no catalog selector for the whole back office: each screen has its own. It is called
**Choose a catalog** on Categories and Search usage, **Configuration applies to:** on
Configurations, and **Localized catalog** on Results. Here, always pick Toolbox Bricolage, in
French.

---

## Part 2 - Action and reaction

Every step follows the same pattern:

1. **Before** - show the shop.
2. **Back office** - make one change.
3. **After** - reload the shop and show what appeared.

Do not undo the change: the next step builds on it.

### 2.1 Enable a prepared synonym

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers use one word, the catalog another. The search finds nothing and the sale is lost.
> - **What it does:** Tells Gally that two words mean the same, in both directions. Live, no reindex.
> - **Impact:** Fewer searches with no result, without touching the product data.
> - **Say it:** "Shoppers don't speak your catalog's language. One synonym, and the dead end becomes a sale."

1. **Before:** search `clé anglaise` - **2 results**, and both are wrong: Jeu de 9 clés Torx and
   Jeu de 9 clés Allen. Shoppers say clé anglaise, the catalogue says clé à molette. Both words
   name the same tool.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.1). Open **"Demo tbx 2.1 (fr) - clé anglaise = clé à molette"**.
   It is shipped disabled. It is set to:
   - Context type: **Localized catalog**, then Localized catalog(s): Toolbox Français
   - Thesaurus type: **Synonym**
   - Synonyms: `clé anglaise`, `clé à molette`
3. Turn on **Enable**. Save.
4. **After:** search `clé anglaise` - **3 results**, the three adjustable wrenches: Clé à molette
   300 mm ouverture 36 mm, Clé à molette 250 mm chromée FluxPro, Clé à molette 250 mm ouverture
   30 mm. Search `clé à molette` - the same three wrenches, in a different order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- A broad word that should bring narrower ones (`luminaire` for bulbs and spots) is not a
  synonym. As a synonym, `ampoule` would also bring spots and floodlights. That is an expansion -
  next step.
- Do not use a thesaurus to translate (`drill` = `perceuse`). Each language has its own catalog
  and its own thesaurus.
- The thesaurus matches the exact words: search `clé` alone still gives the same 18 results.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `printemps` - **0 results**.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.2). Open
   **"Demo tbx 2.2 (fr) - printemps also finds tondeuse, taille-haie, arrosage, sécateur, terreau"**. It is shipped disabled. It is set to:
   - Context type: **Localized catalog**, then Localized catalog(s): Toolbox Français
   - Thesaurus type: **Expansion**
   - Reference term: `printemps`
   - Expansion terms: `tondeuse`, `taille-haie`, `arrosage`, `sécateur`, `terreau`
3. Turn on **Enable**. Save.
4. **After:** search `printemps` - **15 results**, 12 of them from the garden range: potting soil,
   secateurs, a watering lance, a watering timer, mowers.

**Point out:** an expansion goes one way. `printemps` brings the mowers; `tondeuse` still returns
its own 5. This is how a merchant prepares a season, or makes a broad word bring the narrower
ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in
> product search**. Today `robinetterie` finds nothing, although the category
> Robinetterie exists, with 6 products: mixer taps, a stop valve, a shower hose. With this
> setting and a reindex, the category name would become a search word and its products would
> come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `gants jardinage` - **0 results**. Same for `lunettes bricolage` and
   `lunettes soudure`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Toolbox Français.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `gants jardinage` - three pairs of gloves first
   - `lunettes bricolage` - three pairs of safety glasses first
   - `lunettes soudure` - safety glasses first

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use only short noun phrases like these. Full sentences ("réparer une fuite", "peindre une
  chambre") give unrelated first rows here.
- The count shows exactly 100 products, whatever the phrase: it is the **K value** of the same form, not a
  number of relevant products. Talk about the first row, not the number.
- From now on, no search shows "0 results". Every step that starts from 0 comes before this one.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Search > Vector search**](https://demo.gally.dev/admin/search/vector), the columns **Vectorisable** and
> **Prompt** choose which attributes feed vector search, and the text Gally builds from them. Do not
> tick anything there: a box is saved at once.

### 2.4 Enable a prepared boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A campaign or a partner deal needs some products seen first, on a given day.
> - **What it does:** A boost rule prepared in advance, switched on with one toggle.
> - **Impact:** Campaigns start and stop on time, with no rework.
> - **Say it:** "Prepare your campaign ahead, switch it on the day, switch it off after."

1. **Before:** search `sans fil` - 44 products, no brushless tool in the first eight.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4). Open **"Demo tbx 2.4 - brushless first, on every search"**. It is shipped
   disabled.
3. Turn on **Enable**. Save.
4. **After:** search `sans fil` - the first six are all the brushless tools.
5. Search `meuleuse` - Meuleuse Brushless goes from 8th to 1st.

**Point out:** a rule can wait, disabled or with dates, and go live at the right time.

**Careful:** use `sans fil` or `meuleuse`. On `scie` or `ponceuse` nothing changes - no brushless
model there.

### 2.5 Enable the prepared promotion boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `coffret`. The first two products on promotion are 5th and 19th. Search `scie`:
   no promotion in the first eight.
2. **Back office:** open [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.5). Open **"Demo tbx 2.5 - promotions first, on every search"**.
   It is shipped disabled. It is set to:
   - Localized catalog(s): Toolbox Français, Toolbox English, Toolbox Deutsch
   - Request type: **Search result**, All search terms
   - Virtual rule: **Attribute condition**, **Promotion** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `coffret` - Coffret 25 forets HSS and Coffret 9 scies cloches, both with the
   "En promo" badge, are 1st and 2nd.
5. Search `scie` - Scie à onglet radiale 1800W and Scie circulaire sur table 1500W, both on
   promotion, are 1st and 2nd.

**Point out:**

- The edit page has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check the rule before saving.
- The boost multiplies the score, it does not override it: products that barely match the search
  stay low even on promotion.
- Boosts add up. The "Demo tbx 2.4 - brushless first, on every search" boost of step 2.4 is still on: a brushless tool on
  promotion gets both. On `sans fil`, two drill kits on promotion now come 5th and 6th, among the
  brushless tools.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Notre sélection" shows Ponceuse à bande 900W, Ponceuse vibrante
   1/3 de feuille 220W, Ponceuse excentrique filaire 400W.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Toolbox Bricolage and the French locale.
4. Select the **top category** (**Toolbox Bricolage**) of the tree.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Perceuse-visseuse Brushless Kit 2x5Ah** (`TBX-ELP-PV-004`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The drill opens the "Notre sélection" row, with its promotion
   badge.

**Point out:** the homepage row is the whole catalogue in its merchandised order. The merchant
decides what greets the shopper.

### 2.7 Change a category's default sort

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** One sort order does not suit every category: new books, cheap supplies, best sellers.
> - **What it does:** Sets, per category, the order a page opens with.
> - **Impact:** Each category opens on what sells it best.
> - **Say it:** "Each category opens sorted the way its shoppers buy."

1. **Before:** open [Outillage électroportatif > Scies électriques](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_15). Scie circulaire TurboTec (139.90 €) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Toolbox Bricolage > Outillage électroportatif > Scies électriques**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
4. **After:** reload the shop with **F5**. Scies électriques opens cheapest first: Scie sauteuse
   filaire at 69.90 €, and Scie à onglet radiale at 269.90 € last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an
> attribute into a sort option in the shop, for example the maximum torque of a drill, **Couple
> max (Nm)**. The option would appear at once, but the sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** the whole catalogue has no "Marque" filter. Only 388 of 525 products have a brand
   (74 %): hand tools and accessories have none. By default, Gally shows a filter only when at
   least 90 % of the products on the page have that attribute, and it recomputes this for every
   page, search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand). In the **Categories** panel on the left, under **By
   category**, select the top category, **Toolbox Bricolage**.
3. On the **Marque** row:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Marque" is the first filter: ForceMax 71, VoltSafe 55, AtelierPro 50,
   FixMaster 48, and the others.

**Point out:** Gally hid it by default. The merchant decided brands sell, and put them first. The
setting applies to this category only.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `visseuse`. No voltage section.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage).
3. On **Tension**, tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `visseuse` - a new section Tension: 18V 10, 12V 2, 230V 2.
5. Type `meuleuse` - the same section with 18V 4, 230V 3. The values follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `peinture` shows a Couleur section, `clé` shows Matériau instead. Both
also show Tension, with the values of their own products: 230V 1 for `peinture`, 18V 3 and 230V 2
for `clé`.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - this box is ticked for **Couleur**. That is why `brun` finds 2 wood
>   products, Lasure bois extérieur chêne clair and Huile pour teck: the word is in no product
>   name or description, only in that attribute. Try it live: it is a search in the shop,
>   nothing to click here.
> - **Search weight** - how much a match in this attribute counts. Raise **Marque**, and
>   `forcemax` would put the ForceMax tools above the accessories that only list ForceMax as a
>   compatible brand.
> - **Used in spellcheck** - the attribute's words feed the typo correction.
> - **Use for span queries** - words found close together in this attribute rank higher.
> - **Analyzer** - a visible column, with a dropdown on each row: how the text is cut into
>   words. A developer setting; name it only.

### 2.10 Make a category virtual

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A category filled by hand goes stale as soon as the catalog changes.
> - **What it does:** Fills a category with a rule on an attribute: a country of manufacture, new items, cordless tools. It updates itself when products change.
> - **Impact:** Theme, new-arrival and collection pages that maintain themselves.
> - **Say it:** "Write the rule once. The category keeps itself up to date."

1. **Before:** open [Outils sans fil](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_86), the last item of the top menu. The page is
   empty: "0 produit dans cette catégorie", then "Aucun produit trouvé". Say: "The merchant
   created the shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Toolbox Bricolage > Outils sans fil**.
3. Turn on **Virtual category**.
4. Rule: **Sans fil** is equal **true**. Save. If the first save returns an error, save again.
5. **After:** reload. **32 products**, all cordless power tools from Outillage électroportatif:
   Ponceuse excentrique sans fil ForceMax 18V 125 mm, Scie circulaire sans fil TurboTec 18V 165 mm,
   Scie sabre sans fil ForceMax 18V first, then more saws, grinders and hammer drills.

**Point out:**

- The shop already has one on a richer criterion: [Rénover sa salle de bain](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_85),
  built on the Projet attribute. Its 38 products come from 7 universes - plumbing, paint,
  electrics, hardware - a page the category tree cannot make.
- The rule keeps the category up to date: a new cordless tool joins it on its own.

### 2.11 Enable prepared related products for a whole category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Setting related products by hand, one product at a time, does not scale.
> - **What it does:** One rule gives related products to every product of a category.
> - **Impact:** Every product page suggests something, for the work of one rule: more pages viewed, bigger baskets.
> - **Say it:** "One rule, and every product in the category recommends others."

1. **Before:** open [Mètre ruban 5 m](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`). The "Dans le même rayon" strip shows six
   screwdrivers: measuring tools have no rule of their own, so the shop's general rule for hand
   tools fills the strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.11). Open
   **"Demo tbx 2.11 - related, Mesure & Traçage to Mesure & Traçage"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Toolbox Français, Toolbox English, Toolbox Deutsch
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Catégorie** is equal
     **Toolbox Bricolage > Outillage à main > Mesure & Traçage**.
   - Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the tape measure. The strip now shows six other measuring tools: Mètre ruban 8 m,
   two spirit levels, a laser level, a laser rangefinder, a square.
5. Open **Détecteur de métaux** - it gets six measuring tools too.
6. Open **Scie égoïne**, a hand saw - nothing changed: it shows five other hand saws, from its own
   family rule, then a screwdriver set from the universe fallback.

**Point out:**

- One rule, no product list: it covers the whole category, and a new measuring tool joins it on
  its own.
- These are rules, not learned from shoppers. The list comes in a fixed order, minus the
  product being viewed - "the same shelf", not a personal recommendation.
- The demo rule wins over the general one: it has priority 0, what a rule created in the back
  office gets, and the lowest priority runs first. The shipped general rules have priority 100.

### 2.12 Enable a prepared cross-sell for the cart

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** The cart is the last chance to add an item, and it often shows nothing.
> - **What it does:** A rule suggests products that go with what is in the cart.
> - **Impact:** A higher average basket, at the moment the shopper is buying.
> - **Say it:** "What goes with the cart, suggested at the moment they buy."

1. **Before:** add [a screwdriver](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-001) (`TBX-OAM-TV-001`) to the cart and open the cart. No suggestion
   strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.12). Open
   **"Demo tbx 2.12 - cross-sell, Tournevis to Embouts de vissage"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Toolbox Français, Toolbox English, Toolbox Deutsch
   - Applied to: **Cross-sell**
   - Source rule engine: **Catégorie** is equal **Toolbox Bricolage > Outillage à main > Tournevis**.
   - Target rule engine: **Catégorie** is equal **Toolbox Bricolage > Accessoires & Consommables > Embouts de vissage**.
3. Turn on **Enable**. Save.
4. **After:** reload the cart. A "N'oubliez pas" strip shows eight bit sets and holders: Coffret
   32 embouts, the PH2, PZ2, T20 and T25 sets, a bit holder, and others.
5. Replace the screwdriver with [another one](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-004) (`TBX-OAM-TV-004`) - the same eight. Any screwdriver
   gets them.

**Point out:** drills are not used here on purpose: every drill already has its own cross-sell
rule, so the strip would already be on screen.

---

## Part 3 - What Gally does on its own

The merchant made 12 changes in part 2. Everything else in the shop is Gally's default behaviour,
and this part shows it. Keep every change of part 2 in place: the examples below avoid what it
changed.

### 3.1 Filters that follow the category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** One filter list for the whole shop is useless: a book format filter means nothing on a pencil.
> - **What it does:** Gally picks, for each page, the filters that most of its products have.
> - **Impact:** Relevant filters on every page, with no setup per category.
> - **Say it:** "Nobody configured these filters. Gally picks them for each page."

1. Open the top category, [Toolbox Bricolage](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_1) (525 products). First comes Marque, the filter forced
   in step 2.8. The others are Gally's choice: Catégorie, Prix, Disponibilité, Nouveauté, En
   promotion.
2. Open [Outillage électroportatif](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_10) (61 products). Added: Tension, Type de moteur, Vitesses,
   Sans fil. Marque is still there, but after Sans fil: the setting of step 2.8 applies to the top
   category only, and here the 90 % rule shows it.
3. Open [Peinture & Décoration > Peintures murales](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_32) (10 products). Those are gone. Added: Couleur, Finition, Rendement,
   Séchage rapide. No Marque here: all ten are PeintExpress, so the shop hides it.
4. Open [Sécurité & EPI](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_68) (35 products). Added: Tailles disponibles, Haute visibilité, Niveau de
   confort.

**Point out:** the 90 % rule of step 2.8 at work. Nobody configured these filters: Gally picks
them for every page, search and filter. A shop with power tools and paint gets different filters
for each, for free.

### 3.2 Counts that stay complete

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** If ticking a filter hides the other choices, the shopper has to go back to compare.
> - **What it does:** The ticked filter keeps every value with its full count. The other filters count only the selection.
> - **Impact:** Shoppers combine choices freely and always see where the products are.
> - **Say it:** "Tick a brand, and the other brands are still there with their counts."

1. Open [Outillage électroportatif](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_10) (61 products).
2. In **Marque**, tick **TurboTec**.

**You should see:**

- 9 products.
- The Marque filter still lists every brand with its full count: ForceMax 50, TurboTec 9,
  AtelierPro 1. The shopper can add a second brand.
- Tension now counts only the TurboTec products: 18V 8, 12V 1.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `ponseuse` - the sanders, with the same top three as `ponceuse`: Ponceuse girafe, on
   promotion, then Ponceuse multifonction delta and Ponceuse excentrique filaire.
2. Search `meleuse` - the same 12 results as `meuleuse`.
3. Search `kable` - the same 6 results as `cable`.

**Point out:**

- Steps 1-2 are typo tolerance.
- Step 3 changes the first letter, which typo tolerance never does. It works because the words
  sound alike (phonetic matching).
- There is no "did you mean" message. The shopper just gets results.
- These are shop-wide defaults, in [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/relevance), tab **Relevance**: **Fuzzy
  search**, **Phonetic search**, **Minimum should match**, **Proximity search**. They apply at
  once, but this demo does not change them.

### 3.4 The name counts more than the description

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A word buried in a long description should not beat a product named after it.
> - **What it does:** Each attribute has a weight. The product name weighs more than the description.
> - **Impact:** The most obvious products come first.
> - **Say it:** "A match in the name counts more than one in the description: the obvious product comes first."

1. Search `carrelage` - 10 products.

The promotion boost of step 2.5 applies to every search, but the order below holds. Niveau laser
croix vert, on promotion, mentions tiling only in its description: it comes 5th, first of those
six products.

**You should see:**

- First, four products whose name matches: Disque diamant carrelage, then three tile hole saws
  (Trépan Ø 55, Trépan Ø 35, Coffret 4 trépans).
- Last, six products that mention tiling only in their description, such as Maillet caoutchouc
  and Mastic silicone.

**Point out:** by default the product name weighs ten times more than other fields. The weight of
each attribute is set in [**Search > Configuration > Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**
(step 2.9), and applies after a reindex.

### 3.5 Suggested searches

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers do not always know how to phrase what they want.
> - **What it does:** Suggests searches that real shoppers ran, keeping only those that found something.
> - **Impact:** Shoppers are led to searches that work, and nobody has to maintain the list.
> - **Say it:** "These suggestions come from your own shoppers. No typos, no dead ends."

1. Type `sci` and wait - do not press Enter. Section **Recherches populaires** (popular searches): "scie à onglet", "scie circulaire", "scie sabre" and
   others.

In a narrow window, the suggested searches are under the **Suggestions** tab.

**Point out:** the suggested searches come from what shoppers really searched in this shop. Nobody
wrote them.

### 3.6 One search box, several kinds of content

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Guides and articles live apart from the products, in another search or none.
> - **What it does:** One search covers products, categories and content pages, each ranked its own way.
> - **Impact:** Content that helps the shopper choose is found from the same box, and leads to products.
> - **Say it:** "One search box for products, categories and articles."

1. Type `peinture` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 49 products.
3. Switch from **Products** to **Articles**. 2 articles, led by "Quel rouleau pour quelle peinture" and "Peindre un mur sans laisser de traces".

**Point out:**

- Gally indexes more than products. It also indexes categories and CMS content - in this shop,
  the blog articles, which are CMS pages.
- Each kind of content is its own type in Gally, with its own fields, filters and ranking. CMS
  blocks, store pages or FAQ entries can be indexed the same way, as one more type.
- One search box serves all of them. The shop decides how to show each one.

---

## Part 4 - The other direction

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Without data, the merchant tunes the search blind.
> - **What it does:** The shop sends searches, product views and add-to-carts. Gally shows what is searched, what converts, and why a product ranks where it does.
> - **Impact:** The merchant knows which search to fix next, and can check that a change worked.
> - **Say it:** "Gally shows what your shoppers search and what converts, so you know what to fix next."

Every search, product view and add-to-cart in the shop is sent to Gally.

1. In the shop, click the **Gally Insights** button, bottom left. The panel "Ce que Gally sait"
   lists the events the shop sent.
2. In the back office, open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage): searches, products viewed, add-to-carts,
   sessions, and the popular searches table with its conversion rate column.
   Show the **Conversion rate** chart: sessions with a search convert at least twice as often as
   sessions without one.
3. Open [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results). Choose the catalog, the **Request type** (Search result or Category
   listing), then a search term or a category. It shows the ranking; click a row for that
   product's details. Try `sans fil`, with the boost of step 2.4 on.

**Careful:** events are processed every minute, but the delay before the dashboard shows them was
not measured. Run a few searches before the demo rather than counting on it live.

**Point out:** the suggested searches of step 3.5 come from the same data. Gally filters them: no
typos, no search that found nothing, nothing older than 180 days.

---

## If something looks wrong

- **A search shows results where the guide says 0** - the previous demo was not reset, or step
  2.3 is already done. Check [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid) and [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector
  search.
- **The sort did not change** - reload with F5.
- **The popup shows no articles or no suggested searches** - the shop window is 768 pixels wide
  or less, so the popup uses tabs. Widen the window, or click **Blog** or **Suggestions**.
- **A boost changes nothing** - check the search term. Each boost step names the term to use.
- **The cart strip does not appear** - check that a screwdriver, not another product, is in the
  cart.

## What cannot be shown live

Some settings apply only after the catalog is reindexed. On the demo stack a reindex means
reloading all sample data, which also erases every change of this demo. Each one is explained,
without clicking, in the step on the same subject:

- vectorised attributes and their prompts - step [2.3](#23-answer-searches-nobody-planned-for)
- using the category name in product search - step [2.2](#22-enable-a-prepared-expansion)
- making an attribute sortable - step [2.7](#27-change-a-categorys-default-sort)
- searchable attributes, search weight, spellcheck, span queries, analyzer - step [2.9](#29-add-an-attribute-to-the-search-box)
- relevance settings (they apply at once, but part 3 relies on the defaults) - step [3.3](#33-typos-and-sound-alikes)

## What is the storefront, not Gally

Do not present these as Gally features:

- hiding a filter that has a single value
- the categories in the search box popup (a text match done in the browser)
- colour swatches, "show more" after five options, the popup waiting for two characters
- the availability rule and the disabled "add to cart" button
- the titles of the recommendation strips, chosen by the storefront for each shop

## Things to avoid in this shop

- **Switching the shop to English** - some products have a different name there:
  `TBX-ELP-PO-004` is a belt sander in French and a sheet sander in English.
- **Misspelling `perceuse` while showing "tbx - cordless first, in Power tools and searches with perceuse or drill"** - that shipped boost fires when the
  search contains "perceuse", so `perseuse` finds drills but without the boost.
- **The Tension section on `batterie`** - it shows 18V and 12V only; battery voltage is in a
  separate attribute, so the 36V batteries do not appear there.

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx) - "Demo tbx 2.1 (fr) - clé anglaise = clé à molette" and "Demo tbx 2.2 (fr) - printemps also finds tondeuse, taille-haie, arrosage, sécateur, terreau" **disabled**.
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Toolbox Français - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx) - "Demo tbx 2.5 - promotions first, on every search" **disabled**; ["Demo tbx 2.4 - brushless first, on every search"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Toolbox Bricolage**) - Perceuse-visseuse Brushless Kit 2x5Ah **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Toolbox Bricolage > Outillage électroportatif > Scies électriques** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Toolbox Bricolage > Outils sans fil** - Virtual category **off**, rule cleared.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand), Categories panel, top category (**Toolbox Bricolage**), Marque - Display **Auto**, no position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage) - Tension, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx) - "Demo tbx 2.11 - related, Mesure & Traçage to Mesure & Traçage" and "Demo tbx 2.12 - cross-sell, Tournevis to Embouts de vissage" **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was checked on a live instance on 2026-11-02, through the back
office API: the steps in this order, each change kept, then the reset. Step 2.1 was measured on
its own, from the starting state: the cumulative run used another synonym. It was re-checked on
2026-12-09 on a local stack, with the synonym of this guide: every count and name matched, and
`clé` alone (18 results, the Matériau autocomplete section) did not change, so later steps are
not affected. On 2026-11-09, a Playwright script went through the papershop guide on the back office and
shop screens, and the screen labels in this guide were corrected from that run. The French screens
were checked; the English labels are translations.
It was re-checked on 2026-12-03 on a local stack: back-office screens read-only, and part 2
applied with part 3 measured, then reset. The other sample shops are described in their data sheets - see [`README.md`](README.md).
