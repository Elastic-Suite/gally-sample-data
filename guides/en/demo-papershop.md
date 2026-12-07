[Français](../fr/demo-papershop.md)

# Gally demo guide - back office and storefront

> Demo script. For this shop's facts and numbers, see [`catalog-papershop.md`](catalog-papershop.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Stationery (`papershop_en`), the English shop of the Stationery catalog: stationery, books and furniture, in English.
  Its facts and references are in [`catalog-papershop.md`](catalog-papershop.md).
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

1. Open the shop: `https://demo.gally.dev/example/papershop_en`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `crime novel` - **0 results**
   - [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap%202.1%20en): "Demo pap 2.1 en: crime novel = detective novel" is **disabled**
   - search `school` - **0 results**
   - search `set up my home office` - **0 results**
   - the homepage row "Our selection" starts with Graphite pencil Tourbière
   - the prepared "Demo" rules of steps 2.2, 2.5, 2.11 and 2.12 are **disabled**: [Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap%202.2%20en), [Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap), [Recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap)

   If any of these differ, a previous demo was not undone. Go to [Reset](#reset) first.

Good to know:

- **A change shows when you reload the shop page.** Nothing is cached between the shop and Gally.
- **Three things need a full reload (F5):** the sort options, the category menu and the list of
  shops. The shop reads them once per browser tab.
- **Back office labels are in English** in this guide, as the back office shows them. Attribute
  names are the exception: the back office shows the catalog's default labels, which are in
  French (Pays de fabrication, Matières durables, Exclusivité, Promotion). The guide gives the
  English name the shop shows next to them.
- **The French demo items are for the French shop.** The thesaurus list also shows "Demo pap 2.1
  fr" and "Demo pap 2.2 fr". They apply to the French shop only. Leave them as they are.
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
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `stories` | titles ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `fou` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `paper` | products and articles from one search box |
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
Configurations, and **Localized catalog** on Results. Here, always pick Stationery, in
English ("Stationery - Stationery (en)" in a list of localized catalogs). Where a screen asks for a
locale, pick English: the default sort and the virtual category are saved per language.

### 1.1 The Search usage dashboard

Open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage). Pick **Stationery** in **Choose a catalog**, then **English** in
**Choose a locale**. Leave **Period** empty: the dashboard then counts the whole history.

- **Choose a locale** starts on **All locales**, which mixes French, English and German searches.
  Pick English before you comment on a number.
- **The history ships with the sample data.** It was generated, not recorded from real shoppers,
  so the screen has something to show on a fresh stack. Your own searches during the demo add to
  it.

What is on screen, top to bottom:

| Widget | What it counts | What to say, with Stationery's numbers |
|---|---|---|
| 9 counters:<br>**Searches**<br>**Category views**<br>**Product views**<br>**Products added to cart**<br>**Sales**<br>**Unique visitors**<br>**Sessions**<br>**Sessions with search**<br>**Searches per session** | the events the shop sent, and the visits they belong to | 66 searches, 206 product views, 46 add-to-carts, 118 sessions.<br><br>**Sessions with search** reads 55.93 %.<br><br>**Category views** and **Sales** read 0<br><br>see Careful below |
| **Popular search terms** | the 10 searches made in the most sessions, counting only searches that found something.<br><br>Columns:<br>Term<br>Sessions<br>Unique visitors<br>**Nb results (avg.)**<br>**Conv. rate** | desk lamp, science & nature, austen, fountain pen first.<br><br>**Conv. rate** is the share of the sessions with that search that ended in an order |
| **0 result search terms** | the searches that found nothing, by number of sessions | crime novel first, 7 sessions, then jigsaw puzzle, school bag, gift card<br><br>see the note below |
| **Sessions with and without search** | a donut chart of the two shares | the same split as the counter, as a picture |
| **Conversion rate** | three bars: Global, With search, Without search | sessions with a search convert about twice as often as sessions without one: 22.73 % against 11.54 %.<br><br>No value is printed on the bars |

**The 0 result table is where step 2.1 starts.** `crime novel` tops it, with 7 sessions: shoppers
use a word the catalog does not. Step 2.1 fixes exactly this search, and its **Create thesaurus**
button leads to Search > Thesaurus, the screen step 2.1 uses. The other words in it - jigsaw puzzle,
school bag, gift card - are things the shop does not sell, so a synonym would be the wrong answer:
the table also tells the merchant what shoppers expected to find. The step 2.2 word, `school`, is
not in the history.

**Careful:**

- **Category views** and **Sales** read 0 in this shop. Its history holds no category views, and
  its orders carry no order number, which is what **Sales** counts. The conversion figures still
  work: they count the sessions that placed an order. Do not point at the Sales counter.
- **Nb results (avg.)** comes from the shipped history, not from today's catalogue. Do not compare
  it with a live search.

**Point out:** the suggested searches of step 3.5 come from the same data. Gally filters them: no
typos, no search that found nothing, nothing older than 180 days.

### 1.2 What is already switched on

The Boosts and Thesaurus grids are not empty when the demo starts. Stationery ships one boost and
one thesaurus for the English shop, both switched on before you touch anything. They already shape some of the
results you will show. Name them during the tour, or the audience will credit a ranking to the
wrong step.

| Rule (as named in the grid) | Kind | What it does | Where you see it | Steps that meet it |
|---|---|---|---|---|
| `pap: eco products first in Sélection éco-responsable` | boost | lifts the eco-friendly products | the category Sélection éco-responsable, and the results page of a search containing "paper"<br><br>not the popup.<br><br>Search `paper`: 42 results, 35 of them eco, the first eleven all eco | 2.4 and 2.5 add boosts of their own, part 4 |
| `pap en: planner = diary` | synonym | `planner` finds the diaries, and the other way round | search `planner`: 8 results, all Diary products | 2.1 turns on the same kind of rule |
| `pap fr: calepin = carnet`, `pap fr: carnet + cahier, bloc` | synonym, expansion | French shop only | nothing here: each language has its own thesaurus | - |

The grids also hold switched-off rules named `Demo pap 2.x ...`, in French and English. Steps 2.1,
2.2, 2.4 and 2.5 turn the English ones on. Leave them as they are during the tour: delete or
explain one now, and its step has nothing left to show.

**Point out:** everything in this demo is done here, by the merchant, and shows in the shop on the
next reload. No developer and no reindex.

### 1.3 The Results screen

Open [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results). Fill in **Localized catalog** (Stationery, English), **Request type**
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
| Search result, `planner` | 8 Diary products, no boost mark, scores around 8.8 | the shipped synonym `planner = diary` (1.2).<br><br>No product carries the word planner, so the scores stay low |
| Search result, `crime novel` | **No products were found** | no rule yet.<br><br>After step 2.1, the five Sherlock Holmes books, with no mark |
| Search result, `edition` | 69 books, no boost mark | nothing applies yet.<br><br>After step 2.5, the books on promotion carry a mark |
| Search result, `paper` | 42 products, most of the first rows marked **x2 ( 1 boost)**: the eco products | the shipped eco boost (1.2) also covers searches containing "paper" |
| Category listing, Sélection éco-responsable | 104 products, every row marked **x2 ( 1 boost)** | the shipped eco boost.<br><br>The category holds only eco products, so every row gets it |
| Category listing, Stationery (the top category) | **(0 pinned)** | nothing pinned yet.<br><br>After step 2.6, **(1 pinned)**: Reading armchair Pigeonnier, with a pin on its image |

**Careful:** the **Category** tree lists every catalog's categories, with names in mixed
languages: English, German and French side by side, such as Printer paper, Zeichenpapier and
Sélection éco-responsable. It does not filter as you type. Expand the tree by hand before the demo, so
you know where to click.

**Point out:** this is the ranking explained before any change. Each step of part 2 moves it, and
this screen proves it - part 4 comes back to it.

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

1. **Before:** search `crime novel` - **0 results**. Shoppers say crime novel, the catalog says
   detective novel. Both name the same kind of book.
2. **Back office:** open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), choose Stationery, in English. In
   **0 result search terms**, `crime novel` is first: 7 sessions. Say: "This is the shop's most
   frequent lost sale."
3. Click **Create thesaurus** under the table. The thesaurus list opens. The synonym
   **Demo pap 2.1 en: crime novel = detective novel** is already there, but disabled.
4. Open it, set **Enable** to on, save.
5. **After:** search `crime novel` - **5 results**, the five Sherlock Holmes books. Search
   `detective novel` - the same 5, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- A broad word that should bring narrower ones (`seat` for chairs and armchairs) is not a
  synonym. As a synonym, `chair` would also bring armchairs. That is an expansion - next step.
- Do not use a thesaurus to translate (`pen` = `stylo`). Each language has its own catalog and
  its own thesaurus.
- The thesaurus matches the exact words: `crime novels`, in the plural, still finds nothing.
  `a crime novel` finds the same 5 books.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `school` - **0 results**.
2. **Back office:** [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap%202.2%20en). Open **"Demo pap 2.2 en: school + exercise book, pencil, ..."**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Stationery (en)
   - Thesaurus type: **Expansion**
   - Reference term: `school`
   - Expansion terms: `exercise book`, `pencil`, `pen`, `diary`
3. Turn on **Enable**. Save.
4. **After:** search `school` - **46 results**, all stationery: graphite pencils first, then
   diaries, fountain pens and inks, exercise books, sketchbooks.

**Point out:** an expansion goes one way. `school` brings pencils; `pencil` does not bring
anything else. This is how a merchant prepares a season, or makes a broad word bring the
narrower ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in product search**. Today
> `thriller` finds nothing, although the category "Crime & thriller" exists. With this setting and
> a reindex, the category name would become a search word and the crime books would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `set up my home office` - **0 results**. Same for `organise my schedule`
   and `spooky stories`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Stationery, in English.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `set up my home office` - desks first, then a desk chair
   - `organise my schedule` - calendars first
   - `spooky stories` - Tales of Mystery and Imagination, Children's and Household Tales, then
     other collections of tales

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use only these three phrases. Some others give odd first results.
- The count shows 100 results (101 for `spooky stories`), ranked by closeness. 100 is the **K
  value** of the same form, not a number of relevant products. Talk about the first row, not the
  number.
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

1. **Before:** search `sketchbook`. Two sketchbooks carry the black **Exclusive** badge: Sketchbook
   Pigeonnier is 7th, Sketchbook Vasque 8th - the last two.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap%202.4). Open **"Demo pap 2.4: exclusives first"**. It is shipped
   disabled. Its rule reads the **Exclusivité** attribute (Exclusive in the shop).
3. Turn on **Enable**. Save.
4. **After:** search `sketchbook` - the two exclusive sketchbooks are 1st and 2nd.
5. Search `pen` - Fountain pen Marelle, an exclusive, goes from 3rd to 1st.

**Point out:**

- A rule can wait, disabled or with dates, and go live at the right time.
- The shop's badge and the boost rule read the same attribute. The merchant marks a product as
  exclusive, and both follow.

**Careful:** this boost applies to every search. On `pensil` (step 3.3), the two exclusive
sketchbooks also show up, 8th and 9th, right after the seven pencils.

### 2.5 Enable a prepared promotions boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `edition` - 69 books. Only two of the first eight have the **On Sale** badge:
   Meditations, 3rd, and Italian Journey, 5th.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap%202.5). Open **"Demo pap 2.5: promotions first"**. It is
   shipped disabled. It is set to:
   - Localized catalog(s): Papeterie (fr), Stationery (en), Schreibwaren (de)
   - Request type: **Search result**, All search terms
   - Virtual rule: **Attribute condition**, **Promotion** (On sale in the shop) is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `edition` - **all eight** first books are on promotion: Meditations,
   Italian Journey, Les Misérables, The Purloined Letter, and others.
5. Search `desk` - the desks on promotion come first too: Desk Lisière, Desk Passerelle, Desk
   Bastide.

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

1. **Before:** the homepage row "Our selection" shows Graphite pencil Tourbière, Rollerball
   Lucarne, Rollerball Colline.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Stationery and the English locale.
4. Select the **top category** (**Stationery**) of the tree.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Reading armchair Pigeonnier, 88 cm** (`PAP-MOB-FAU-004`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The armchair opens the "Our selection" row.

**Point out:** the homepage row is the whole catalog in its merchandised order. The merchant
decides what greets the shopper.

### 2.7 Change a category's default sort

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** One sort order does not suit every category: new books, cheap supplies, best sellers.
> - **What it does:** Sets, per category, the order a page opens with.
> - **Impact:** Each category opens on what sells it best.
> - **Say it:** "Each category opens sorted the way its shoppers buy."

1. **Before:** open [Furniture > Desks & tables > Desks](https://demo.gally.dev/example/papershop_en/category/cat_pap_40). Desk Pigeonnier (€829) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), with the English locale, select **Stationery > Furniture > Desks & tables > Desks**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
   The sort is saved for the English shop only.
4. **After:** reload the shop with **F5**. Desks opens cheapest first: Passerelle €189, Guéret
   €249, Colombage €329, and Pigeonnier last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an attribute into a sort
> option in the shop, for example the page count of a book. The option would appear at once,
> but the sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** the whole catalog has no "Sustainable materials" filter. Only 160 of 250 products
   have this attribute. By default, Gally shows a filter only when at least 90 % of the products
   on the page have that attribute, and it recomputes this for every page, search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=pap_is_eco). In the **Categories** panel on the left, under **By
   category**, select the top category **Stationery**.
3. On the **Matières durables** row (Sustainable materials in the shop):
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Sustainable materials" is the first filter, with a single **Yes** box.

**Point out:** Gally hid it by default. The merchant decided sustainability sells, and put it
first. The setting is made on this category, for every language of the shop.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `exercise book`. A single section, Brand.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=pap_origin).
3. On **Pays de fabrication** (Country of manufacture in the shop), tick **Displayed in
   autocomplete**. The box is saved at once, with no Save button.
4. **After:** type `exercise book` - a new section Country of manufacture: France 4, Germany 1,
   Poland 1.
5. Type `lamp` - the same section, with Italy first: Italy 5, France 3, Poland 3. The values
   follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `exercise book` puts France first, `lamp` Italy.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - the words of this attribute are searched. If **Pays de fabrication** were
>   searchable, `poland` would find the Polish desks.
> - **Search weight** - how much a match in this attribute counts. Example: `darwin` finds the
>   books by Charles Darwin. Give the author attribute more weight, and a match on the author
>   counts more than a match in the description.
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

1. **Before:** open [Made in France](https://demo.gally.dev/example/papershop_en/category/cat_pap_55), the last item of the top menu. The page is
   empty: "0 products in this category", then "No products found". Say: "The merchant
   created the shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), with the English locale, select **Stationery > Made in France**.
3. Turn on **Virtual category**. The rule appears, already filled in: **Pays de fabrication**
   (Country of manufacture) is equal **France**. Say: "The merchandiser prepared the rule.
   Switching it on is all it takes."
4. Save. If the first save returns an error, save again. The setting is saved for the English
   shop only.
5. **After:** reload. **92 products** from the whole shop, all made in France: Rollerball
   Fontenay, Rollerball Guéret, Fountain pen Pigeonnier first. 30 stationery items, 46 books,
   16 pieces of furniture.

**Point out:**

- The shop already has one such category: "Sustainable selection".
- The rule keeps the category up to date: a product made in France joins it on its own.

### 2.11 Enable prepared related products for a whole category

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Setting related products by hand, one product at a time, does not scale.
> - **What it does:** One rule gives related products to every product of a category.
> - **Impact:** Every product page suggests something, for the work of one rule: more pages viewed, bigger baskets.
> - **Say it:** "One rule, and every product in the category recommends others."

1. **Before:** open [Pride and Prejudice](https://demo.gally.dev/example/papershop_en/product/PAP-LIV-CLA-001) (`PAP-LIV-CLA-001`). The "On the same shelf" strip
   shows six new arrivals: the generic fallback every product gets, since classics have no
   related-product rule of their own. Below it, "Our finest pieces" shows pricier classics: Les
   Misérables, Great Expectations, Moby-Dick.
2. **Back office:** [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap%202.11). Open
   **"Demo pap 2.11: related within Littérature classique"**. The name keeps the French
   category name: the rule is shared by the three languages. It is shipped disabled. It is set to:
   - Localized catalog(s): Papeterie (fr), Stationery (en), Schreibwaren (de)
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Category** is equal
     **Stationery > Books > Fiction & literature > Classic literature**
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the book. The strip shows six other classics: Les Misérables, Madame Bovary,
   Wuthering Heights, Great Expectations, Moby-Dick, The Metamorphosis.
5. Open **Moby-Dick** - it gets six classics too, without Moby-Dick itself.
6. Open **The Hound of the Baskervilles**, a detective novel - nothing changed.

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

1. **Before:** add [Fountain pen Encrier](https://demo.gally.dev/example/papershop_en/product/PAP-PAP-PLU-001) (`PAP-PAP-PLU-001`) to the cart and open the cart. The
   "To slip into your bag" strip shows eight eco-friendly exercise books and sketchbooks:
   fountain pens have no cross-sell rule, so the cart fallback fills it. Say: "By default, our
   shop pushes responsible products."
2. **Back office:** [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap%202.12). Open
   **"Demo pap 2.12: cross-sell Stylos plume to Encres & recharges"**. Its name keeps the French category names too. It is shipped disabled. It is set to:
   - Localized catalog(s): Papeterie (fr), Stationery (en), Schreibwaren (de)
   - Applied to: **Cross-sell**
   - Source rule engine: **Category** is equal **Stationery > Paper & writing > Writing instruments > Fountain pens**
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine: **Category** is equal **Stationery > Paper & writing > Writing instruments > Inks & refills**
3. Turn on **Enable**. Save.
4. **After:** reload the cart. The "To slip into your bag" strip shows the seven inks: Fountain
   pen ink Bleu Frimaire, Noir Ardoise, Sauge Clairière, and the others. The eighth place keeps
   an eco-friendly exercise book from the fallback.
5. Replace the pen with **Fountain pen Sillage** - the same seven inks. Any fountain pen gets them.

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

1. Open the top category, [Stationery](https://demo.gally.dev/example/papershop_en/category/cat_pap_1). First comes Sustainable materials, the filter forced
   in step 2.8. The others are Gally's choice: Category, Price, Availability, New, On sale,
   Brand, Country of manufacture.
2. Open [Paper & writing](https://demo.gally.dev/example/papershop_en/category/cat_pap_2). Three filters are added: Material, Colour and Exclusive.
   Sustainable materials is still there, but after Colour: the step 2.8 setting applies to the
   top category only, and here the 90 % rule shows it.
3. Open [Books](https://demo.gally.dev/example/papershop_en/category/cat_pap_20). The stationery filters are gone. Five book filters are added: Size, Binding,
   Author, Page count, Year of publication.
4. Open [Paper & writing > Notebooks & journals > School exercise books](https://demo.gally.dev/example/papershop_en/category/cat_pap_4) (8 products). Paper weight (gsm) and Ruling appear.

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

1. Open [Paper & writing](https://demo.gally.dev/example/papershop_en/category/cat_pap_2) (90 products).
2. In **Brand**, tick **Papeloup** - 17 products.

**You should see:**

- Only the 17 Papeloup products.
- The Brand filter still lists every brand with its full count: Verso 24, Papeloup 17, Lumen
  Atelier 12, Feuillet 10, and so on. The shopper can add a second brand.
- Colour and the other filters now count only Papeloup products: Sage green 6, Terracotta 6,
  Grey 3, and so on. Colour shows colour dots: hover a dot to see its count.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `calender` - the 6 calendars come back.
2. Search `pensil` - the same 15 results as `pencil`.
3. Search `kalendar` - the 6 calendars again. The first two, Calendar Clairière and Calendar
   Tramontane, are on promotion, lifted by the boost of step 2.5. The 3rd, Calendar Ardoise, is
   exclusive, lifted by the boost of step 2.4.
4. Search `filosofy` - the 7 philosophy books. The first one is on promotion: On the Genealogy
   of Morality.

**Point out:**

- Steps 1-2 are typo tolerance.
- Steps 3-4 change the first letter (`k` for `c`, `f` for `ph`), which typo tolerance never
  does. They work because the words sound alike (phonetic matching).
- In steps 3 and 4, phonetic matching found the products, and the merchant's boosts still
  apply on top of it.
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

1. Search `stories` - 10 books.

The promotion boost of step 2.5 applies to every search, but it does not beat the name here:
The Purloined Letter is on promotion and still comes after the eight titles.

**You should see:**

- First, the eight books whose name says "collected short stories": Day and Night Stories,
  Woodcock Tales, A Country Doctor, and others.
- Then The Purloined Letter, on promotion.
- Last, The Murders in the Rue Morgue. These two mention a "detective story" only in their
  description.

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

1. Type `fou` and wait - do not press Enter. Section **Popular search terms**: "fountain pens", "fountain pen".

In a narrow window, the suggested searches are under the **Suggestions** tab.

**Point out:** the suggested searches come from what shoppers really searched in this shop. Nobody
wrote them. `cri` suggests nothing: "crime novel" is a real search, but it found nothing, so
Gally leaves it out.

### 3.6 One search box, several kinds of content

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Guides and articles live apart from the products, in another search or none.
> - **What it does:** One search covers products, categories and content pages, each ranked its own way.
> - **Impact:** Content that helps the shopper choose is found from the same box, and leads to products.
> - **Say it:** "One search box for products, categories and articles."

1. Type `paper` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 42 products.
3. Switch from **Products** to **Articles**. 4 articles, led by "Does recycled paper really go through a printer" and "Paper weight, and why 80 gsm is not always enough".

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

1. In the shop, click the **Gally Insights** button, bottom left. The panel "What Gally knows"
   lists the events the shop sent.
2. In the back office, reopen [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), Stationery in English, as in
   [1.1](#11-the-search-usage-dashboard). The searches made during the demo add to the counters. `crime novel` still tops
   **0 result search terms**, although it now finds the five Sherlock Holmes books: the table shows
   past searches, not today's catalogue. Only new searches would move it down.
3. Reopen [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results) and replay the requests of [1.3](#13-the-results-screen). `crime novel` now finds
   the books of step 2.1, `edition` shows the promotions boost of step 2.5, and Stationery shows
   **(1 pinned)** after step 2.6.

**Careful:** events are processed every minute, but the delay before the dashboard shows them was
not measured. Run a few searches before the demo rather than counting on it live.

**Point out:** the merchant checks here that a change did what they meant, and sees the next
search to fix.

---

## If something looks wrong

- **A search shows results where the guide says 0** - the previous demo was not reset, or step
  2.3 is already done. Check [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap) and [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector
  search, for Stationery in English.
- **The sort did not change** - reload with F5. Check that the English locale was chosen on
  Categories.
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

- **Searching a category name** - `thriller` returns nothing, although the category "Crime &
  thriller" exists. `classic` is safe: it finds 12 books.
- **Dragging the price filter** - its range is wrong. Use the price sort instead.

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap) - disable ["Demo pap 2.1 en: crime novel = detective novel"](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap%202.1%20en) and
   ["Demo pap 2.2 en: school + exercise book, pencil, ..."](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20pap%202.2%20en).
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Stationery in English - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap) - ["Demo pap 2.5: promotions first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap%202.5) and ["Demo pap 2.4: exclusives first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20pap%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Stationery**) - Reading armchair Pigeonnier **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Stationery > Furniture > Desks & tables > Desks** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Stationery > Made in France** - Virtual category **off**. Keep the rule: it is part of the starting state.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=pap_is_eco), Categories panel, top category (**Stationery**), Matières durables - Display **Auto**, no
   position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=pap_origin) - Pays de fabrication, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap) - ["Demo pap 2.11: related within Littérature classique"](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap%202.11) and ["Demo pap 2.12: cross-sell Stylos plume to Encres & recharges"](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20pap%202.12) **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was measured on 2026-12-11 on a local stack, on the English
shop `papershop_en`: the steps of part 2 in this order through the back office API, each change
kept, part 3 measured with all of them in place, then everything undone. The shop labels, strip
titles and displayed counts were read on the English storefront with Playwright. Some "before"
states were not measured that day, because a setting shared with the French shop was already on:
the homepage row before the pin of step 2.6 (read from the order behind the pinned product), and
the top category before step 2.8 and the strips before steps 2.11 and 2.12 (taken from the
measurement of 2026-12-10). The other sample shops are described in their data sheets - see [`README.md`](README.md).
