[Français](../fr/demo-fashion.md)

# Gally demo guide - Fashion

> Demo script. For this shop's facts and numbers, see [`catalog-fashion.md`](catalog-fashion.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Fashion (`fashion_en`), the English shop of the Fashion catalog: women's and men's
  clothing, shoes, sportswear, accessories and jewellery, in English. Its facts and references are
  in [`catalog-fashion.md`](catalog-fashion.md). The French guide runs on the French shop, with
  French search words.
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

1. Open the shop: `https://demo.gally.dev/example/fashion_en`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `pantyhose` - **0 results**
   - search `nye` - **0 results**
   - the homepage row "Our selection" starts with Draped jersey evening gown Muse

   In the back office, the "Demo fsh 2.x" items ship disabled. This guide uses six of them: two
   English thesauri in
   [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh), two in [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh), two in
   [Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh). The two "fr" thesauri belong to the French guide: leave them disabled.

   If any of these differ, a previous demo was not undone. Go to [Reset](#reset) first.

Good to know:

- **A change shows when you reload the shop page.** Nothing is cached between the shop and Gally.
- **Three things need a full reload (F5):** the sort options, the category menu and the list of
  shops. The shop reads them once per browser tab.
- **Back office labels are in English** in this guide, as the back office shows them.
- **Pick the English shop wherever the back office asks.** In a list of localized catalogs it is
  "Fashion - Fashion (en)": catalog Fashion, shop Fashion. On a screen with a locale choice, pick
  English. Sorts, virtual categories and pins are saved per language.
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
| [2.1](#21-enable-a-prepared-synonym) | back office | enable a prepared synonym | 0 results become the tights |
| [2.2](#22-enable-a-prepared-expansion) | back office | enable a prepared expansion | 0 results become 27 evening pieces |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | short phrases find sunglasses, running wear, rainwear |
| [2.4](#24-enable-a-prepared-boost) | back office | enable a prepared boost | leather moves up, labelled |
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
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `cashmere` | names ranked above descriptions |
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
Configurations, and **Localized catalog** on Results. Here, always pick Fashion, in
English ("Fashion - Fashion (en)" in a list of localized catalogs).

### 1.1 The Search usage dashboard

Open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage). Pick **Fashion** in **Choose a catalog**, then **English (United States)** in
**Choose a locale**. Leave **Period** empty: the dashboard then counts the whole history.

- **Choose a locale** starts on **All locales**, which mixes French, English and German searches.
  Pick English before you comment on a number.
- **The history ships with the sample data.** It was generated, not recorded from real shoppers,
  so the screen has something to show on a fresh stack. Your own searches during the demo add to
  it.

What is on screen, top to bottom:

| Widget | What it counts | What to say, with the English shop's numbers |
|---|---|---|
| 9 counters:<br>**Searches**<br>**Category views**<br>**Product views**<br>**Products added to cart**<br>**Sales**<br>**Unique visitors**<br>**Sessions**<br>**Sessions with search**<br>**Searches per session** | the events the shop sent, and the visits they belong to | **Sessions with search** reads 64.65 %: most visitors use the search box, so it is worth tuning |
| **Popular search terms** | the 10 searches made in the most sessions, counting only searches that found something.<br><br>Columns:<br>Term<br>Sessions<br>Unique visitors<br>**Nb results (avg.)**<br>**Conv. rate** | dress first, then black dress and sandals.<br><br>**Conv. rate** is the share of the sessions with that search that ended in an order |
| **0 result search terms** | the searches that found nothing, by number of sessions | pantyhose, bikini, nye, onesie<br><br>see the note below |
| **Sessions with and without search** | a donut chart of the two shares | the same split as the counter, as a picture |
| **Conversion rate** | three bars: Global, With search, Without search | sessions with a search convert at least twice as often as sessions without one.<br><br>No value is printed on the bars |

**The 0 result table is where part 2 starts.** `pantyhose` and `nye` are the two words steps 2.1
and 2.2 are about to fix: today both return 0 in the shop. Its **Create thesaurus** button opens
Search > Thesaurus, the screen of those two steps. `bikini` and `onesie` stay without a result
until step 2.3. Say it that way: this is where the merchant spots what to fix next.

**Careful:** **Nb results (avg.)** comes from the shipped history, not from today's catalogue:
`dress` shows 18 there, against 45 products in a live search. Do not compare the two.

**Point out:** the suggested searches of step 3.5 come from the same data. Gally filters them: no
typos, no search that found nothing, nothing older than 180 days.

### 1.2 What is already switched on

The Boosts and Thesaurus grids are not empty when the demo starts. The English shop has one boost
and one synonym switched on before you touch anything. They already shape some of the results you
will show. Name them during the tour, or the audience will credit a ranking to the wrong step.

| Rule (as named in the grid) | Kind | What it does | Where you see it | Steps that meet it |
|---|---|---|---|---|
| `fsh: sale items first in Dresses & Jumpsuits` | boost | lifts the products on sale | the Dresses & Jumpsuits category, and the results page of a search containing "dress" or "robe"<br><br>not the popup | 2.5 adds a second rule on top, part 4 |
| `fsh en: sweater = jumper` | synonym | the two words find each other, in both directions | search `sweater` or `jumper`: the same 17 products | 2.1 builds the same kind of rule |
| `fsh fr: ...` and `fsh de: ...` | synonym, expansion | the French and German shops' own rules | nothing here: each applies to one localized catalog | - |

The grids also hold rules named `Demo fsh 2.x ...`, switched off. Steps 2.1, 2.2, 2.4 and 2.5 turn
them on: do not delete them, and do not explain them before their step.

**Point out:** the switched-on rules are the merchant's history, not a demo trick. Part 2 adds to
them; the reset switches off only what the demo turned on.

### 1.3 The Results screen

Open [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results). Fill in **Localized catalog** (Fashion - Fashion (en)), **Request type**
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
| Search result, `dress` | 45 products.<br><br>The first five are all marked **x2 ( 1 boost)**.<br><br>Click Striped shirt dress Rivage: 66.37, then 132.73 after the boost | the shipped sale boost (1.2).<br><br>After step 2.5, new products carry a boost too |
| Search result, `sweater` | Oversized knit sweater dress Hygge first at 134.7, then the jumpers at 8.8, no boost mark | the shipped synonym `sweater = jumper`: the jumpers do not carry the word, so they score far lower |
| Search result, `pantyhose` | **No products were found** | no rule yet.<br><br>After step 2.1, the 4 products of the synonym, with no mark |
| Search result, `clutch` | 6 products, Festival fringed suede clutch first, no boost mark | the sale boost only fires on "dress".<br><br>After step 2.4, the leather clutches come first, each with a boost mark.<br><br>Search `leather` then too |
| Category listing, Dresses & Jumpsuits | 40 products, the first five marked **x2 ( 1 boost)** | the shipped sale boost also covers the category |
| Category listing, Fashion | **(0 pinned)** | nothing pinned yet.<br><br>After step 2.6, **(1 pinned)**: Essential minimalist white leather trainer, with a pin on its image |

**Careful:** the **Category** tree lists every catalog's categories, with names in mixed
languages, and it does not filter as you type. The shop's top category shows as **Mode**, and
Dresses & Jumpsuits as **Robes & Combinaisons**. Expand the tree by hand before the demo, so you
know where to click.

**Point out:** this is the ranking explained before any change. Each step of part 2 moves it, and
this screen proves it - part 4 comes back to it.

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

1. **Before:** search `pantyhose` - **0 results**. American shoppers say pantyhose, the catalogue
   says tights. Both words name the same product.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.1%20en). Open **"Demo fsh 2.1 en: pantyhose = tights"**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Fashion (en)
   - Thesaurus type: **Synonym**
   - Synonyms: `pantyhose`, `tights`
3. Turn on **Enable**. Save.
4. **After:** search `pantyhose` - **4 results**, the three tights first: Rock fine fishnet tights,
   Everyday 80-denier opaque tights, Rétro polka-dot sheer tights. Then Fleece-lined winter
   leggings Hiver, whose description mentions thermal tights.
5. Search `tights` - the same 4, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- A broad word that should bring narrower ones (`anorak` for down jackets, parkas and
  windbreakers) is not a synonym. As a synonym, `parka` would also bring down jackets. That is an
  expansion - next step.
- Do not use a thesaurus to translate (`robe` = `dress`). Each language has its own catalog and
  its own thesaurus.
- The thesaurus matches the exact word. Keep to single words: `cache-nez`, with its hyphen, did
  not match `écharpe` in a test on the French shop.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `nye` - **0 results**. NYE is how shoppers write New Year's Eve.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.2%20en). Open **"Demo fsh 2.2 en: nye + evening, sequin, ..."**. It is
   shipped disabled. It is set to:
   - Context type: **Localized catalog**, Localized catalog(s): Fashion (en)
   - Thesaurus type: **Expansion**
   - Reference term: `nye`
   - Expansion terms: `evening`, `sequin`, `taffeta`
3. Turn on **Enable**. Save.
4. **After:** search `nye` - **27 results**, evening pieces first: Strapless taffeta evening gown
   Opéra, Sparkle sequinned evening court shoe, Sequin sheath dress Midnight, then evening clutches
   and more evening dresses.

**Point out:** an expansion goes one way. `nye` brings the evening pieces; `sequin` still returns
its own 2. This is how a merchant prepares a season, or makes a broad word bring the narrower
ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in product search**. Today
> `luggage` finds nothing, although the category Bags & Leather Goods > Luggage & Travel exists.
> With this setting and a reindex, the category name would become a search word and the suitcases
> and travel bags would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `wedding guest outfit` - **0 results**. Same for `hiking in the mountains`
   and `keep warm in winter`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Fashion (the English shop).
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `wedding guest outfit` - Impératrice crepe evening gown, Grâce pleated satin midi dress,
     Noblesse velvet evening dress
   - `hiking in the mountains` - Mountain down jacket, Alpine fleece, Altitude micro-fleece,
     Trail softshell
   - `keep warm in winter` - Winter sherpa-lined denim jacket, Winter Run thermal legging,
     Warm-Up zip hoodie

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use a need, not a product name: a word swap belongs in the thesaurus. Try any other phrase
  before the demo: `night out with friends` brings a nightdress, and `bikini` swim shorts, then
  lingerie.
- The count shows about 200 products (measured 2026-12-11). It is not a number of relevant
  products. Talk about the first row, not the number.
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
> - **Problem:** A campaign, such as a leather week, needs some products seen first, on a given day.
> - **What it does:** A boost rule prepared in advance, switched on with one toggle.
> - **Impact:** Campaigns start and stop on time, with no rework.
> - **Say it:** "Prepare your campaign ahead, switch it on the day, switch it off after."

1. **Before:** search `clutch` - 6 products, leather and non-leather mixed: Maharani beaded
   evening clutch is 2nd, Gala draped satin evening clutch 4th. Leather items carry a **Leather**
   label at the top right of the picture.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.4). Open **"Demo fsh 2.4: leather first"**. It is shipped disabled.
3. Turn on **Enable**. Save.
4. **After:** search `clutch` - the four leather clutches take places 1 to 4: Festival,
   Minaudière, Lettre, Wild. The beaded and satin clutches drop to 5th and 6th.
5. Search `boots` - the five leather boots now come first. Moderne stretch sock ankle boot and Rain
   Day rubber rain boot drop from 3rd and 4th to 6th and 7th.

**Point out:** a rule can wait, disabled or with dates, and go live at the right time. The label
and the rule read the same attribute, Leather: what the boost pushes shows on the picture. The
boost adds to relevance, it does not replace it: a leather product that barely matches the search
stays below products that match it well.

**Careful:** use `clutch` or `boots`. On `bag`, nearly every result is already leather, so nothing
visibly moves.

### 2.5 Enable a prepared new-products boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `jean`. Organic regular jeans Natural, with the "New" badge, is 4th. Raw
   selvedge slim jeans Premium, also new, is 10th.
2. **Back office:** open [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.5). Open **"Demo fsh 2.5: new products first"**. It is
   shipped disabled. It is set to:
   - Localized catalog(s): Mode (fr), Fashion (en), Mode (de)
   - Request type: **Search result**, All search terms
   - Virtual rule: **New** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `jean` - the two new jeans are 1st and 2nd.
5. Search `coat` - Wool and cashmere straight coat Parisien goes from 8th to 1st.

**Point out:**

- The shop already has a promotions rule ("fsh: sale items first in Dresses & Jumpsuits") on dresses. This one lifts new
  arrivals - one more rule, on another attribute.
- The edit page has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check a rule before saving it.
- Boosts add up. The LuxeLine boost of step 2.4 is still on: a new LuxeLine product gets both.
  Search `leather` again - Rose mother-of-pearl leather-strap watch and Classique leather belt with
  gold buckle, new and LuxeLine, are now 1st and 2nd, then three new Fiora shoes, then the other
  LuxeLine items.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Our selection" shows Draped jersey evening gown Muse, Guipure lace
   cocktail dress Sublime, Strapless taffeta evening gown Opéra.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Fashion and the English locale.
4. Select the **top category** of the tree, **Fashion**.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin is saved for the language you picked: the French shop does not change.
6. In the product list, find **Essential minimalist white leather trainer** (`FSH-CHA-BA-001`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The trainer opens the "Our selection" row, with its "New"
   badge.

**Point out:** the homepage row is the whole catalogue in its merchandised order. The merchant
decides what greets the shopper.

### 2.7 Change a category's default sort

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** One sort order does not suit every category: new arrivals, cheap basics, best sellers.
> - **What it does:** Sets, per category, the order a page opens with.
> - **Impact:** Each category opens on what sells it best.
> - **Say it:** "Each category opens sorted the way its shoppers buy."

1. **Before:** open [Accessories & Jewelry > Jewelry](https://demo.gally.dev/example/fashion_en/category/cat_fsh_58) (16 products). Éternité cubic zirconia
   rivière necklace (€89.90) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), English locale, select **Fashion > Accessories & Jewelry > Jewelry**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
4. **After:** reload the shop with **F5**. Jewelry opens cheapest first: Summer Ankle gold
   star-and-moon anklet at €15.90, and the Éclat diamond stud earrings at €199.90 last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an attribute into a sort
> option in the shop, for example **Weight**, the weight of a product, in **Bags & Leather Goods**:
> from the Eco Card card holder to the Jet cabin case. The option would appear at once, but the
> sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** open [Accessories & Jewelry](https://demo.gally.dev/example/fashion_en/category/cat_fsh_54). No "Colour" filter: only 28 of the 52 products have
   one (54 %) - belts, sunglasses and hats. By default, Gally shows a filter only when at least
   90 % of the products on the page have that attribute, and it recomputes this for every page,
   search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fsh_color). In the **Categories** panel on the left, under **By
   category**, select **Fashion > Accessories & Jewelry**.
3. On the **Colour** row:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Colour" is the first filter: Beige 15, Burgundy 13, Camel 12, Heather grey
   11, and the others.

**Point out:** Gally hid it by default. The merchant decided colour matters here, and put it first.
The setting applies to this category only, in every language of the shop.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `dress`. A single section, Brand. No length section.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fsh_dress_length).
3. On **Dress length**, tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `dress` - a new section Dress length: Maxi 11, Midi 10, Above the knee 9.
5. Type `evening` - the same section with Maxi 7 first. Type `jeans` - no section: no pair of
   jeans has a dress length. The values follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `jeans` shows no Dress length section, `dress` does.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - this box is ticked for **Dress colour**. That is why `emerald` finds 2
>   dresses, Printed wrap midi dress Dolce and Sequin sheath dress Midnight: the word is
>   in no product name or description, only in that attribute. Try it live: it is a search in
>   the shop, nothing to click here.
> - **Search weight** - how much a match in this attribute counts. Raise **Colour**, and
>   `burgundy` would put the burgundy products above the ones that only mention the colour in their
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

1. **Before:** open [New arrivals](https://demo.gally.dev/example/fashion_en/category/cat_fsh_64), the last item of the top menu. The page is empty:
   no product in this category. Say: "The merchant created the shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), English locale, select **Fashion > New arrivals**.
3. Turn on **Virtual category**. The rule appears, already filled in: **New** is equal **true**.
   Say: "The merchandiser prepared the rule. Switching it on is all it takes."
4. Save. If the first save returns an error, save again.
5. **After:** reload. **36 products** from the whole shop, all with the "New" badge: Draped jersey
   evening gown Muse, Washed linen blouse Côte d'Azur, Ribbed knit column maxi dress Minimaliste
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

1. **Before:** open [Everyday 80-denier opaque tights](https://demo.gally.dev/example/fashion_en/product/FSH-LIN-CC-001) (`FSH-LIN-CC-001`). The "In the same
   spirit" strip shows six bras: tights and socks have no rule of their own, so the shop's general
   rule for Lingerie & Homewear fills the strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh%202.11). Open
   **"Demo fsh 2.11: related within Collants & Chaussettes"**. The name is in French: one rule
   serves the three Fashion shops. Collants & Chaussettes is Tights & Socks. It is shipped
   disabled. It is set to:
   - Localized catalog(s): Mode (fr), Fashion (en), Mode (de)
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Category** is equal
     **Tights & Socks**, under Women > Lingerie & Homewear
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the tights. The strip now shows six other tights and socks: Glamour lace-top
   hold-ups, Rétro polka-dot sheer tights, Highlands merino knee-highs, and more.
5. Open another product of the same category - it gets six too.
6. Open [a legging](https://demo.gally.dev/example/fashion_en/product/FSH-FBA-LE-001) (`FSH-FBA-LE-001`) - nothing changed.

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

1. **Before:** add [Wool-blend cape Élégance](https://demo.gally.dev/example/fashion_en/product/FSH-MAN-CP-001) (`FSH-MAN-CP-001`) to the cart and open the cart. No
   suggestion strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh%202.12). Open
   **"Demo fsh 2.12: cross-sell Capes & Ponchos to Chapeaux & Bonnets"**. Chapeaux & Bonnets is
   Hats & Beanies: the name is in French, as in step 2.11. It is shipped disabled. It is set to:
   - Localized catalog(s): Mode (fr), Fashion (en), Mode (de)
   - Applied to: **Cross-sell**
   - Source rule engine: **Category** is equal **Capes & Ponchos**, under Women > Coats &
     Jackets. The one under Women: Men has a "Coats & Jackets" too.
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine: **Category** is equal **Hats & Beanies**, under Accessories &
     Jewelry.
3. Turn on **Enable**. Save.
4. **After:** reload the cart. The strip "Complete the look" shows the seven hats: a fedora, a
   merino beanie, a baker boy cap, a bucket hat, a beret, a Panama, a cashmere beanie.
5. Replace the cape with [a poncho](https://demo.gally.dev/example/fashion_en/product/FSH-MAN-CP-004) (`FSH-MAN-CP-004`) - the same seven. Any cape or poncho gets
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
> - **Problem:** One filter list for the whole shop is useless: a shoe size filter means nothing on a scarf.
> - **What it does:** Gally picks, for each page, the filters that most of its products have.
> - **Impact:** Relevant filters on every page, with no setup per category.
> - **Say it:** "Nobody configured these filters. Gally picks them for each page."

1. Open the top category, [Fashion](https://demo.gally.dev/example/fashion_en/category/cat_fsh_1), and look at the filters of the whole catalogue
   (433 products): Category, Price, Availability, New, On sale, Colour, Brand.
2. Open [Women > Dresses & Jumpsuits](https://demo.gally.dev/example/fashion_en/category/cat_fsh_16) (40 products). Added: Clothing size, Occasion, Dress fabric,
   Backless, Dress colour, Dress length.
3. Open [Shoes](https://demo.gally.dev/example/fashion_en/category/cat_fsh_44) (50 products). The dress filters are gone. Added: Shoe size, Heel height,
   Shoe material, Sole type, Vegan.
4. Open [Sport & Performance](https://demo.gally.dev/example/fashion_en/category/cat_fsh_60) (40 products). Added: Sport size, Technical fabric, Intensity,
   UV protection, Quick dry.

**Point out:** the 90 % rule of step 2.8 at work. Nobody configured these filters: Gally picks
them for every page, search and filter. Dresses get dress filters and shoes get shoe filters, for
free.

Do not use Accessories & Jewelry here: step 2.8 forced Colour on it.

### 3.2 Counts that stay complete

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** If ticking a filter hides the other choices, the shopper has to go back to compare.
> - **What it does:** The ticked filter keeps every value with its full count. The other filters count only the selection.
> - **Impact:** Shoppers combine choices freely and always see where the products are.
> - **Say it:** "Tick a brand, and the other brands are still there with their counts."

1. Open [Women > Dresses & Jumpsuits](https://demo.gally.dev/example/fashion_en/category/cat_fsh_16) (40 products).
2. In **Brand**, tick **PureBasics**.

**You should see:**

- 8 products.
- The Brand filter still lists every brand with its full count: Fiora 29, PureBasics 8,
  UrbanEdge 3. The shopper can add a second brand.
- Occasion now counts only the PureBasics dresses: Casual 4, Office 3, Cocktail 1.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `jaket` - 32 results, the same as `jacket`, with the same first two.
2. Search `sandel` - 9 results, the same first three as `sandal`.
3. Search `kardigan` - 5 results, the same five cardigans as `cardigan`.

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

1. Search `cashmere` - 9 products.

The new products boost of step 2.5 applies to every search. Douceur pure cashmere scarf and Wool
and cashmere straight coat Parisien are new, so they come first. The three products listed last
are not new and not LuxeLine, so they stay last.

**You should see:**

- First, the six products with "cashmere" in their name: Douceur pure cashmere scarf, Wool and
  cashmere straight coat Parisien, Pure cashmere poncho Nuage, Fjord cashmere pom-pom beanie,
  Crew neck cashmere jumper Douceur, V-neck cashmere jumper Luxe.
- Last, three products whose name does not say cashmere: Ribbed turtleneck jumper Élégance, Long
  herringbone wool coat Gentleman and Oversized belted wrap coat Cocooning mention it only in
  their description or fabric.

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

1. Type `dre` and wait - do not press Enter. Section **Popular search terms**: "evening dress sequins", "black dress evening", "evening dress" and others.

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
2. Press Enter. The results page shows 45 products.
3. Switch from **Products** to **Articles**. 3 articles, led by "Choosing an evening dress" and "Dressing for a wedding and getting it right".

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
2. In the back office, reopen [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), Fashion in English, as in
   [1.1](#11-the-search-usage-dashboard). The searches made during the demo add to the counters. `pantyhose` and `nye` find
   products since steps 2.1 and 2.2, yet **0 result search terms** still lists them: the table
   records past searches, not today's results.
3. Reopen [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results) and replay the requests of [1.3](#13-the-results-screen). `pantyhose` finds the
   4 products of step 2.1, `clutch` puts the leather clutches first with a boost mark (step 2.4),
   `dress` shows new products boosted too (step 2.5), and Fashion shows **(1 pinned)** (step 2.6).

**Careful:** events are processed every minute, but the delay before the dashboard shows them was
not measured. Run a few searches before the demo rather than counting on it live.

**Point out:** the merchant checks here that a change did what they meant, and sees the next
search to fix.

---

## If something looks wrong

- **A search shows results where the guide says 0** - the previous demo was not reset, or step
  2.3 is already done. Check [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid) and [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector
  search, for the English shop and for all shops.
- **The sort did not change** - reload with F5. Check that the English locale was picked in the
  back office.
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

- **Searches of several words** - every word must match: `evening outfit` returns 0, while
  `evening` returns 27.
- **`jewellery`** - the British spelling returns 2 unrelated products (a bra and a watch). The
  catalogue writes "Jewelry".
- **Typos while showing "fsh: sale items first in Dresses & Jumpsuits"** - that shipped boost fires when the search contains
  "dress", so `dres` finds the dresses, 55 results, but in another order.
- **A synonym with a hyphen** - `nu-pieds` typed with its hyphen did not match in a test on the
  French shop; prefer single words, as in step 2.1.
- **Switching the shop to French** - the products have French names there, and the search words of
  this guide find other results. Use the French guide for the French shop.

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.1%20en) - "Demo fsh 2.1 en: pantyhose = tights" and ["Demo fsh 2.2 en: nye + evening, sequin, ..."](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.2%20en)
   **disabled**.
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Fashion (the English shop) - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh) - "Demo fsh 2.5: new products first" **disabled**; ["Demo fsh 2.4: leather first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, top category (**Fashion**) - Essential minimalist white leather trainer
   **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Fashion > Accessories & Jewelry > Jewelry** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Fashion > New arrivals** - Virtual category **off**. Keep the rule: it is part of the starting state.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fsh_color), Categories panel, **Fashion > Accessories & Jewelry**, Colour - Display **Auto**, no position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fsh_dress_length) - Dress length, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh) - "Demo fsh 2.11: related within Collants & Chaussettes" and
   "Demo fsh 2.12: cross-sell Capes & Ponchos to Chapeaux & Bonnets" **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was measured on 2026-12-11 on a local stack, on the English
shop `fashion_en`, through the API: the steps in this order, each change kept, part 3 with all of
part 2 in place, then the reset. The homepage pin, the vector search count and the sort list were
checked on the shop screens with Playwright. The back-office labels come from the run of
2026-11-09 on the back office screens; the back office was not clicked through again for English.
The other sample shops are described in their data sheets - see [`README.md`](README.md).
