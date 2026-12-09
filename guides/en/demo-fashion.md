[Français](../fr/demo-fashion.md)

# Gally demo guide - Fiora Fashion

> Demo script. For this shop's facts and numbers, see [`catalog-fashion.md`](catalog-fashion.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Fiora Fashion (`fashion_fr`): women's and men's clothing, shoes, sportswear,
  accessories and jewellery, in French. Its facts and references are in
  [`catalog-fashion.md`](catalog-fashion.md).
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

1. Open the shop: `https://demo.gally.dev/example/fashion_fr`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `futal` - **0 results**
   - search `réveillon` - **0 results**
   - the homepage row "Notre sélection" starts with Robe longue drapée en jersey Muse

   In the back office, the five "Demo fio 2.x" items ship disabled: two in
   [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fio), one in [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fio), two in
   [Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fio).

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
| [2.1](#21-enable-a-prepared-synonym) | back office | enable a prepared synonym | 0 results become 36 |
| [2.2](#22-enable-a-prepared-expansion) | back office | enable a prepared expansion | 0 results become 28 evening pieces |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | short phrases find sunglasses, yoga wear, sandals |
| [2.4](#24-enable-a-prepared-boost) | back office | enable a prepared boost | one brand takes the top |
| [2.5](#25-enable-a-prepared-new-products-boost) | back office | enable a prepared boost on new products | new products take the top |
| [2.6](#26-pin-a-product-on-the-homepage) | back office | pin a product | the homepage changes |
| [2.7](#27-change-a-categorys-default-sort) | back office | change a category's default sort | the category opens by price |
| [2.8](#28-force-a-facet-and-move-it-first) | back office | force a facet and move it | a hidden filter appears first |
| [2.9](#29-add-an-attribute-to-the-search-box) | back office | add an attribute to autocomplete | a new section in the search box |
| [2.10](#210-make-a-category-virtual) | back office | make a category virtual | an empty category gets 36 products |
| [2.11](#211-enable-prepared-related-products-for-a-whole-category) | back office | enable a prepared related-products rule for a category | every pair of tights shows others |
| [2.12](#212-enable-a-prepared-cross-sell-for-the-cart) | back office | enable a prepared cross-sell between categories | any cape suggests hats |
| [3.1](#31-filters-that-follow-the-category) | shop | open four categories | different filters in each, with no setting |
| [3.2](#32-counts-that-stay-complete) | shop | tick a brand | counts that stay complete |
| [3.3](#33-typos-and-sound-alikes) | shop | search with typos | the right products anyway |
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `velours` | names ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `rob` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `robe` | products and articles from one search box |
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
Configurations, and **Localized catalog** on Results. Here, always pick Fiora Fashion, in French.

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

1. **Before:** search `futal` - **0 results**. Shoppers say futal, the catalogue says pantalon.
   Both words name the same trousers.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fio%202.1). Open **"Demo fio 2.1 (fr) - futal = pantalon"**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Fiora Français
   - Thesaurus type: **Synonym**
   - Synonyms: `futal`, `pantalon`
3. Turn on **Enable**. Save.
4. **After:** search `futal` - **36 results**, the trousers: Tregging pantalon-legging Hybrid,
   Pantalon palazzo fluide Liberté, Pantalon velours côtelé Automnal, and more.
5. Search `pantalon` - the same 36, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- A broad word that should bring narrower ones (`anorak` for down jackets, parkas and
  windbreakers) is not a synonym. As a synonym, `parka` would also bring down jackets. That is an
  expansion - next step.
- Do not use a thesaurus to translate (`dress` = `robe`). Each language has its own catalog and
  its own thesaurus.
- The thesaurus matches the exact word. Keep to single words: `cache-nez`, with its hyphen, did
  not match `écharpe` in a test.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `réveillon` - **0 results**.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fio%202.2). Open **"Demo fio 2.2 (fr) - réveillon also finds soirée, sequins, paillettes, fourreau, taffetas"**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Fiora Français
   - Thesaurus type: **Expansion**
   - Reference term: `réveillon`
   - Expansion terms: `soirée`, `sequins`, `paillettes`, `fourreau`, `taffetas`
3. Turn on **Enable**. Save.
4. **After:** search `réveillon` - **28 results**, evening pieces first: Robe bustier taffetas
   Opéra, Escarpin pailleté Sparkle, Robe fourreau pailletée Midnight, then more evening dresses, a
   satin mule and a clutch further down.

**Point out:** an expansion goes one way. `réveillon` brings the evening dresses; `soirée` still
returns its own 27. This is how a merchant prepares a season, or makes a broad word bring the
narrower ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in product search**. Today
> `maroquinerie` finds nothing, although the department Sacs & Maroquinerie exists. With this
> setting and a reindex, the category name would become a search word and the bags and wallets
> would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `lunettes soleil femme` - **0 results**. Same for `tenue yoga` and
   `sandales plage`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Fiora Français.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `lunettes soleil femme` - three pairs of sunglasses first
   - `tenue yoga` - Legging yoga Zen, Short yoga Flow, Sweat Pilates
   - `sandales plage` - three pairs of sandals first

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use only these three phrases. Phrases with "chaussures" bring socks first, and `tenue de plage`
  brings a wallet.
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

1. **Before:** search `cuir` - 100 products, one LuxeLine item in the first eight.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fio%202.4). Open **"Demo fio 2.4 - LuxeLine first, on every search"**. It is shipped disabled.
3. Turn on **Enable**. Save.
4. **After:** search `cuir` - the first seven are all LuxeLine: clutches, wallets, a pouch.
5. Search `portefeuille` - the five LuxeLine wallets move from 4th-8th to 1st-5th.

**Point out:** a rule can wait, disabled or with dates, and go live at the right time.

**Careful:** use `cuir` or `portefeuille`. On `robe`, `jupe` or `lunettes` nothing changes - no
LuxeLine product there.

### 2.5 Enable a prepared new-products boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `jean`. Jean bio regular Natural, with the "Nouveau" badge, is 4th. Jean slim
   brut selvedge Premium, also new, is 16th.
2. **Back office:** open [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fio%202.5). Open **"Demo fio 2.5 - new products first, on every search"**. It is
   shipped disabled. It is set to:
   - Localized catalog(s): Fiora Français, Fiora English, Fiora Deutsch
   - Request type: **Search result**, All search terms
   - Virtual rule: **Nouveauté** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `jean` - the two new jeans are 1st and 2nd.
5. Search `veste` - Veste Shacket goes from 13th to 1st.

**Point out:**

- The shop already has a promotions rule ("fio - sale items first, in Dresses & Jumpsuits and searches with robe or dress") on dresses. This one lifts new
  arrivals - one more rule, on another attribute.
- The edit page has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check a rule before saving it.
- Boosts add up. The LuxeLine boost of step 2.4 is still on: a new LuxeLine product gets both.
  Search `cuir` again - Ceinture boucle dorée and Montre Rose, new and LuxeLine, are now 1st and
  2nd, then three new Fiora shoes, then the other LuxeLine items.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Notre sélection" shows Robe longue drapée en jersey Muse, Robe
   cocktail en dentelle Guipure Sublime, Robe de soirée bustier en taffetas Opéra.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Fiora Fashion and the French locale.
4. Select the **top category** of the tree, **Fiora Mode**.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Basket minimaliste en cuir blanc Essential** (`FIO-CHA-BA-001`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The sneaker opens the "Notre sélection" row, with its "Nouveau"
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

1. **Before:** open [Accessoires & Bijoux > Bijoux](https://demo.gally.dev/example/fashion_fr/category/cat_fio_58) (16 products). Collier rivière Éternité
   (89.90 €) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Fiora Mode > Accessoires & Bijoux > Bijoux**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
4. **After:** reload the shop with **F5**. Bijoux opens cheapest first: Chaîne de cheville Summer
   at 15.90 €, and the diamond stud earrings at 199.90 € last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an attribute into a sort
> option in the shop, for example **Poids**, the weight of a product, in **Sacs & Maroquinerie**:
> from the Eco Card card holder to the Jet cabin suitcase. The option would appear at once, but the
> sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** open [Accessoires & Bijoux](https://demo.gally.dev/example/fashion_fr/category/cat_fio_54). No "Couleur" filter: only 28 of the 52 products have
   one (54 %) - belts, sunglasses and hats. By default, Gally shows a filter only when at least
   90 % of the products on the page have that attribute, and it recomputes this for every page,
   search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fio_color). In the **Categories** panel on the left, under **By
   category**, select **Fiora Mode > Accessoires & Bijoux**.
3. On the **Couleur** row:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Couleur" is the first filter: Beige 15, Bordeaux 13, Camel 12, Gris chiné
   11, and the others.

**Point out:** Gally hid it by default. The merchant decided colour matters here, and put it first.
The setting applies to this category only.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `robe`. No length section.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fio_dress_length).
3. On **Longueur robe**, tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `robe` - a new section Longueur robe: Maxi 16, Midi 9, Au-dessus du genou 8.
5. Type `soirée` - the same section with Maxi 9 first. Type `jean` - no section: no jean has a
   dress length. The values follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `jean` shows no Longueur robe section, `robe` does.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - this box is ticked for **Couleur robe**. That is why `émeraude` finds 2
>   dresses, Robe portefeuille imprimée Dolce and Robe fourreau pailletée Midnight: the word is
>   in no product name or description, only in that attribute. Try it live: it is a search in
>   the shop, nothing to click here.
> - **Search weight** - how much a match in this attribute counts. Raise **Couleur**, and
>   `bordeaux` would put the burgundy products above the ones that only mention the colour in their
>   description.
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

1. **Before:** open [Nouveautés](https://demo.gally.dev/example/fashion_fr/category/cat_fio_64), the last item of the top menu. The page is empty:
   "0 produit dans cette catégorie", then "Aucun produit trouvé". Say: "The merchant created the
   shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Fiora Mode > Nouveautés**.
3. Turn on **Virtual category**.
4. Rule: **Nouveauté** is equal **true**. Save. If the first save returns an error, save again.
5. **After:** reload. **36 products** from the whole shop, all with the "Nouveau" badge: Robe longue
   drapée en jersey Muse, Blouse en lin lavé Côte d'Azur, Robe longue côtelée fendue Minimaliste
   first. 15 for women, 5 for men, 6 shoes, 9 accessories, 1 sports item.

**Point out:** the rule keeps the category up to date: a product flagged new joins it on its own,
and leaves when the flag goes.

### 2.11 Enable prepared related products for a whole category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Setting related products by hand, one product at a time, does not scale.
> - **What it does:** One rule gives related products to every product of a category.
> - **Impact:** Every product page suggests something, for the work of one rule: more pages viewed, bigger baskets.
> - **Say it:** "One rule, and every product in the category recommends others."

1. **Before:** open [Collant opaque 80 deniers Everyday](https://demo.gally.dev/example/fashion_fr/product/FIO-LIN-CC-001) (`FIO-LIN-CC-001`). The "Dans le même
   esprit" strip shows six bras: tights and socks have no rule of their own, so the shop's general
   rule for Lingerie & Homewear fills the strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fio%202.11). Open
   **"Demo fio 2.11 - related, Collants & Chaussettes to Collants & Chaussettes"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Fiora Français, Fiora English, Fiora Deutsch
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Catégorie** is equal
     **Fiora Mode > Femme > Lingerie & Homewear > Collants & Chaussettes**
   - Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the tights. The strip now shows six other tights and socks.
5. Open another product of the same category - it gets six too.
6. Open [a legging](https://demo.gally.dev/example/fashion_fr/product/FIO-FBA-LE-001) (`FIO-FBA-LE-001`) - nothing changed.

**Point out:**

- One rule, no product list: it covers the whole category, and a new pair of tights joins it on
  its own.
- These are rules, not learned from shoppers. The list comes in a fixed order, minus the product
  being viewed - "the same shelf", not a personal recommendation.
- The demo rule wins over the general one: it has priority 0, the default for a rule created
  here, and the lowest priority runs first. The shipped general rules have priority 100.

### 2.12 Enable a prepared cross-sell for the cart

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** The cart is the last chance to add an item, and it often shows nothing.
> - **What it does:** A rule suggests products that go with what is in the cart.
> - **Impact:** A higher average basket, at the moment the shopper is buying.
> - **Say it:** "What goes with the cart, suggested at the moment they buy."

1. **Before:** add [Cape Élégance](https://demo.gally.dev/example/fashion_fr/product/FIO-MAN-CP-001) (`FIO-MAN-CP-001`) to the cart and open the cart. No
   suggestion strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fio%202.12). Open
   **"Demo fio 2.12 - cross-sell, Capes & Ponchos to Chapeaux & Bonnets"**. It is shipped disabled. It is set to:
   - Localized catalog(s): Fiora Français, Fiora English, Fiora Deutsch
   - Applied to: **Cross-sell**
   - Source rule engine: **Catégorie** is equal **Fiora Mode > Femme > Manteaux & Vestes > Capes &
     Ponchos**. The one under Femme: Homme has a "Manteaux & Vestes" too.
   - Target rule engine: **Catégorie** is equal **Fiora Mode > Accessoires & Bijoux > Chapeaux &
     Bonnets**.
3. Turn on **Enable**. Save.
4. **After:** reload the cart. A suggestion strip shows the seven hats: a fedora, a merino beanie,
   a cap, a bucket hat, a beret, a Panama, a cashmere beanie.
5. Replace the cape with [a poncho](https://demo.gally.dev/example/fashion_fr/product/FIO-MAN-CP-004) (`FIO-MAN-CP-004`) - the same seven. Any cape or poncho gets
   them.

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

1. Open the top category, [Fiora Mode](https://demo.gally.dev/example/fashion_fr/category/cat_fio_1), and look at the filters of the whole catalogue
   (433 products): Catégorie, Prix, Disponibilité, Nouveauté, En promotion, Couleur, Marque.
2. Open [Femme > Robes & Combinaisons](https://demo.gally.dev/example/fashion_fr/category/cat_fio_16) (40 products). Added: Taille vêtement, Occasion, Matière robe,
   Dos nu, Couleur robe, Longueur robe.
3. Open [Chaussures](https://demo.gally.dev/example/fashion_fr/category/cat_fio_44) (50 products). The dress filters are gone. Added: Pointure, Hauteur de
   talon, Matière chaussure, Type de semelle, Vegan.
4. Open [Sport & Performance](https://demo.gally.dev/example/fashion_fr/category/cat_fio_60) (40 products). Added: Taille sport, Tissu technique, Intensité,
   Protection UV, Séchage rapide.

**Point out:** the 90 % rule of step 2.8 at work. Nobody configured these filters: Gally picks
them for every page, search and filter. Dresses get dress filters and shoes get shoe filters, for
free.

Do not use Accessoires & Bijoux here: step 2.8 forced Couleur on it.

### 3.2 Counts that stay complete

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** If ticking a filter hides the other choices, the shopper has to go back to compare.
> - **What it does:** The ticked filter keeps every value with its full count. The other filters count only the selection.
> - **Impact:** Shoppers combine choices freely and always see where the products are.
> - **Say it:** "Tick a brand, and the other brands are still there with their counts."

1. Open [Femme > Robes & Combinaisons](https://demo.gally.dev/example/fashion_fr/category/cat_fio_16) (40 products).
2. In **Marque**, tick **PureBasics**.

**You should see:**

- 8 products.
- The Marque filter still lists every brand with its full count: Fiora 28, PureBasics 8,
  UrbanEdge 4. The shopper can add a second brand.
- Occasion now counts only the PureBasics dresses: Casual 4, Bureau 3, Cocktail 1.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `juppe` - 23 results, the same as `jupe`.
2. Search `ecarpin` - 8 results, the same first three as `escarpin`.
3. Search `kachemire` - 9 results, the same as `cachemire`.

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

1. Search `velours` - 8 products.

The new products boost of step 2.5 applies to every search. Sweat à capuche velours Cozy is new,
so it now comes first. The three products listed last are not new and not LuxeLine, so they stay
last.

**You should see:**

- First, the five products with "velours" in their name: Sweat à capuche velours Cozy, Pantalon
  velours côtelé Automnal, Blazer en velours côtelé Bohème, Robe de soirée en velours Noblesse,
  Escarpin kitten heel en velours Rétro.
- Last, three products whose name does not say velvet: Blouson en daim Seventies and Mocassin
  Tassel mention it in their description, Veste denim Atelier has Velours as its fabric.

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

1. Type `rob` and wait - do not press Enter. Section **Recherches populaires** (popular searches): "robe longue", "robe noire", "robe soirée" and others.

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

1. Type `robe` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 44 products.
3. Switch from **Products** to **Articles**. 4 articles, led by "Choisir sa robe de soirée" and "S'habiller pour un mariage sans se tromper".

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
   product's details. Try `cuir`, with the boost of step 2.4 on.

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
- **The cart strip does not appear** - check that a cape or poncho, not another product, is in the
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

The results below are those of the starting state. After step 2.3, a search that found nothing
returns the vector search list instead.

- **Searches of several words** - every word must match: `tenue de soirée` returns 0, while
  `soirée` returns 27.
- **`lin`** - 86 results: the 12 linen products, then 74 lingerie items.
- **Typos while showing "fio - sale items first, in Dresses & Jumpsuits and searches with robe or dress"** - that shipped boost fires when the search contains
  "robe", so `rboe` finds the dresses but in another order.
- **A synonym with a hyphen** - `nu-pieds` typed with its hyphen did not match in a test; prefer
  single words, as in step 2.1.
- **Switching the shop to English** - some products have a different name there (for example
  `FIO-FTP-BL-002`, `FIO-FTP-BL-003`).

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fio) - "Demo fio 2.1 (fr) - futal = pantalon" and "Demo fio 2.2 (fr) - réveillon also finds soirée, sequins, paillettes, fourreau, taffetas"
   **disabled**.
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Fiora Français - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fio) - "Demo fio 2.5 - new products first, on every search" **disabled**; ["Demo fio 2.4 - LuxeLine first, on every search"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fio%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Fiora Mode**) - Basket minimaliste en cuir blanc Essential
   **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Fiora Mode > Accessoires & Bijoux > Bijoux** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Fiora Mode > Nouveautés** - Virtual category **off**, rule cleared.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fio_color), Categories panel, **Fiora Mode > Accessoires & Bijoux**, Couleur - Display **Auto**, no position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fio_dress_length) - Longueur robe, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fio) - "Demo fio 2.11 - related, Collants & Chaussettes to Collants & Chaussettes" and
   "Demo fio 2.12 - cross-sell, Capes & Ponchos to Chapeaux & Bonnets" **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was checked on a live instance on 2026-11-02, through the back
office API: the steps in this order, each change kept, then the reset. On 2026-11-09, a Playwright script went through the papershop guide on the back office and
shop screens, and the screen labels in this guide were corrected from that run. The French screens
were checked; the English labels are translations.
It was re-checked on 2026-12-03 on a local stack: back-office screens read-only, and part 2
applied with part 3 measured, then reset. The other sample shops are described in their data sheets - see [`README.md`](README.md).
