[Français](../fr/demo-toolbox.md)

# Gally demo guide - Hardware

> Demo script. For this shop's facts and numbers, see [`catalog-toolbox.md`](catalog-toolbox.md).

This guide runs a Gally demo in two windows: the back office and the example storefront. You do
something in the back office, reload the shop, and show what appeared.

- **Audience:** a merchant or a product owner - someone who will use the back office.
- **The question it answers:** "what do I control, and what do I get without doing anything?"
- **You need:** basic Gally knowledge (what a catalog, a facet and a boost are) and a local stack
  with the sample data loaded.
- **Shop used:** Hardware (`toolbox_en`), the English shop of the Hardware catalog: power tools,
  hand tools, paint, garden and safety gear, in English. Its facts and references are in
  [`catalog-toolbox.md`](catalog-toolbox.md). The French demo runs on the French shop, with its
  own words.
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

1. Open the shop: `https://demo.gally.dev/example/toolbox_en`. The homepage must load.
2. Open the back office: `https://demo.gally.dev/`. Log in with `admin@example.com` /
   `apassword`.
3. Put the two windows side by side. Keep the shop window **wider than 768 pixels**: narrower,
   the search popup switches to tabs (Products, Blog, Suggestions) and shows only the Products tab
   until you click another one.
4. Check the starting state in the shop:
   - search `faucet` - **27 results**, and none of them is a tap
   - search `lawn care` - **0 results**
   - search `protect my hearing` - **0 results**
   - the homepage row "Our selection" starts with Corded belt sander 900W 75×533 mm

   The synonym, the expansion, the promotion boost and the two recommender rules of steps 2.1,
   2.2, 2.5, 2.11 and 2.12 ship disabled, with names starting with "Demo". Each step turns one on.
   The English demo has its own synonym and expansion, with "en" in their names.

   If any of these differ, a previous demo was not undone. Go to [Reset](#reset) first.

Good to know:

- **A change shows when you reload the shop page.** Nothing is cached between the shop and Gally.
- **Three things need a full reload (F5):** the sort options, the category menu and the list of
  shops. The shop reads them once per browser tab.
- **Back office labels are in English** in this guide, as the back office shows them.
- **Some settings are saved per language.** The default sort (2.7), the virtual category (2.10)
  and the vector search setting (2.3) apply to one localized catalog. Pick the English one,
  Hardware, where the back office asks.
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
| [2.1](#21-enable-a-prepared-synonym) | back office | enable a prepared synonym | 27 wrong results become the taps |
| [2.2](#22-enable-a-prepared-expansion) | back office | enable a prepared expansion | 0 results become 8 garden products |
| [2.3](#23-answer-searches-nobody-planned-for) | back office | turn on vector search on no result | short phrases find glasses, gloves and boots |
| [2.4](#24-enable-a-prepared-boost) | back office | enable a prepared boost | brushless tools take the top |
| [2.5](#25-enable-the-prepared-promotion-boost) | back office | enable a prepared boost | products on promotion take the top |
| [2.6](#26-pin-a-product-on-the-homepage) | back office | pin a product | the homepage changes |
| [2.7](#27-change-a-categorys-default-sort) | back office | change a category's default sort | the category opens by price |
| [2.8](#28-force-a-facet-and-move-it-first) | back office | force a facet and move it | a hidden filter appears first |
| [2.9](#29-add-an-attribute-to-the-search-box) | back office | add an attribute to autocomplete | a new section in the search box |
| [2.10](#210-make-a-category-virtual) | back office | make a category virtual | an empty category gets 31 products |
| [2.11](#211-enable-prepared-related-products-for-a-whole-category) | back office | enable a prepared related-products rule for a category | every measuring tool shows others |
| [2.12](#212-enable-a-prepared-cross-sell-for-the-cart) | back office | enable a prepared cross-sell between categories | any screwdriver suggests bits |
| [3.1](#31-filters-that-follow-the-category) | shop | open four categories | different filters in each, with no setting |
| [3.2](#32-counts-that-stay-complete) | shop | tick a brand | counts that stay complete |
| [3.3](#33-typos-and-sound-alikes) | shop | search with typos | the right products anyway |
| [3.4](#34-the-name-counts-more-than-the-description) | shop | search `tile` | names ranked above descriptions |
| [3.5](#35-suggested-searches) | shop | type `dri` | suggested searches from real shoppers |
| [3.6](#36-one-search-box-several-kinds-of-content) | shop | type, then search `paint` | products and articles from one search box |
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
Configurations, and **Localized catalog** on Results. Here, always pick Hardware, in
English ("Hardware - Hardware (en)" in a list of localized catalogs).

### 1.1 The Search usage dashboard

Open [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage). Pick **Hardware** in **Choose a catalog**, then **English** in
**Choose a locale**. Leave **Period** empty: the dashboard then counts the whole history.

- **Choose a locale** starts on **All locales**, which mixes French, English and German searches:
  the top search is then "Bohrer". Pick English before you comment on a number.
- **The history ships with the sample data.** It was generated, not recorded from real shoppers,
  so the screen has something to show on a fresh stack. Your own searches during the demo add to
  it.

What is on screen, top to bottom:

| Widget | What it counts | What to say, with the English shop's numbers |
|---|---|---|
| 9 counters:<br>**Searches**<br>**Category views**<br>**Product views**<br>**Products added to cart**<br>**Sales**<br>**Unique visitors**<br>**Sessions**<br>**Sessions with search**<br>**Searches per session** | the events the shop sent, and the visits they belong to | 61 searches, 23 sales.<br><br>**Sessions with search** reads 70.93 %: most visitors use the search box, so it is worth tuning |
| **Popular search terms** | the 10 searches made in the most sessions, counting only searches that found something.<br><br>Columns:<br>Term<br>Sessions<br>Unique visitors<br>**Nb results (avg.)**<br>**Conv. rate** | hammer drill first, then cordless drill and cordless drill 18V.<br><br>**Conv. rate** is the share of the sessions with that search that ended in an order |
| **0 result search terms** | the searches that found nothing, by number of sessions | coffee machine, laser cutter, robot mower<br><br>see the note below |
| **Sessions with and without search** | a donut chart of the two shares | 70.93 % against 29.07 %, the same split as the counter |
| **Conversion rate** | three bars: Global, With search, Without search | sessions with a search convert at least twice as often as sessions without one.<br><br>No value is printed on the bars |

**The 0 result table is where a thesaurus starts.** Its **Create thesaurus** button opens Search >
Thesaurus, the screen of steps 2.1 and 2.2. In this shop, though, the words in it are products the
shop does not sell, so a synonym would be the wrong answer. Say it the other way round: the table
also tells the merchant what shoppers expected to find. The demo words `faucet` and `lawn care`
are not in the history.

**Careful:** **Nb results (avg.)** comes from the shipped history, not from today's catalogue. Do
not compare it with a live search.

**Point out:** the suggested searches of step 3.5 come from the same data. Gally filters them: no
typos, no search that found nothing, nothing older than 180 days.

### 1.2 What is already switched on

The Boosts and Thesaurus grids are not empty when the demo starts. Hardware ships one boost and,
for the English shop, one synonym, both switched on before you touch anything. They already shape
some of the results you will show. Name them during the tour, or the audience will credit a
ranking to the wrong step.

| Rule (as named in the grid) | Kind | What it does | Where you see it | Steps that meet it |
|---|---|---|---|---|
| `tbx: cordless first in Power tools` | boost | lifts every cordless product | the Power Tools category, and the results page of a search containing "drill"<br><br>not the popup | 2.4 and 2.5 add boosts on top of it, part 4 |
| `tbx en: spanner = wrench` | synonym | the British word and the American one find each other | search `spanner`: the 9 wrenches, Adjustable wrench 250 mm chrome FluxPro first | 2.1 turns on a rule of the same kind |
| `tbx fr: disqueuse = meuleuse`, `tbx fr: visseuse + perceuse, tournevis` | synonym, expansion | French shop only | nothing here | - |
| `tbx de: Flex = Winkelschleifer` | synonym | German shop only | nothing here | - |

The grids also hold switched-off rules named `Demo tbx 2.x ...`. Steps 2.1, 2.2, 2.4 and 2.5 turn
them on. Do not delete them, and do not explain them yet.

**Point out:** these rules are the merchant's history, not a demo trick. Part 2 adds to them; the
reset switches off only what the demo turned on.

### 1.3 The Results screen

Open [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results). Fill in **Localized catalog** (Hardware, English), **Request type**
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
| Search result, `drill` | 46 products, the cordless drill/drivers first, each marked **x2 ( 1 boost)**.<br><br>Click Cordless drill/driver 18V 55 Nm TurboTec: 69.78, then 139.57 after the boost | the shipped cordless rule (1.2): it fires on any search containing "drill".<br><br>After steps 2.4 and 2.5, brushless and promoted products can gain a second boost |
| Search result, `cordless` | 41 products, no boost mark | the shipped rule needs "drill" in the search.<br><br>After steps 2.4 and 2.5, the brushless tools and the promotions carry a mark, and the brushless drill kit on promotion counts both: those boosts cover every search |
| Search result, `spanner` | the 9 wrenches, no boost mark, with scores between about 10 and 25<br><br>against about 140 for the boosted drills | the shipped synonym `spanner` = `wrench`: its products do not carry the word, so they score low |
| Search result, `faucet` | 27 products and none of them is a tap: the BricoSafe face visor and respirators come first | no rule yet.<br><br>After step 2.1, the 7 products of the synonym, the three mixer taps first, with no mark |
| Category listing, Power Tools | 61 products, the cordless tools first, each marked **x2 ( 1 boost)** | the shipped cordless rule also covers this category |
| Category listing, top category | **(0 pinned)** | nothing pinned yet.<br><br>After step 2.6, **(1 pinned)**: Cordless drill/driver 18V brushless 82 Nm kit 2×5Ah ForceMax, with a pin on its image |

**Careful:** the **Category** tree lists every catalog's categories, with names in mixed
languages, and it does not filter as you type. Hardware's top category shows as **Heimwerken**,
its German name, with Power Tools under it. Expand the tree by hand before the demo, so you know
where to click.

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

1. **Before:** search `faucet` - **27 results**, and none of them is a tap. A face visor, a
   respirator, its filters, a circuit breaker and a rasp come first. American shoppers say faucet,
   the catalog says tap. Both words name the same thing.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.1%20en). Open **"Demo tbx 2.1 en: faucet = tap"**.
   It is shipped disabled. It is set to:
   - Context type: **Localized catalog**, then Localized catalog(s): Hardware (en)
   - Thesaurus type: **Synonym**
   - Synonyms: `faucet`, `tap`
3. Turn on **Enable**. Save.
4. **After:** search `faucet` - **7 results**, the three mixer taps first: Basin mixer tap tall
   spout chrome FluxPro, Basin mixer tap low spout chrome FluxPro, Kitchen sink mixer tap swan
   neck chrome FluxPro. Search `tap` - the same 7, in the same order.

**Point out:**

- No developer and no reindex. It applies on save.
- A synonym joins words that mean exactly the same thing, in the shop's language: a familiar
  word, a regional word, an abbreviation. It works in every direction.
- The shop already ships one: "tbx en: spanner = wrench", the British word and the American one.
  That is why `spanner` finds the 9 wrenches.
- A broad word that should bring narrower ones (`lighting` for bulbs and spots) is not a
  synonym. As a synonym, `bulb` would also bring spots and floodlights. That is an expansion -
  next step.
- Do not use a thesaurus to translate (`perceuse` = `drill`). Each language has its own catalog
  and its own thesaurus.
- The thesaurus matches the exact words: search `wrench` alone still gives the same 9 results.

### 2.2 Enable a prepared expansion

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** A broad word, a season or a need, finds nothing: no product carries that word.
> - **What it does:** One word brings back a chosen list of more precise words. One direction only.
> - **Impact:** The merchant builds a theme or a season from the search box, without creating a category.
> - **Say it:** "You decide what a broad word means in your shop. One term, and a whole season answers."

1. **Before:** search `lawn care` - **0 results**.
2. **Back office:** open [**Search > Thesaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.2%20en). Open
   **"Demo tbx 2.2 en: lawn care + lawnmower, hedge trimmer, ..."**. It is shipped disabled. It is set to:
   - Context type: **Localized catalog**, then Localized catalog(s): Hardware (en)
   - Thesaurus type: **Expansion**
   - Reference term: `lawn care`
   - Expansion terms: `lawnmower`, `hedge trimmer`, `sprinkler`, `secateurs`, `compost`
3. Turn on **Enable**. Save.
4. **After:** search `lawn care` - **8 results**: secateurs, potting compost, a sprinkler, two
   lawnmowers, a hedge trimmer, then two 36V batteries that fit the mowers.

**Point out:** an expansion goes one way. `lawn care` brings the mowers; `lawnmower` still returns
its own 4. This is how a merchant prepares a season, or makes a broad word bring the narrower
ones.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), a category has **Use category name in
> product search**. Today `hearing protection` finds 2 wrong products, a welding apron and a
> surface pump, although the category Safety & PPE > Hearing Protection exists, with 4 products.
> With this setting and a reindex, the category name would become a search word and its products
> would come back.

### 2.3 Answer searches nobody planned for

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers type a need or a phrase that matches no word in the catalog.
> - **What it does:** When the normal search finds nothing, Gally searches by meaning instead (vector search).
> - **Impact:** The empty results page almost disappears, with no word list to maintain.
> - **Say it:** "When the words don't match, Gally searches by meaning. The shopper never hits a blank page."

1. **Before:** search `replace a light switch` - **0 results**. Same for `protect my hearing` and
   `get rid of rust`.
2. **Back office:** go to [**Settings > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), tab **Vector Search**.
3. Set **Configuration applies to:** Hardware, the English one.
4. Turn on **Use on no result**. Click **Save**.
5. **After:**
   - `replace a light switch` - Two-way light switch, then Wi-Fi smart light switch
   - `protect my hearing` - the two ear defenders, then ear plugs
   - `get rid of rust` - the two anti-rust metal paints first

**Point out:** when keyword search finds nothing, Gally searches by meaning. The thesaurus covers
the words you expect; this covers the ones you did not.

**Careful:**

- Use a need, not a product name: a word swap belongs in the thesaurus. Try any other phrase
  before the demo: `cut tiles for the bathroom` brings composite deck tiles first.
- The count shows about 100 products (measured 2026-12-11). It is not a number of relevant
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
> - **Problem:** A campaign or a partner deal needs some products seen first, on a given day.
> - **What it does:** A boost rule prepared in advance, switched on with one toggle.
> - **Impact:** Campaigns start and stop on time, with no rework.
> - **Say it:** "Prepare your campaign ahead, switch it on the day, switch it off after."

1. **Before:** search `cordless` - 41 products, no brushless tool in the first twenty.
2. **Back office:** [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4). Open **"Demo tbx 2.4: brushless first"**. It is shipped
   disabled.
3. Turn on **Enable**. Save.
4. **After:** search `cordless` - the first six are all the brushless tools.
5. Search `grinder` - Cordless angle grinder 18V Brushless goes from 9th to 1st.

**Point out:** a rule can wait, disabled or with dates, and go live at the right time.

**Careful:** use `cordless` or `grinder`. On `saw` or `sander` nothing changes - no brushless
model there.

### 2.5 Enable the prepared promotion boost

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Relevance alone does not know what the merchant wants to sell: promotions, new items, a brand.
> - **What it does:** A rule lifts the products that match a condition, on top of relevance, in searches or category pages.
> - **Impact:** Commercial priorities show in every result list, without sorting each one by hand.
> - **Say it:** "Relevance decides what matches. You decide what comes first."

1. **Before:** search `set`. The first two products on promotion are 7th and 10th. Search `saw`:
   no promotion in the first six.
2. **Back office:** open [**Merchandize > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.5). Open **"Demo tbx 2.5: promotions first"**.
   It is shipped disabled. It is set to:
   - Localized catalog(s): Bricolage (fr), Hardware (en), Heimwerken (de)
   - Request type: **Search result**, All search terms
   - Virtual rule: **Attribute condition**, **On sale** is equal **true**
   - Model: **Constant score**, Boost value (%): 100
3. Turn on **Enable**. Save.
4. **After:** search `set` - the first six are all on promotion, with the "On Sale" badge:
   Insulated screwdriver set 7 pcs 1000V and Pliers set 3 pcs lead.
5. Search `saw` - Sliding mitre saw 216 mm 1800W and Table saw 1500 W, both on promotion, are
   1st and 2nd.

**Point out:**

- The edit page has a **Preview** block: choose the localized catalog and a search term, then click
  **Preview** to check the rule before saving.
- The boost multiplies the score, it does not override it: products that barely match the search
  stay low even on promotion.
- Boosts add up. The "Demo tbx 2.4: brushless first" boost of step 2.4 is still on: a brushless tool on
  promotion gets both. On `cordless`, the brushless drill kit on promotion is now 1st, and two
  drill kits on promotion come 3rd and 4th, among the brushless tools.

### 2.6 Pin a product on the homepage

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Some products must sit at an exact spot - a launch, the homepage selection - whatever the ranking.
> - **What it does:** Pins a product at a position in a category. The other products keep their automatic order around it.
> - **Impact:** Manual control where it matters, automatic everywhere else.
> - **Say it:** "Put this product exactly here. Gally keeps ordering the rest."

1. **Before:** the homepage row "Our selection" shows Corded belt sander 900W, Corded orbital
   sander ⅓ sheet 220W, Corded random orbit sander 400W.
2. **Back office:** go to [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories).
3. Choose the catalog Hardware and the English locale.
4. Select the **top category** (**Hardware**) of the tree.
5. Check that **Default sorting** is **Position**. Pinning is refused otherwise.
   The pin applies to every language of the shop.
6. In the product list, find **Cordless drill/driver 18V brushless 82 Nm kit 2×5Ah ForceMax** (`TBX-ELP-PV-004`).
7. Click **Pin** and move it to the first place. Click **Save**.
8. **After:** reload the homepage. The drill opens the "Our selection" row, with its "On Sale"
   badge: €249.90 instead of €279.90.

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

1. **Before:** open [Power Tools > Power Saws](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_15). Cordless circular saw 18V 165 mm TurboTec (€139.90) is first.
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), choose the catalog Hardware and the **English** locale, then select **Hardware > Power Tools > Power Saws**.
3. Set **Default sorting** to **Price**. Save. If the first save returns an error, save again.
   The setting is saved per language: on the French locale, it would change the French shop only.
4. **After:** reload the shop with **F5**. Power Saws opens cheapest first: Corded jigsaw 720W
   at €69.90, and Sliding mitre saw 216 mm 1800W at €269.90 last.

> 🔧 **Needs a reindex - explain, do not click**
>
> In [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes), the column **Sortable** turns an
> attribute into a sort option in the shop, for example the maximum torque of a drill, **Max
> torque (Nm)**. The option would appear at once, but the sort would work only after a reindex.

### 2.8 Force a facet and move it first

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Gally shows a filter only when most products have it. A filter that carries the merchant's message can stay hidden, or far down.
> - **What it does:** Forces a filter to show, and sets its position.
> - **Impact:** The merchant puts forward the filter that sells the brand or helps the shopper choose.
> - **Say it:** "Gally picks the filters by itself. You can still force the one that matters to you, at the top."

1. **Before:** the whole catalog has no "Brand" filter. Only 388 of 525 products have a brand
   (74 %): hand tools and accessories have none. By default, Gally shows a filter only when at
   least 90 % of the products on the page have that attribute, and it recomputes this for every
   page, search and filter.
2. **Back office:** go to [**Search > Facets**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand). In the **Categories** panel on the left, under **By
   category**, select the top category **Hardware**.
3. On the **Brand** row:
   - Display: **Displayed**
   - Position: **1**

   There is no Save button: each change is saved at once.
4. **After:** reload. "Brand" is the first filter: ForceMax 71, VoltSafe 55, AtelierPro 50,
   FixMaster 48, and the others.

**Point out:** Gally hid it by default. The merchant decided brands sell, and put them first. The
setting applies to this category only, in every language.

### 2.9 Add an attribute to the search box

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers cannot narrow down before they reach the results page.
> - **What it does:** Lets an attribute appear as a section in the search box popup, with values that follow the query.
> - **Impact:** Shoppers refine while typing: fewer steps to the product.
> - **Say it:** "You choose which attributes may appear while typing. Gally shows the ones that fit the query."

1. **Before:** type `driver`. A single section, Brand. No voltage section.
2. **Back office:** go to [**Settings**, tab **Attributes**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage).
3. On **Voltage**, tick **Displayed in autocomplete**. The box is saved at once, with no
   Save button.
4. **After:** type `driver` - a new section Voltage: 18V 9, 12V 2.
5. Type `grinder` - the same section with 18V 4, 230V 4. The values follow the query.

**Point out:** the merchant chooses which attributes may appear. Gally picks the ones that fit the
query, and their values: `paint` and `wrench` show Voltage with the values of their own
products, 230V 1 for `paint`, 18V 2 for `wrench`. The Brand section follows too: PeintExpress
first for `paint`, ForceMax for `wrench`.

> 🔧 **Needs a reindex - explain, do not click**
>
> **Searchable** is on this screen. The other columns are on [**Search > Configuration >
> Attributes**](https://demo.gally.dev/admin/search/configuration/attributes), page **Searchable attributes**. Point at the columns, do not tick them: a box is
> saved at once.
>
> - **Searchable** - this box is ticked for **Colour**. That is why `brown` finds 2 wood
>   products, Teak and exotic wood oil and Exterior wood stain light oak: the word is in no product
>   name or description, only in that attribute. Try it live: it is a search in the shop,
>   nothing to click here.
> - **Search weight** - how much a match in this attribute counts. Raise **Brand**, and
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

1. **Before:** open [Cordless tools](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_86), the last item of the top menu. The page is
   empty: "0 products in this category", then "No products found". Say: "The merchant
   created the shelf. Nothing is in it yet."
2. **Back office:** [**Merchandize > Categories**](https://demo.gally.dev/admin/merchandize/categories), choose the **English** locale, then select **Hardware > Cordless tools**.
3. Turn on **Virtual category**. The rule appears, already filled in: **Cordless** is equal
   **true**. Say: "The merchandiser prepared the rule. Switching it on is all it takes."
4. Save. If the first save returns an error, save again.
   Like the sort of step 2.7, this is saved per language.
5. **After:** reload. **31 products**, all cordless power tools from Power Tools:
   Cordless random orbit sander 18V 125 mm ForceMax, Cordless circular saw 18V 165 mm TurboTec,
   Cordless reciprocating saw 18V ForceMax first, then more saws, grinders and rotary hammers.

**Point out:**

- The shop already has one on a richer criterion: [Bathroom makeover](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_85),
  built on the Project attribute. Its 38 products come from 7 universes - plumbing, paint,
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

1. **Before:** open [Tape measure 5 m](https://demo.gally.dev/example/toolbox_en/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`). The "In the same aisle" strip shows six
   screwdrivers: measuring tools have no rule of their own, so the shop's general rule for hand
   tools fills the strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.11). Open
   **"Demo tbx 2.11: related within Mesure & Traçage"**. Mesure & Traçage is the French name of
   Measuring & Marking. It is shipped disabled. It is set to:
   - Localized catalog(s): Bricolage (fr), Hardware (en), Heimwerken (de)
   - Applied to: **Related product**
   - Source rule engine - which products get the recommendation: **Category** is equal
     **Hardware > Hand Tools > Measuring & Marking**.
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine - what is recommended: the same condition, the same category.
3. Turn on **Enable**. Save.
4. **After:** reload the tape measure. The strip now shows six other measuring tools: Tape measure 8 m,
   two spirit levels, a laser level, a laser distance meter, a square.
5. Open **Metal and live cable detector** - it gets six measuring tools too.
6. Open **Handsaw universal 500 mm**, a hand saw - nothing changed: it shows five other hand saws, from its own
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

1. **Before:** add [a screwdriver set](https://demo.gally.dev/example/toolbox_en/product/TBX-OAM-TV-001) (`TBX-OAM-TV-001`) to the cart and open the cart. No suggestion
   strip.
2. **Back office:** open [**Merchandize > Recommenders > Auto recommenders**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.12). Open
   **"Demo tbx 2.12: cross-sell Tournevis to Embouts de vissage"**. Tournevis and Embouts de
   vissage are the French names of Screwdrivers and Screwdriver Bits. It is shipped disabled. It is set to:
   - Localized catalog(s): Bricolage (fr), Hardware (en), Heimwerken (de)
   - Applied to: **Cross-sell**
   - Source rule engine: **Category** is equal **Hardware > Hand Tools > Screwdrivers**.
   - Rule-based recommendations, with **Enable target rule** on. Target rule engine: **Category** is equal **Hardware > Accessories & Consumables > Screwdriver Bits**.
3. Turn on **Enable**. Save.
4. **After:** reload the cart. A "Don't forget" strip shows eight bit sets and holders: 32-piece
   screwdriver bit set, the PH2, PZ2, T20 and T25 packs, a bit holder, and others.
5. Replace the screwdriver set with [another screwdriver](https://demo.gally.dev/example/toolbox_en/product/TBX-OAM-TV-004) (`TBX-OAM-TV-004`) - the same eight. Any screwdriver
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

1. Open the top category, [Hardware](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_1) (525 products). First comes Brand, the filter forced
   in step 2.8. The others are Gally's choice: Category, Price, Availability, New, On
   sale.
2. Open [Power Tools](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_10) (61 products). Added: Motor type, Speed settings, Cordless,
   Voltage. Brand is still there, but after Cordless: the setting of step 2.8 applies to the top
   category only, and here the 90 % rule shows it.
3. Open [Paint & Decoration > Wall Paints](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_32) (10 products). Those are gone. Added: Colour, Finish (paint), Coverage (m²/L),
   Quick dry. No Brand here: all ten are PeintExpress, so the shop hides it.
4. Open [Safety & PPE](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_68) (35 products). Added: Size range, High visibility, Comfort
   level.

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

1. Open [Power Tools](https://demo.gally.dev/example/toolbox_en/category/cat_tbx_10) (61 products).
2. In **Brand**, tick **TurboTec**.

**You should see:**

- 9 products.
- The Brand filter still lists every brand with its full count: ForceMax 50, TurboTec 9,
  AtelierPro 1. The shopper can add a second brand.
- Voltage now counts only the TurboTec products: 18V 8, 12V 1.

### 3.3 Typos and sound-alikes

> [!NOTE]
> 💡 **In short**
>
> - **Problem:** Shoppers misspell. Without help, a typo means no result.
> - **What it does:** Gally corrects typos and matches words that sound alike. Nothing to configure.
> - **Impact:** Typos stop costing sales.
> - **Say it:** "Shoppers type badly. Gally understands them anyway."

1. Search `hamer` - the same 15 results as `hammer`, in the same order: Cordless rotary hammer
   18V SDS+ Brushless first, then Club hammer and Claw hammer.
2. Search `chissel` - the same 9 results as `chisel`.
3. Search `kompost` - 4 results, with Universal potting compost first. `compost` finds only that
   one product; the three others are composite deck tiles, a word that sounds close.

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

1. Search `tile` - 12 products.

The promotion boost of step 2.5 applies to every search, but the order below holds. Green cross
laser level, on promotion, mentions tiling only in its description: it comes 7th, first of those
six products.

**You should see:**

- First, six products whose name matches: Tile diamond disc 125 mm, three tile core drills and
  drill sets, then two packs of composite deck tiles.
- Last, six products that mention tiles only in their description, such as Rubber mallet 500 g
  and EVA foam knee pads.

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

1. Type `dri` and wait - do not press Enter. Section **Popular search terms**: "cordless drill compact", "cordless drill 18V", "hammer drill" and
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

1. Type `paint` and wait - do not press Enter. Under the categories, the popup has a **Blog**
   section: the articles that match the word, the same ones as the Articles tab in point 3 below. If the popup shows tabs,
   the window is too narrow: click **Blog**.
2. Press Enter. The results page shows 51 products.
3. Switch from **Products** to **Articles**. 3 articles, led by "Which roller for which paint" and "Painting a wall without leaving marks".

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
2. In the back office, reopen [**Analyze > Search usage**](https://demo.gally.dev/admin/analyze/search_usage), Hardware in English, as in
   [1.1](#11-the-search-usage-dashboard). The searches made during the demo add to the counters. `faucet` and `lawn care`, searched
   in steps 2.1 and 2.2 before their rule existed, can now show in the tables: `lawn care` under
   **0 result search terms**, since it found nothing then. The table records past searches, even
   once a rule has fixed them.
3. Reopen [**Analyze > Results**](https://demo.gally.dev/admin/analyze/results) and replay the requests of [1.3](#13-the-results-screen). `cordless` now shows the
   boosts of steps 2.4 and 2.5, `faucet` finds the taps of step 2.1, and the top category shows
   **(1 pinned)** after step 2.6. `drill`, `spanner` and Power Tools change only where a brushless
   or promoted product gains a boost.

**Careful:** events are processed every minute, but the delay before the dashboard shows them was
not measured. Run a few searches before the demo rather than counting on it live.

**Point out:** the merchant checks here that a change did what they meant, and sees the next
search to fix.

---

## If something looks wrong

- **A search shows results where the guide says 0** - the previous demo was not reset, or step
  2.3 is already done. Check [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid) and [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector
  search, for Hardware in English and for the general scope.
- **The sort did not change** - reload with F5, and check that the English locale was selected.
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

- **Switching the shop to French during the demo** - the English thesauri, the sort of step 2.7
  and the virtual category of step 2.10 are set on the English shop only. The French shop keeps
  its own starting state.
- **Misspelling `drill` while showing "tbx: cordless first in Power tools"** - that shipped boost fires when the
  search contains "drill" (or "perceuse"), so `dril` finds drills but without the boost.
- **The Voltage section on `battery`** - it shows 18V and 12V only; battery voltage is in a
  separate attribute, so the 36V batteries do not appear there.

## Reset

Run through this list after the demo, or before it if the starting state check failed.

1. [Search > Thesaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx) - "Demo tbx 2.1 en: faucet = tap" and "Demo tbx 2.2 en: lawn care + lawnmower, hedge trimmer, ..." **disabled**.
2. [Settings > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), tab Vector Search, Hardware in English - Use on no result
   **off**.
3. [Merchandize > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx) - "Demo tbx 2.5: promotions first" **disabled**; ["Demo tbx 2.4: brushless first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4) **disabled**.
4. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), top category (**Hardware**) - Cordless drill/driver 18V brushless 82 Nm kit 2×5Ah ForceMax **unpinned** (**Unpin** button).
5. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Hardware > Power Tools > Power Saws** - Default sorting **Position**.
6. [Merchandize > Categories](https://demo.gally.dev/admin/merchandize/categories), English locale, **Hardware > Cordless tools** - Virtual category **off**. Keep the rule: it is part of the starting state.
7. [Search > Facets](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand), Categories panel, top category (**Hardware**), Brand - Display **Auto**, no position.
8. [Settings, tab Attributes](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage) - Voltage, Displayed in autocomplete
   **unticked**.
9. [Merchandize > Recommenders > Auto recommenders](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx) - "Demo tbx 2.11: related within Mesure & Traçage" and "Demo tbx 2.12: cross-sell Tournevis to Embouts de vissage" **disabled**.
10. In the shop, empty the cart.
11. Check the starting state again (Before you start, step 4).

Setting a facet or a configuration back stores the default value instead of removing it. The shop
behaves exactly as before.

---

Every step, count and product name was measured on 2026-12-11 on a local stack, on the English
shop `toolbox_en`, through the API: the steps in this order, each change kept, then the reset.
The English synonym and expansion were measured as temporary copies of the shipped ones. A
Playwright pass on the English shop read the strip titles, the search popup sections, the
popular searches, the empty category page, and the vector search count (about 100;
the step 2.3 phrases were measured again on 2026-12-11). The back office screen labels come from the earlier runs of this guide on the
French shop (2026-11-02, 2026-11-09, 2026-12-03); the English back office labels were not
re-read. The other sample shops are described in their data sheets - see [`README.md`](README.md).
