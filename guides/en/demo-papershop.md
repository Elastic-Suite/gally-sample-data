[Français](../fr/demo-papershop.md)

# Gally demo guide - back office and storefront

> Demo script. For this shop's facts and numbers, see [`catalog-papershop.md`](catalog-papershop.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Le livre & le lièvre (`papershop_fr`): stationery, books and furniture, in French.
  Its facts and references are in [`catalog-papershop.md`](catalog-papershop.md).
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

1. Open the shop: `https://demo.gally.dev/example/papershop_fr`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `polar` - **0 results**
   - [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv%202.1): "Demo llv 2.1 (fr) - polar = policier" is **disabled**
   - search `rentrée` - **0 results**
   - search `aménager mon bureau` - **0 results**
   - the homepage row "Notre sélection" starts with Crayon graphite Tourbière
   - the prepared "Demo" rules of steps 2.2, 2.5, 2.11 and 2.12 are **disabled**: [Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv), [Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv), [Recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv)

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
| [2.1](#21-turn-on-a-synonym) | back office | turn on the synonym for the top zero-result search | 0 results become 5 |
| [2.2](#22-enable-a-prepared-expansion) | back office | enable a prepared expansion | 0 results become 46 |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | a phrase finds desks |
| [2.4](#24-enable-a-prepared-boost) | back office | enable a prepared boost | the exclusives take the top |
| [2.5](#25-enable-a-prepared-promotions-boost) | back office | enable a prepared promotions boost | books on promotion take the top |
| [2.6](#26-pin-a-product-on-the-homepage) | back office | pin a product | the homepage changes |
| [2.7](#27-change-a-categorys-default-sort) | back office | change a category's default sort | the category opens by price |
| [2.8](#28-force-a-facet-and-move-it-first) | back office | force a facet and move it | a hidden filter appears first |
| [2.9](#29-add-an-attribute-to-the-search-box) | back office | add an attribute to autocomplete | a new section in the search box |
| [2.10](#210-make-a-category-virtual) | back office | make a category virtual | an empty category gets 92 products |
| [2.11](#211-enable-prepared-related-products-for-a-whole-category) | back office | enable prepared related products for a category | every classic shows other classics |
| [2.12](#212-enable-a-prepared-cross-sell-for-the-cart) | back office | enable a prepared cross-sell between categories | any fountain pen suggests inks |
| [3.1](#31-filters-that-follow-the-category) | shop | open four categories | different filters in each, with no setting |
| [3.2](#32-counts-that-stay-complete) | shop | tick a brand | counts that stay complete |
| [3.3](#33-typos-and-sound-alikes) | shop | search with typos | the right products anyway |
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `voyage` | titles ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `rom` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `papier` | products and articles from one search box |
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
Configurations, and **Localized catalog** on Results. Here, always pick Le livre & le lièvre, in
French.

**Point out:** everything in this demo is done here, by the merchant, and shows in the shop on the
next reload. No developer and no reindex.

---

## Part 2 - Action and reaction

Every step follows the same pattern:

1. **Before** - show the shop.
2. **Back office** - make one change.
3. **After** - reload the shop and show what appeared.

Do not undo the change: the next step builds on it.

### 2.1 Turn on a synonym

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers use one word, the catalog another. The search finds nothing and the sale is lost.
> - **What it does:** Tells Gally that two words mean the same, in both directions. Live, no reindex.
> - **Impact:** Fewer searches with no result, without touching the product data.
> - **Say it:** "Shoppers don't speak your catalog's language. One synonym, and the dead end becomes a sale."

1. **Before:** search `polar` - **0 results**. Shoppers say polar, the catalogue says roman
   policier. Both words name the same kind of book.
2. **Back office:** open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), choose Le livre & le lièvre France. In
   **0 result search terms**, `polar` is first: 7 sessions. Say: "This is the shop's most frequent
   lost sale."
3. Click **Create thesaurus** under the table. The thesaurus list opens. The synonym
   **Demo llv 2.1 (fr) - polar = policier** is already there, but disabled.
4. Open it, set **Enable** to on, save.
5. **After:** search `polar` - **5 results**, the five crime novels. Search `policier` - the same
   5, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- A broad word that should bring narrower ones (`siège` for chairs and armchairs) is not a
  synonym. As a synonym, `chaise` would also bring armchairs. That is an expansion - next step.
- Do not use a thesaurus to translate (`pen` = `stylo`). Each language has its own catalog and
  its own thesaurus.
- The thesaurus matches the exact word: `polars`, in the plural, still finds nothing. Search one
  word: `un polar` finds nothing either, because every word of the search has to match.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `rentrée` - **0 results**.
2. **Back office:** [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv%202.2). Open **"Demo llv 2.2 (fr) - rentrée also finds cahier, crayon, stylo, agenda"**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Le livre & le lièvre France
   - Thesaurus type: **Expansion**
   - Reference term: `rentrée`
   - Expansion terms: `cahier`, `crayon`, `stylo`, `agenda`
3. Turn on **Enable**. Save.
4. **After:** search `rentrée` - **46 results**, all stationery: pencils first, then diaries,
   notebooks, sketchbooks, inks, pens. `rentree` without the accent works too.

**Point out:** an expansion goes one way. `rentrée` brings notebooks; `cahier` does not bring
anything else. This is how a merchant prepares a season, or makes a broad word bring the
narrower ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in product search**. Today
> `policier` finds nothing, although the category exists. With this setting and a reindex, the
> category name would become a search word and the crime novels would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `aménager mon bureau` - **0 results**. Same for `organiser son planning`
   and `histoire de détective`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Le livre & le lièvre France.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `aménager mon bureau` - desks first, then a desk lamp and an office chair
   - `organiser son planning` - diaries first
   - `histoire de détective` - Histoires extraordinaires, Nouvelles histoires extraordinaires, then
     a Sherlock Holmes

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use only these three phrases. Some others give odd first results.
- The count shows exactly 100 products, ranked by closeness: it is the **K value** of the same form, not a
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
> - **Problem:** The merchant wants their exclusive products seen first, from a given day.
> - **What it does:** A boost rule prepared in advance, switched on with one toggle.
> - **Impact:** Campaigns start and stop on time, with no rework.
> - **Say it:** "Prepare your campaign ahead, switch it on the day, switch it off after."

1. **Before:** search `carnet`. Two sketchbooks carry the black **Exclusivité** badge: Carnet de
   croquis Pigeonnier is 4th, Carnet de croquis Vasque 8th.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv%202.4). Open **"Demo llv 2.4 - exclusives first, on every search"**. It is shipped
   disabled. Its rule reads the **Exclusivité** attribute.
3. Turn on **Enable**. Save.
4. **After:** search `carnet` - the two exclusive sketchbooks are 1st and 2nd.
5. Search `stylo` - Stylo plume Marelle, an exclusive, goes from 5th to 1st.

**Point out:**

- A rule can wait, disabled or with dates, and go live at the right time.
- The shop's badge and the boost rule read the same attribute. The merchant marks a product as
  exclusive, and both follow.

**Careful:** this boost applies to every search. On `krayon` (step 3.3), the two exclusive
sketchbooks also come before the pencils.

### 2.5 Enable a prepared promotions boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `édition` - 69 books. Only one of the first eight has the promotion badge:
   Les Confessions, 6th.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv%202.5). Open **"Demo llv 2.5 - promotions first, on every search"**. It is
   shipped disabled. It is set to:
   - Localized catalog(s): Le livre & le lièvre France, Le livre & le lièvre English, Le livre & le lièvre Deutschland
   - Request type: **Search result**, All search terms
   - Virtual rule: **Attribute condition**, **Promotion** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `édition` - **all eight** first books are on promotion: Les Confessions,
   Les Misérables, Voyage en Italie, Le Voyage du Beagle, and others.
5. Search `bureau` - the desks on promotion come first too.

**Point out:**

- The edit page has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check the rule before turning it on.
- Boosts add up. The exclusives boost of step 2.4 is still on: an exclusive product on promotion
  would get both.
- The search box popup is not affected. It is a separate request type, **Autocomplete**.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Notre sélection" shows Crayon graphite Tourbière, Roller Lucarne,
   Roller Colline.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Le livre & le lièvre and the French locale.
4. Select the **top category** (**Le livre & le lièvre**) of the tree.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Fauteuil de lecture Pigeonnier** (`LLV-MOB-FAU-004`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The armchair opens the "Notre sélection" row.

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

1. **Before:** open [Mobilier > Bureaux & tables > Bureaux](https://demo.gally.dev/example/papershop_fr/category/cat_llv_40). Pigeonnier (829 €) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Le livre & le lièvre > Mobilier > Bureaux & tables > Bureaux**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
4. **After:** reload the shop with **F5**. Bureaux opens cheapest first: Passerelle 189 €, Guéret
   249 €, Colombage 329 €, and Pigeonnier last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an attribute into a sort
> option in the shop, for example the number of pages of a book. The option would appear at once,
> but the sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** the whole catalogue has no "Matières durables" filter. Only 160 of 250 products
   have this attribute. By default, Gally shows a filter only when at least 90 % of the products
   on the page have that attribute, and it recomputes this for every page, search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=llv_is_eco). In the **Categories** panel on the left, under **By
   category**, select the top category, **Le livre & le lièvre**.
3. On the **Matières durables** row:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Matières durables" is the first filter, with a single **Oui** box.

**Point out:** Gally hid it by default. The merchant decided sustainability sells, and put it
first. The setting applies to this category only.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `cahier`. Sections: Marque, Matière, Couleur, Réglure, Reliure.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=llv_origin).
3. On **Pays de fabrication**, tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `cahier` - a new section Pays de fabrication: France 4, Allemagne 1,
   Espagne 1.
5. Type `bureau` - the same section, with Pologne first. The values follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `bureau` shows no Réglure or Reliure section, `cahier` does.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - the words of this attribute are searched. If **Pays de fabrication** were
>   searchable, `pologne` would find the Polish desks.
> - **Search weight** - how much a match in this attribute counts. Example: `chêne` finds oak
>   furniture and the brand Chêne & Fer. Give **Marque** more weight, and the brand comes first.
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

1. **Before:** open [Fabriqué en France](https://demo.gally.dev/example/papershop_fr/category/cat_llv_55), the last item of the top menu. The page is
   empty: "0 produit dans cette catégorie", then "Aucun produit trouvé". Say: "The merchant
   created the shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Le livre & le lièvre > Fabriqué en France**.
3. Turn on **Virtual category**. The rule appears, already filled in: **Pays de fabrication** is
   equal **France**. Say: "The merchandiser prepared the rule. Switching it on is all it takes."
4. Save. If the first save returns an error, save again.
5. **After:** reload. **92 products** from the whole shop, all made in France: Roller Fontenay,
   Roller Guéret, Stylo plume Pigeonnier first. 30 stationery items, 46 books, 16 pieces of
   furniture.

**Point out:**

- The shop already has one such category: "Sélection éco-responsable".
- The rule keeps the category up to date: a product made in France joins it on its own.

### 2.11 Enable prepared related products for a whole category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Setting related products by hand, one product at a time, does not scale.
> - **What it does:** One rule gives related products to every product of a category.
> - **Impact:** Every product page suggests something, for the work of one rule: more pages viewed, bigger baskets.
> - **Say it:** "One rule, and every product in the category recommends others."

1. **Before:** open [Orgueil et Préjugés](https://demo.gally.dev/example/papershop_fr/product/LLV-LIV-CLA-001) (`LLV-LIV-CLA-001`). The "Sur la même étagère" strip
   shows six new arrivals: the generic fallback every product gets, since classics have no
   related-product rule of their own. Below it, "Nos plus belles pièces" shows pricier classics: Les
   Misérables, De grandes espérances, Moby Dick.
2. **Back office:** [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv%202.11). Open
   **"Demo llv 2.11 - related, Littérature classique to Littérature classique"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Le livre & le lièvre France, Le livre & le lièvre English, Le livre & le lièvre Deutschland
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Catégorie** is equal
     **Le livre & le lièvre > Livres > Romans & littérature > Littérature classique**
   - Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the book. The strip shows six other classics: Les Misérables, Madame Bovary,
   Les Hauts de Hurlevent, De grandes espérances, Moby Dick, La Métamorphose.
5. Open **Moby Dick** - it gets six classics too, without Moby Dick itself.
6. Open **Le Chien des Baskerville**, a crime novel - nothing changed.

**Point out:**

- One rule, no product list: it covers all 12 classics, and a classic added tomorrow joins it on
  its own.
- Rules run by priority. This one has priority 0, the default for a new rule, so it runs before
  the other shipped ones; the generic fallback only fills the places left.
- These are rules, not learned from shoppers. The list comes in a fixed order, minus the
  product being viewed - "the same shelf", not a personal recommendation.

### 2.12 Enable a prepared cross-sell for the cart

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** The cart is the last chance to add an item, and it often shows nothing.
> - **What it does:** A rule suggests products that go with what is in the cart.
> - **Impact:** A higher average basket, at the moment the shopper is buying.
> - **Say it:** "What goes with the cart, suggested at the moment they buy."

1. **Before:** add [Stylo plume Encrier](https://demo.gally.dev/example/papershop_fr/product/LLV-PAP-PLU-001) (`LLV-PAP-PLU-001`) to the cart and open the cart. The
   "À glisser dans votre sac" strip shows eight eco-friendly notebooks: fountain pens have no
   cross-sell rule, so the cart fallback fills it. Say: "By default, our shop pushes responsible
   products."
2. **Back office:** [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv%202.12). Open
   **"Demo llv 2.12 - cross-sell, Stylos plume to Encres & recharges"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Le livre & le lièvre France, Le livre & le lièvre English, Le livre & le lièvre Deutschland
   - Applied to: **Cross-sell**
   - Source rule engine: **Catégorie** is equal **Le livre & le lièvre > Papeterie > Écriture > Stylos plume**
   - Target rule engine: **Catégorie** is equal **Le livre & le lièvre > Papeterie > Écriture > Encres & recharges**
3. Turn on **Enable**. Save.
4. **After:** reload the cart. A "À glisser dans votre sac" strip shows the seven inks: Bleu
   Frimaire, Noir Ardoise, Sauge Clairière, and the others. The eighth place keeps an eco-friendly
   notebook from the fallback.
5. Replace the pen with **Stylo plume Sillage** - the same seven inks. Any fountain pen gets them.

**Point out:** with two products in the cart, the strip fills from the first product, in SKU order.
The second one's suggestions show only if places are left.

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

1. Open the top category, [Le livre & le lièvre](https://demo.gally.dev/example/papershop_fr/category/cat_llv_1). First comes Matières durables, the filter forced
   in step 2.8. The others are Gally's choice: Catégorie, Prix, Disponibilité, Nouveauté, En
   promotion, Marque, Pays de fabrication.
2. Open [Papeterie](https://demo.gally.dev/example/papershop_fr/category/cat_llv_2). Two filters are added: Matière and Couleur.
   Matières durables is still there, but after Couleur: the setting of step 2.8 applies to the top
   category only, and here the 90 % rule shows it.
3. Open [Livres](https://demo.gally.dev/example/papershop_fr/category/cat_llv_20). The stationery filters are gone. Five book filters are added: Format, Reliure,
   Auteur, Nombre de pages, Année de parution.
4. Open [Papeterie > Cahiers & carnets > Cahiers scolaires](https://demo.gally.dev/example/papershop_fr/category/cat_llv_4) (8 products). Grammage (g/m²) and Réglure appear.

**Point out:** the 90 % rule of step 2.8 at work. Nobody configured these filters: Gally picks
them for every page, search and filter.

### 3.2 Counts that stay complete

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** If ticking a filter hides the other choices, the shopper has to go back to compare.
> - **What it does:** The ticked filter keeps every value with its full count. The other filters count only the selection.
> - **Impact:** Shoppers combine choices freely and always see where the products are.
> - **Say it:** "Tick a brand, and the other brands are still there with their counts."

1. Open [Papeterie](https://demo.gally.dev/example/papershop_fr/category/cat_llv_2) (90 products).
2. In **Marque**, tick **Papeloup** - 17 products.

**You should see:**

- Only the 17 Papeloup products.
- The Marque filter still lists every brand with its full count: Verso 24, Papeloup 17, Lumen
  Atelier 12, Feuillet 10, and so on. The shopper can add a second brand.
- Couleur and the other filters now count only Papeloup products: Terracotta 6, Vert sauge 6,
  Bleu nuit 3, and so on. Couleur shows colour dots: hover a dot to see its count.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `cahir` - the notebooks come back.
2. Search `stilo` - the same 15 results as `stylo`.
3. Search `krayon` - 15 results, among them the 7 graphite pencils. The 2nd and 3rd are the two
   exclusive sketchbooks, lifted by the boost of step 2.4.
4. Search `chèze` - 28 results. The first three are on promotion, lifted by the boost of step
   2.5: Bureau assis-debout Tramontane, Étagère murale Écluse, Bureau Bastide. Then come the
   office chairs, starting with Chaise de bureau Grisaille.

**Point out:**

- Steps 1-2 are typo tolerance.
- Steps 3-4 change the first letter, which typo tolerance never does. They work because the words
  sound alike (phonetic matching).
- In step 4, phonetic matching found the chairs, and the merchant's promotion boost still
  applies on top of it.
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

1. Search `voyage` - 8 books.

The promotion boost of step 2.5 applies to every search, but it does not change the order here:
the five books with "Voyage" in their title are all on promotion.

**You should see:**

- First, the four titles containing "Voyage": Voyage en Italie, Le Voyage du Beagle, Voyage au
  centre de la Terre, Voyage avec un âne.
- Then Les Gravures des Voyages extraordinaires, whose title has "Voyages".
- Last, the three books that mention travel only in their description.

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

1. Type `rom` and wait - do not press Enter. Section **Recherches populaires** (popular searches): "roman policier", "romans ados".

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

1. Type `papier` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 49 products.
3. Switch from **Products** to **Articles**. 5 articles, led by "Le papier recyclé passe-t-il vraiment en imprimante" and "Le grammage, et pourquoi 80 g ne suffit pas toujours".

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
   product's details. Try `édition`, with the boost of step 2.5 on.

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
- **The cart strip does not appear** - check that the pen, not another product, is in the cart.

## What cannot be shown live

Some settings apply only after the catalog is reindexed. On the demo stack a reindex means
reloading all sample data, which also erases every change of this demo. Each one is explained,
without clicking, in the step on the same subject:

- vectorised attributes and their prompts - step [2.3](#23-answer-searches-nobody-planned-for)
- "Use category name in product search" - step [2.2](#22-enable-a-prepared-expansion)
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

The results below are those of the starting state. After step 2.3, a search that found nothing
returns the vector search list instead.

- **Searching a category name** - `policier` and `classique` return nothing, although these
  categories exist.
- **Dragging the price filter** - its range is wrong. Use the price sort instead.

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv) - disable ["Demo llv 2.1 (fr) - polar = policier"](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv%202.1) and
   ["Demo llv 2.2 (fr) - rentrée also finds cahier, crayon, stylo, agenda"](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20llv%202.2).
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Le livre & le lièvre France - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv) - ["Demo llv 2.5 - promotions first, on every search"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv%202.5) and ["Demo llv 2.4 - exclusives first, on every search"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20llv%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Le livre & le lièvre**) - Fauteuil de lecture Pigeonnier **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Le livre & le lièvre > Mobilier > Bureaux & tables > Bureaux** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Le livre & le lièvre > Fabriqué en France** - Virtual category **off**. Keep the rule: it is part of the starting state.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=llv_is_eco), Categories panel, top category (**Le livre & le lièvre**), Matières durables - Display **Auto**, no
   position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=llv_origin) - Pays de fabrication, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv) - ["Demo llv 2.11 - related, Littérature classique to Littérature classique"](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv%202.11) and ["Demo llv 2.12 - cross-sell, Stylos plume to Encres & recharges"](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20llv%202.12) **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was checked on a live instance on 2026-11-02, through the back
office API: the steps in this order, each change kept, then the reset. On 2026-11-09, a Playwright
script went through the whole guide on the back office and shop screens, and the labels were
corrected from that run. The French screens were checked; the English labels are translations.
It was re-checked on 2026-12-03 on a local stack: back-office screens read-only, and part 2
applied with part 3 measured, then reset. The other sample shops are described in their data sheets - see [`README.md`](README.md).
