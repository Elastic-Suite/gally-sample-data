[Français](../fr/demo-default.md)

# Gally demo guide - Venia

> Demo script. For this shop's facts and numbers, see [`catalog-default.md`](catalog-default.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Venia (`com_en`): womenswear and jewellery, 85 products, **in English** - the
  product texts are English in both languages, and the French shop has no search history. Its
  facts and references are in [`catalog-default.md`](catalog-default.md).
- **Length:** about 35 minutes, or 25 without part 3 **(estimated)**.

The guide has four parts:

1. [**The back office**](#part-1---the-back-office) - a short tour of the menus the demo uses. Nothing is changed yet.
2. [**Action and reaction**](#part-2---action-and-reaction) - 12 back office actions. Each one adds to the previous ones. Nothing
   is undone until the end of the demo.
3. [**What Gally does on its own**](#part-3---what-gally-does-on-its-own) - shop only: what works with no setting, all changes still in
   place.
4. [**The other direction**](#part-4---the-other-direction) - what the shop sends back to the back office.

---

## Before you start

1. Open the shop: `https://demo.gally.dev/example/com_en`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `jumper` - **0 results**
   - search `office` - **0 results**
   - the homepage row "Our selection" starts with Gold Omni Bangle Set
   - type `dress` and wait: the popup's first product is Candace Dress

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
| [1](#part-1---the-back-office) | back office | tour the menus, then the two Analyze screens | where each setting lives, what shoppers search, the rules already on |
| [2.1](#21-create-a-synonym) | back office | create a synonym | 0 results become 8 |
| [2.2](#22-create-an-expansion) | back office | create an expansion | 0 results become 19 office pieces |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | described needs find belts, earrings, trousers |
| [2.4](#24-create-a-boost) | back office | create a boost | products on sale take the top |
| [2.5](#25-extend-a-boost-to-the-search-box) | back office | extend a boost to the search box | the popup follows the same rule |
| [2.6](#26-pin-a-product-on-the-homepage) | back office | pin a product | the homepage changes |
| [2.7](#27-change-a-categorys-default-sort) | back office | change a category's default sort | the category opens by price |
| [2.8](#28-force-a-facet-and-move-it-first) | back office | force a facet and move it | a hidden filter appears first |
| [2.9](#29-add-an-attribute-to-the-search-box) | back office | add an attribute to autocomplete | a new section in the search box |
| [2.10](#210-make-a-category-virtual) | back office | make a category virtual | 1 product becomes 12 |
| [2.11](#211-create-related-products-for-a-whole-category) | back office | create related products for a category | every dress shows other dresses |
| [2.12](#212-create-a-cross-sell-for-the-cart) | back office | create a cross-sell between categories | any skirt suggests belts |
| [3.1](#31-filters-that-follow-the-category) | shop | open four categories | different filters in each, with no setting |
| [3.2](#32-counts-that-stay-complete) | shop | tick a material | counts that stay complete |
| [3.3](#33-typos-and-sound-alikes) | shop | search with typos | the right products anyway |
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `lace` | names ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `dre` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `dress` | products and articles from one search box |
| [4](#part-4---the-other-direction) | both | reopen Analyze | the demo's own searches, and part 2 in the ranking |

---

## Part 1 - The back office

About 10 minutes, back office only **(estimated)**. Change nothing yet. First name each area, and
say which step of part 2 will use it. Then open the two Analyze screens (1.1 to 1.3): they show the
shop before any change - what shoppers search, and why products rank where they do.

1. **Analyze** - what shoppers do in the shop: [**Results**](https://demo.gally.dev/admin/analyze/results) and [**Search usage**](https://demo.gally.dev/admin/analyze/search_usage). Opened right after
   this tour (1.1 and 1.3), and again in part 4.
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
Configurations, and **Localized catalog** on Results. Here, always pick Venia (COM Catalog), in
English.

### 1.1 The Search usage dashboard

Open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage). Pick **COM Catalog** in **Choose a catalog**, then **English** in
**Choose a locale**. Leave **Period** empty: the dashboard then counts the whole history.

- **Choose a locale** starts on **All locales**, which mixes French and English searches. Pick
  English before you comment on a number.
- **The history ships with the sample data.** It was generated, not recorded from real shoppers,
  so the screen has something to show on a fresh stack. Your own searches during the demo add to
  it.

What is on screen, top to bottom:

| Widget | What it counts | What to say, with Venia's numbers |
|---|---|---|
| 9 counters:<br>**Searches**<br>**Category views**<br>**Product views**<br>**Products added to cart**<br>**Sales**<br>**Unique visitors**<br>**Sessions**<br>**Sessions with search**<br>**Searches per session** | the events the shop sent, and the visits they belong to | **Sessions with search** reads 78.13 %: most visitors use the search box, so it is worth tuning |
| **Popular search terms** | the 10 searches made in the most sessions, counting only searches that found something.<br><br>Columns:<br>Term<br>Sessions<br>Unique visitors<br>**Nb results (avg.)**<br>**Conv. rate** | dress first, then jacket and pants.<br><br>**Conv. rate** is the share of the sessions with that search that ended in an order |
| **0 result search terms** | the searches that found nothing, by number of sessions | walkman, chromecast, hoverboard, smartwatch<br><br>see the note below |
| **Sessions with and without search** | a donut chart of the two shares | the same split as the counter, as a picture |
| **Conversion rate** | three bars: Global, With search, Without search | sessions with a search convert at least twice as often as sessions without one.<br><br>No value is printed on the bars |

**The 0 result table is where a thesaurus starts.** Its **Create thesaurus** button opens Search >
Thesaurus, the screen of steps 2.1 and 2.2. In Venia, though, the words in it are products the shop
does not sell, so a synonym would be the wrong answer. Say it the other way round: the table also
tells the merchant what shoppers expected to find. The demo words `jumper` and `office` are not in
the history.

**Careful:** **Nb results (avg.)** comes from the shipped history, not from today's catalogue:
`dress` shows 427 there, against 18 products in a live search. Do not compare the two.

**Point out:** the suggested searches of step 3.5 come from the same data. Gally filters them: no
typos, no search that found nothing, nothing older than 180 days.

### 1.2 What is already switched on

The Boosts and Thesaurus grids are not empty when the demo starts. Venia ships one boost and three
thesauri, all switched on before you touch anything. They already shape some of the results you
will show. Name them during the tour, or the audience will credit a ranking to the wrong step.

| Rule (as named in the grid) | Kind | What it does | Where you see it | Steps that meet it |
|---|---|---|---|---|
| `Legacy - Tank products first, in Dresses and searches with dress` | boost | lifts every product whose name contains Tank | the Dresses category, and the results page of a search containing "dress"<br><br>not the popup | 2.4 adds to it, 2.5 extends it to the popup, part 4 |
| `Legacy (en) - trousers also finds pants, shorts` | expansion | `trousers` also brings pants and shorts | search `trousers`: 29 results, Portia Shorts first, Selena Pants 5th | 2.2 builds the same kind of rule |
| `Legacy (fr, en) - robe = dress` | synonym | the French word finds the English one | search `robe`: the same 18 dresses as `dress`, Candace Dress first<br><br>the Tank rule does not fire, the search has no "dress" | 2.1 says not to do this: a thesaurus is not for translating |
| `Legacy (locale fr_FR, fr_CA) - blazer also finds jackets, tanks` | expansion | French locales only | nothing here: `blazer` returns 0 in English | - |

**Point out:** these rules are the merchant's history, not a demo trick. Part 2 adds to them; the
reset removes only what the demo created.

### 1.3 The Results screen

Open [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results). Fill in **Localized catalog** (COM Catalog, English), **Request type**
(**Search result** or **Category listing**), then a **Search term** or a **Category**, and click
**Explain**.

It runs the same search as the shop: the same boosts, the same thesaurus, the same pinned products
and default sort. What it leaves out is the shopper's own filters and sort choice.

What is on screen:

- **Matching products - N products (M pinned)**: how many products match, and how many are pinned
  in this category.
- A table in the shop's order: Code, Image, Name, Score, Stock, Price. A pinned product has a pin
  on its image.
- **x2 ( 1 boost)** under a score means a boost lifted that product: the multiplier, then how many
  boosts. The screen does not name the boost. Open Merchandize > Boosts to say which one it was.
- Click a row: **Details score** lists the fields that matched (**Matches**), the **Total score**,
  then the **Score after application of the boosts**.
- **A thesaurus leaves no mark.** The products a synonym or an expansion brought are in the list,
  but no label says why. The only sign is the score: a product found through the rule scores far
  lower than one that carries the word.

Examples in the starting state. The last column says when to come back to the same request:

| Request | What it shows now | Why, and when to come back |
|---|---|---|
| Search result, `dress` | 18 products.<br><br>The first five are all Tank dresses, each marked **x2 ( 1 boost)**.<br><br>Click Angelina Tank Dress: 44.93, then 89.85 after the boost | the shipped Tank rule (1.2).<br><br>After step 2.4, the dresses on sale carry a boost too |
| Search result, `tank` | 14 products, no boost mark | the Tank rule needs "dress" in the search.<br><br>After step 2.4, the tanks on sale carry a mark: that boost covers every search |
| Search result, `trousers` | 29 products, Portia Shorts first, no boost mark.<br><br>Scores around 7, against around 45 for `dress` | the shipped expansion `trousers` -> pants, shorts: its products do not carry the word, so they score low |
| Search result, `jumper` | **No products were found** | no rule yet.<br><br>After step 2.1, the 8 products of the synonym, with no mark |
| Category listing, Dresses | 12 products, the Tank dresses first, each marked **x2 ( 1 boost)** | the shipped Tank rule also covers the category |
| Category listing, Default Category | **(0 pinned)** | nothing pinned yet.<br><br>After step 2.6, **(1 pinned)**: Karena Halter Dress, with a pin on its image |

**Careful:** the **Category** tree lists every catalog's categories, with names in mixed
languages, and it does not filter as you type. Venia's Dresses category shows as **Robes**, under
Default Category. Expand the tree by hand before the demo, so you know where to click.

**Point out:** this is the ranking explained before any change. Each step of part 2 moves it, and
this screen proves it - part 4 comes back to it.

---

## Part 2 - Action and reaction

Every step follows the same pattern:

1. **Before** - show the shop.
2. **Back office** - make one change.
3. **After** - reload the shop and show what appeared.

Do not undo the change: the next step builds on it.

### 2.1 Create a synonym

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers use one word, the catalog another. The search finds nothing and the sale is lost.
> - **What it does:** Tells Gally that two words mean the same, in both directions. Live, no reindex.
> - **Impact:** Fewer searches with no result, without touching the product data.
> - **Say it:** "Shoppers don't speak your catalog's language. One synonym, and the dead end becomes a sale."

1. **Before:** search `jumper` - **0 results**. A British shopper says jumper, the catalogue uses
   the American word, sweater. Both words name the same garment.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/create) - the creation form opens.
3. Fill in:
   - Name: "Demo jumper", Enable: on
   - Context type: **Localized catalog**, then Localized catalog(s): COM English Catalog
   - Thesaurus type: **Synonym**
   - Synonyms: `jumper`, `sweater`
4. Click **Create**.
5. **After:** search `jumper` - **8 results**: Juno, Hanna, Echo, Roxana Cropped and Corina
   Lace-Back Sweater, then three cardigans whose description says sweater: Helena, Rosalina and
   Brigid Boucle.
6. Search `sweater` - the same 8, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: here a British
  and an American word for one garment. It works in every direction.
- A cardigan is not a jumper, so `cardigan` stays out of the list. A broad word that should bring
  narrower ones (`knitwear` for sweaters and cardigans) is not a synonym either. That is an
  expansion - next step.
- Do not use a thesaurus to translate (`robe` = `dress`). Each language has its own catalog and
  its own thesaurus.
- The thesaurus matches the exact words, not their variants.

### 2.2 Create an expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `office` - **0 results**.
2. **Back office:** [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/create) - the creation form opens.
3. Fill in:
   - Name: "Demo office", Enable: on
   - Context type: **Localized catalog**, then Localized catalog(s): COM English Catalog
   - Thesaurus type: **Expansion**
   - Reference term: `office`
   - Expansion terms: `blouse`, `cardigan`, `pants`
4. Click **Create**.
5. **After:** search `office` - **19 results**: four blouses first (Serena, Penelope Peasant,
   Isabella Sleeveless, Aurora Sleeveless), then cardigans and pants, and Candace Dress
   last.

**Point out:** an expansion goes one way. `office` brings blouses; `blouse` still returns
its own 4. This is how a merchant builds an occasion, or makes a broad word bring the narrower ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in product search**. Today
> `jewelry` finds nothing, although the category exists. With this setting and a reindex, the
> category name would become a search word and the jewellery would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `a belt for my jeans` - **0 results**. Same for `sparkly earrings` and
   `comfortable trousers for summer`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** COM English Catalog.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `a belt for my jeans` - Stretch Belt With Leather Clasp, then two braided leather belts
   - `sparkly earrings` - Augusta, Gold Sol and Carmina Earrings
   - `comfortable trousers for summer` - Honora Wide Leg, Camilla Palazzo, Calista Linen Pants

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use these phrases. `something to keep my neck warm` and `gift for my wife` give poor first rows.
- The count shows at most 100 products (the **K value** of the same form), ranked by closeness -
  not a number of relevant products. Talk about the first row, not the number.
- From now on, no search shows "0 results". Every step that starts from 0 comes before this one.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Search > Vector search**](https://demo.gally.dev/admin/search/vector), the columns **Vectorisable** and
> **Prompt** choose which attributes feed vector search, and the text Gally builds from them. Today
> only **Product Name** is vectorised. Do not tick anything there: a box is saved at once.

### 2.4 Create a boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `tank`. Valeria Two-Layer Tank, with the "On Sale" badge, is 8th. Search
   `pants`: Honora Wide Leg Pants, also on sale, is 6th.
2. **Back office:** open [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/create) - the creation form opens.
3. Fill in:
   - Name: "Demo sale", Enable: on
   - Localized catalog(s): COM English Catalog
   - Request type: **Search result**, All search terms
   - Virtual rule: **Add condition > Attribute condition**, **Promotion** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
4. Click **Create**.
5. **After:** search `tank` - Valeria Two-Layer Tank is 1st.
6. Search `pants` - Honora Wide Leg Pants is 1st.

**Point out:**

- The form has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check the rule before saving.
- The boost multiplies the score, it does not override it: on `top`, Roxana Cropped Sweater, on sale,
  rises from 11th to 6th only, and a sale dress that matches only in its description does not
  move.
- It applies to every search. `jumper` now opens with Roxana Cropped Sweater, and `office` with
  Honora Wide Leg Pants.
- The search box popup is not affected. It is a separate request type, **Autocomplete** - next
  step.

### 2.5 Extend a boost to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** The search box popup and the results page can show different products for the same word.
> - **What it does:** One rule can apply to category pages, the results page and the search box popup. The merchant picks which.
> - **Impact:** The same message along the whole path, from the first letters typed to the results page.
> - **Say it:** "One rule, applied wherever you choose - the popup included."

Venia ships one rule, `Legacy - Tank products first, in Dresses and searches with dress`: on searches containing "dress", it lifts the Tank
dresses. It applies to the results page, not to the search box popup.

1. **Before:** type `dress` and stop. The popup products start with Candace Dress, then Angelina
   Tank, Felicia Maxi, Veronica Maxi. Press Enter: the results page shows Angelina, Valentina,
   Alexia Maxi, Karena Halter, Flora, Athena. Alexia and Karena are on sale: the boost of step 2.4
   adds to the Tank dress rule there. The two lists differ.
2. **Back office:** go to [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Tank), open **`Legacy - Tank products first, in Dresses and searches with dress`**.
3. In **Request type**, add **Autocomplete**, with the same search limitation. Save.
4. **After:** type `dress` again. The popup now starts with Angelina, Valentina, Flora, Athena
   Tank Dress and Paulina Draped Tank Dress: the Tank dresses come first.

**Point out:**

- One rule, three places it can apply - category pages, the results page and the search box. The
  merchant picks which.
- The results page still differs: Alexia Maxi and Karena Halter are 3rd and 4th there. The sale
  boost of step 2.4 covers Search result only, so the popup does not get it.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Our selection" shows Gold Omni Bangle Set, Gold Cirque Earrings,
   Silver Cirque Earrings.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog COM Catalog and the English locale.
4. Select the **top category** of the tree, **Default Category**.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Karena Halter Dress** (`VD03`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The dress opens the "Our selection" row, with its "On Sale"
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

1. **Before:** open [Accessories > Jewelry](https://demo.gally.dev/example/com_en/category/cat_5). Gold Omni Bangle Set (78) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Default Category > Accessories > Jewelry**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
4. **After:** reload the shop with **F5**. Jewelry opens cheapest first: Gold Sol Earrings and
   Silver Sol Earrings at 48, and Night Out Collection at 156 last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an attribute into a sort
> option in the shop, for example **Material**. The option would appear at once, but the sort would
> work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** open [Accessories](https://demo.gally.dev/example/com_en/category/cat_3). No Brand filter: only 4 of the 24 products have a brand.
   By default, Gally shows a filter only when at least 90 % of the products on the page have that
   attribute, and it recomputes this for every page, search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=accessory_brand). In the **Categories** panel on the left, under **By
   category**, select **Default Category > Accessories**.
3. On the brand attribute row - labelled **Marque** in the back office:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Brand" is the first filter: Luma 3, Venia 2. Open Jewelry - unchanged.

**Point out:** Gally hid it by default. The merchant overruled that, for this category only.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `necklace`. Sections for Color and Material - no brand.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=accessory_brand).
3. On the brand attribute (**Marque**), tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `necklace` - a new Brand section: Luma 2, Venia 1.
5. Type `dress` - no Brand section: no dress has a brand. The sections follow the query.

**Point out:** the merchant chooses which attributes may appear: Color, Material, Size, Style,
and now Brand. Gally picks the ones that fit the query, and their values: `necklace` shows a
Brand section, `dress` does not.

**Careful:** the counts are small - only a few accessories have a brand.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - this box is ticked for **Marque**. That is why `luma` finds 3 products,
>   the Carmina Necklace among them: the word is in no product name or description, only in
>   that attribute. Try it live: it is a search in the shop, nothing to click here.
> - **Search weight** - how much a match in this attribute counts. Raise **Material**, and
>   `cashmere` would put the cashmere tops above the products that only mention it in their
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

1. **Before:** open [New Products](https://demo.gally.dev/example/com_en/category/cat_7). 1 product: Venia Stylist Consultation.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), select **Default Category > New Products**.
3. Turn on **Virtual category**.
4. Rule: **Nouveauté** (the new attribute) is equal **true**. Save. If the first save returns an error, save again.
5. **After:** reload. **12 products**, all with the "New" badge: Night Out Collection, Luna Scarf,
   Angelina and Athena Tank Dress, Selena Pants, and others.

**Point out:**

- The category now fills itself from the product data. A product flagged new tomorrow appears
  here on its own, and leaves when the flag goes.
- The consultation is no longer there: it is not flagged new.

**Careful:** the count next to the category in the menu stays at 1. Click through to the page.

### 2.11 Create related products for a whole category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Setting related products by hand, one product at a time, does not scale.
> - **What it does:** One rule gives related products to every product of a category.
> - **Impact:** Every product page suggests something, for the work of one rule: more pages viewed, bigger baskets.
> - **Say it:** "One rule, and every product in the category recommends others."

1. **Before:** open [Claudia Crochet Dress](https://demo.gally.dev/example/com_en/product/VD10) (`VD10`). No recommendation strip: this shop has no
   recommendation rules at all.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/create) - the creation form opens.
3. Fill in:
   - Enable: on, Name: "Demo related"
   - Localized catalog(s): COM English Catalog
   - Applied to: **Related product**
4. **Displayed on**, Condition(s) - which products get the recommendation:
   1. Click **Add condition**, then **Attribute condition**.
   2. Attribute: **Catégorie** (the category attribute). Operator: **is equal**.
   3. In the category tree, pick **Default Category > Dresses**.
5. Under **Rule-based recommendations**, turn on **Activate**. Condition(s) - what is recommended: the same condition, the same category.
6. Click **Create**.
7. **After:** reload the dress. A strip shows six other dresses: Petra Sundress, Athena Tank,
   Alexia Maxi, Valentina Tank, Paulina Draped Tank, Flora Tank.
8. Open **Candace Dress** - it gets six dresses too.
9. Open **Rowena Skirt** - nothing changed.

**Point out:**

- One rule, no product list: it covers every dress, and a new dress joins it on its own.
- These are rules, not learned from shoppers. The list comes in a fixed order, minus the product
  being viewed - "the same shelf", not a personal recommendation.

### 2.12 Create a cross-sell for the cart

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** The cart is the last chance to add an item, and it often shows nothing.
> - **What it does:** A rule suggests products that go with what is in the cart.
> - **Impact:** A higher average basket, at the moment the shopper is buying.
> - **Say it:** "What goes with the cart, suggested at the moment they buy."

1. **Before:** add **Johanna Skirt** to the cart and open the cart. No suggestion strip.
2. **Back office:** [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/create) - the creation form opens.
3. Fill in:
   - Enable: on, Name: "Demo cross-sell"
   - Localized catalog(s): COM English Catalog
   - Applied to: **Cross-sell**
4. **Displayed on**, Condition(s): **Catégorie** is equal **Default Category > Bottoms > Skirts**.
5. Under **Rule-based recommendations**, turn on **Activate**. Condition(s): **Catégorie** is equal **Default Category > Accessories > Belts**.
6. Click **Create**.
7. **After:** reload the cart. A suggestion strip shows the four belts: Stretch Belt With Leather
   Clasp, Thin Leather Braided Belt, Thick Leather Braided Belt, Laser Cut Stretch Belt.
8. Replace the skirt with **Pomona Skirt** - the same four. Any skirt gets them.

**Point out:** a skirt's product page now shows the belts too. With no related-products rule, the
product page falls back to cross-sell.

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

1. Open the top category, [Default Category](https://demo.gally.dev/example/com_en/category/cat_2), and look at the filters of the whole catalogue (85
   products): Category, Price, Availability, Color, Material, Date_of_manufacture.
   Skip the last one: it shows a raw code.
   Manufacture_location is not there: its filter comes back as one distance range, 200 km and
   more, with 84 products, so the shop hides it.
2. Open [Tops](https://demo.gally.dev/example/com_en/category/cat_8) (24 products). Added: Size and Style.
3. Open [Accessories > Jewelry](https://demo.gally.dev/example/com_en/category/cat_5) (14 products). No Size, no Style: jewellery has neither.
4. Open [Accessories > Belts](https://demo.gally.dev/example/com_en/category/cat_4) (4 products). Size is back - every belt has a size - but no Style
   and no Brand. Color is gone too: all four belts are Cocoa.

**Point out:** the 90 % rule of step 2.8 at work. Nobody configured these filters: Gally picks
them for every page, search and filter.

Do not open Accessories itself here: step 2.8 forced the Brand filter there.

### 3.2 Counts that stay complete

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** If ticking a filter hides the other choices, the shopper has to go back to compare.
> - **What it does:** The ticked filter keeps every value with its full count. The other filters count only the selection.
> - **Impact:** Shoppers combine choices freely and always see where the products are.
> - **Say it:** "Tick a brand, and the other brands are still there with their counts."

1. Open [Tops](https://demo.gally.dev/example/com_en/category/cat_8) (24 products).
2. In **Material**, tick **Cashmere**.

**You should see:**

- 4 products: Rosalina, Sabina Hooded, Helena Cardigan, Echo Sweater.
- The Material filter still lists every material with its full count: Cotton 15, Rayon 6,
  Acrylic 4, and the others. Tick a second one and the products add up.
- Style now counts only the cashmere tops: Long Sleeve 3, Open Front 3.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `skrit` - 13 results, the same first three as `skirt`: Johanna, Rowena, Pomona. The
   sale boost of step 2.4 lifts Johanna Skirt to first.
2. Search `earings` - 8 results, the same first three as `earrings`.
3. Search `kardigan` - the 7 cardigans: Helena, Carina, Phoebe and the others.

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

1. Search `lace` - 6 products.

**You should see:**

- First, the three with "Lace" in their name: Liana Lace Shorts, Corina Lace-Back Sweater, Emilia
  Cropped Lace Top.
- Last, the three that mention lace only in their description: Anna Draped Top, Cora Open-Back
  Tank, Jillian Top.

None of the six is on sale, so the boost of step 2.4 does not change this order.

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

1. Type `dre` and wait - do not press Enter. The popular searches section: "hot weather dress", "summer dress", "cocktail dress"
   and others.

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

1. Type `dress` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 18 products.
3. Switch from **Products** to **Articles**. 27 articles, led by "The Cocktail Dress Code, Decoded" and "Finding Your Dress Size Online".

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

1. In the shop, click the **Gally Insights** button, bottom left. The panel lists the events
   the shop sent.
2. In the back office, reopen [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), COM Catalog in English, as in
   [1.1](#11-the-search-usage-dashboard). The searches made during the demo add to the counters. `jumper` and `office`, searched in
   steps 2.1 and 2.2 before their rule existed, can now show under **0 result search terms**: the
   table records past searches, even once a rule has fixed them.
3. Reopen [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results) and replay the requests of [1.3](#13-the-results-screen). `dress` and `tank` now
   show the sale boost of step 2.4, `jumper` finds the 8 products of step 2.1, and Default Category
   shows **(1 pinned)**.

**Careful:** events are processed every minute, but the delay before the dashboard shows them was
not measured. Run a few searches before the demo rather than counting on it live.

**Point out:** the merchant checks here that a change did what they meant, and sees the next
search to fix.

---

## If something looks wrong

- **A search shows results where the guide says 0** - the previous demo was not reset, or step
  2.3 is already done. Check [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid) and [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector
  search.
- **The sort did not change** - reload with F5.
- **The popup shows no articles or no suggested searches** - the shop window is 768 pixels wide
  or less, so the popup uses tabs. Widen the window, or click **Blog** or **Suggestions**.
- **A boost changes nothing** - check the search term. Each boost step names the term to use.
- **The cart strip does not appear** - check that a skirt, not another product, is in the cart.

## What cannot be shown live

Some settings apply only after the catalog is reindexed. On the demo stack a reindex means
reloading all sample data, which also erases every change of this demo. Each one is explained,
without clicking, in the step on the same subject:

- vectorised attributes and their prompts - step [2.3](#23-answer-searches-nobody-planned-for)
- using the category name in product search - step [2.2](#22-create-an-expansion)
- making an attribute sortable - step [2.7](#27-change-a-categorys-default-sort)
- searchable attributes, search weight, spellcheck, span queries, analyzer - step [2.9](#29-add-an-attribute-to-the-search-box)
- relevance settings (they apply at once, but part 3 relies on the defaults) - step [3.3](#33-typos-and-sound-alikes)

## What is the storefront, not Gally

Do not present these as Gally features:

- hiding a filter that has a single value
- the categories in the search box popup (a text match done in the browser)
- colour swatches, "show more" after five options, the popup waiting for two characters
- the availability rule and the disabled "add to cart" button
- upsell: the product page has an upsell strip, but Venia has no upsell rule, so it stays hidden

## Things to avoid in this shop

The results below are those of the starting state. After step 2.3, a search that found nothing
returns the vector search list instead.

- **Demoing in French** - the product texts are English there too, and the search box has no
  suggested searches.
- **The last filter of the top category** - it shows a raw code, "Date_of_manufacture".
- **Searching `jewelry`** - it returns 0, although a category has that name.
- **Promising a size order** - no sort mode lists XS, S, M, L, XL in that order.
- **Suggested searches beyond dresses** - the history holds dress searches, "shoes", which this
  shop does not sell, and a few searches about the terms of sale ("terms of sale", "sale
  conditions").

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo) - delete "Demo jumper" and "Demo office".
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, COM English Catalog - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo) - delete "Demo sale"; `Legacy - Tank products first, in Dresses and searches with dress` request types back to
   **Category listing** and **Search result** only.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Default Category**) - Karena Halter Dress **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Default Category > Accessories > Jewelry** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), **Default Category > New Products** - Virtual category **off**, rule cleared.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=accessory_brand), Categories panel, **Default Category > Accessories**, Marque - Display **Auto**, no position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=accessory_brand) - Marque, Displayed in autocomplete **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo) - delete "Demo related" and "Demo cross-sell".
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
