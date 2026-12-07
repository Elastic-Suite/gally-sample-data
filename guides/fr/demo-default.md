[English](../en/demo-default.md)

# Guide de démo Gally - Venia

> Script de démo. Pour les faits et chiffres de cette boutique, voir [`catalog-default.md`](catalog-default.md).

Ce guide déroule une démo Gally dans deux fenêtres : le back office et la boutique d'exemple. On
fait quelque chose dans le back office, on recharge la boutique, et on montre ce qui est apparu.

- **Public :** un marchand ou un product owner - quelqu'un qui utilisera le back office.
- **La question à laquelle il répond :** "qu'est-ce que je contrôle, et qu'est-ce que j'obtiens
  sans rien faire ?"
- **Il vous faut :** des notions de base de Gally (ce que sont un catalogue, une facette, un boost)
  et une pile locale avec les données d'exemple chargées.
- **Boutique utilisée :** Venia (`com_en`) : mode femme et bijoux, 85 produits, **en anglais** -
  les textes produits sont en anglais dans les deux langues, et la boutique française n'a pas
  d'historique de recherche. Ses chiffres et références sont dans [`catalog-default.md`](catalog-default.md).
- **Durée :** environ 35 minutes, ou 25 sans la partie 3 **(estimation)**.

Le guide a quatre parties :

1. [**Le back office**](#partie-1---le-back-office) - un court tour des menus que la démo utilise. Rien n'est encore changé.
2. [**Action et réaction**](#partie-2---action-et-réaction) - 12 actions dans le back office. Chacune s'ajoute aux précédentes.
   Rien n'est annulé avant la fin de la démo.
3. [**Ce que Gally fait tout seul**](#partie-3---ce-que-gally-fait-tout-seul) - boutique seulement : ce qui marche sans réglage, avec tous
   les changements encore en place.
4. [**Dans l'autre sens**](#partie-4---dans-lautre-sens) - ce que la boutique renvoie au back office.

---

## Avant de commencer

1. Ouvrez la boutique : `https://demo.gally.dev/example/com_en`. La page d'accueil doit
   s'afficher.
2. Ouvrez le back office : `https://demo.gally.dev/fr`. Connectez-vous avec `admin@example.com` /
   `apassword`.
3. Placez les deux fenêtres côte à côte. Gardez la fenêtre de la boutique **plus large que 768
   pixels** : plus étroite, le popup de recherche passe en onglets (Produits, Blog, Suggestions) et
   ne montre que l'onglet Produits tant qu'on n'en clique pas un autre.
4. Vérifiez l'état de départ dans la boutique :
   - chercher `jumper` - **0 résultat**
   - chercher `office` - **0 résultat**
   - la rangée "Our selection" de la page d'accueil commence par Gold Omni Bangle Set
   - tapez `dress` et attendez : le premier produit du popup est Candace Dress

   Si l'un de ces points diffère, une démo précédente n'a pas été annulée. Passez d'abord par
   [Remise à zéro](#remise-à-zéro).

Bon à savoir :

- **Un changement se voit quand on recharge la page de la boutique.** Rien n'est mis en cache
  entre la boutique et Gally.
- **Trois choses demandent un rechargement complet (F5) :** les options de tri, le menu des
  catégories et la liste des boutiques. La boutique les lit une fois par onglet.
- **Ouvrez le back office en français**, avec `/fr` dans l'adresse : les libellés cités ici sont
  ceux de l'interface française. Quelques-uns restent en anglais à l'écran ; le guide les cite
  tels quels.
- **Faites les étapes dans l'ordre, et gardez chaque changement.** Chaque étape a été vérifiée
  avec toutes les précédentes en place. L'ordre compte : par exemple, l'étape 2.3 donne des
  résultats à toutes les recherches qui n'en avaient pas, donc les étapes "0 résultat" viennent
  avant. Annulez tout à la fin, avec [Remise à zéro](#remise-à-zéro).

## Deux façons de chercher

Ce guide emploie deux mots différents pour deux écrans différents. Ne les confondez pas.

| Le guide dit | Ce que vous faites | Ce que vous regardez |
|---|---|---|
| **Tapez** `mot` | Tapez le mot dans la barre de recherche, puis arrêtez-vous. **N'appuyez pas sur Entrée.** | La petite fenêtre qui s'ouvre sous la barre de recherche (le popup) : recherches suggérées, filtres, quelques produits. |
| **Cherchez** `mot` | Tapez le mot, puis **appuyez sur Entrée**. | La page de résultats : tous les produits trouvés, avec les filtres sur le côté. |

Les deux écrans ne montrent pas toujours les mêmes produits dans le même ordre. Un réglage du back
office peut changer l'un et pas l'autre.

## Vue d'ensemble

| Étape | Où | Action | Ce que voit le public |
|---|---|---|---|
| [1](#partie-1---le-back-office) | back office | faire le tour des menus, puis des deux écrans d'Analyse | où se trouve chaque réglage, ce que cherchent les acheteurs, les règles déjà actives |
| [2.1](#21-créer-un-synonyme) | back office | créer un synonyme | 0 résultat devient 8 |
| [2.2](#22-créer-une-expansion) | back office | créer une expansion | 0 résultat devient 19 pièces de bureau |
| [2.3](#23-répondre-aux-recherches-que-personne-na-prévues) | back office | activer la recherche vectorielle sans résultat | des besoins décrits trouvent ceintures, boucles d'oreilles, pantalons |
| [2.4](#24-créer-un-boost) | back office | créer un boost | les produits soldés prennent la tête |
| [2.5](#25-étendre-un-boost-à-la-barre-de-recherche) | back office | étendre un boost à la barre de recherche | le popup suit la même règle |
| [2.6](#26-épingler-un-produit-sur-la-page-daccueil) | back office | épingler un produit | la page d'accueil change |
| [2.7](#27-changer-le-tri-par-défaut-dune-catégorie) | back office | changer le tri par défaut d'une catégorie | la catégorie s'ouvre par prix |
| [2.8](#28-forcer-une-facette-et-la-mettre-en-premier) | back office | forcer une facette et la déplacer | un filtre masqué apparaît en premier |
| [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche) | back office | ajouter un attribut à l'autocomplétion | une nouvelle section dans la barre de recherche |
| [2.10](#210-rendre-une-catégorie-virtuelle) | back office | rendre une catégorie virtuelle | 1 produit devient 12 |
| [2.11](#211-créer-des-produits-associés-pour-toute-une-catégorie) | back office | créer des produits associés pour une catégorie | chaque robe montre d'autres robes |
| [2.12](#212-créer-un-cross-sell-pour-le-panier) | back office | créer un cross-sell entre catégories | toute jupe suggère des ceintures |
| [3.1](#31-des-filtres-qui-suivent-la-catégorie) | boutique | ouvrir quatre catégories | des filtres différents dans chacune, sans réglage |
| [3.2](#32-des-compteurs-qui-restent-complets) | boutique | cocher une matière | des compteurs qui restent complets |
| [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil) | boutique | chercher avec des fautes | les bons produits malgré tout |
| [3.4](#34-le-nom-compte-plus-que-la-description) | boutique | chercher `lace` | les noms avant les descriptions |
| [3.5](#35-des-recherches-suggérées) | boutique | taper `dre` | des recherches suggérées par de vrais acheteurs |
| [3.6](#36-une-barre-de-recherche-plusieurs-types-de-contenu) | boutique | taper, puis chercher `dress` | produits et articles depuis une seule barre |
| [4](#partie-4---dans-lautre-sens) | les deux | rouvrir Analyse | les recherches de la démo, et la partie 2 dans le classement |

---

## Partie 1 - Le back office

Environ 10 minutes, back office seulement **(estimation)**. Ne changez rien encore. Nommez d'abord
chaque zone, et dites quelle étape de la partie 2 l'utilisera. Ouvrez ensuite les deux écrans
d'Analyse (1.1 à 1.3) : ils montrent la boutique avant tout changement - ce que cherchent les
acheteurs, et pourquoi les produits sont classés là.

1. **Analyse** - ce que font les acheteurs dans la boutique : [**Résultats**](https://demo.gally.dev/admin/analyze/results) et [**Utilisation de la
   recherche**](https://demo.gally.dev/admin/analyze/search_usage). Ouverts juste après cette visite
   (1.1 et 1.3), puis de nouveau en partie 4.
2. **Merchandising** - ce que voit l'acheteur, et dans quel ordre :
   - [**Catégories**](https://demo.gally.dev/admin/merchandize/categories) : l'arbre des catégories, l'ordre des produits, le tri par défaut, et les
     catégories construites par une règle (étapes 2.6, 2.7, 2.10).
   - [**Recommandations**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid) : produits associés et suggestions du panier (étapes 2.11, 2.12).
   - [**Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid) : des règles qui remontent certains produits dans les résultats (étapes 2.4,
     2.5).
3. **Recherche** - comment une recherche est comprise et filtrée :
   - [**Configuration > Attributs**](https://demo.gally.dev/admin/search/configuration/attributes) : la page **Attributs recherchables**, combien compte chaque attribut dans
     une recherche, et comment son texte est lu (encadré de l'étape 2.9).
   - [**Facettes**](https://demo.gally.dev/admin/search/facets) : quels filtres s'affichent, dans quelle catégorie, dans quel ordre (étape 2.8).
   - [**Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/grid) : synonymes et expansions (étapes 2.1, 2.2).
   - [**Recherche vectorielle**](https://demo.gally.dev/admin/search/vector) : quels attributs alimentent la recherche vectorielle (encadré de
     l'étape 2.3).
4. **Paramètres** - le comportement de toute la boutique :
   - [**Attributs**](https://demo.gally.dev/admin/settings/attributes) : quels attributs sont recherchables, triables, ou affichés dans
     l'autocomplete (étape 2.9, encadré de l'étape 2.7).
   - [**Configurations**](https://demo.gally.dev/admin/settings/configurations) : la recherche vectorielle en cas d'absence de résultat (étape 2.3), et
     les réglages de pertinence de l'étape 3.3.

Il n'y a pas de sélecteur de catalogue pour tout le back office : chaque écran a le sien. Il
s'appelle **Choisir un catalogue** sur Catégories et Utilisation de la recherche,
**La configuration s'applique à:** sur Configurations, et **Catalogue localisé** sur Résultats.
Ici, choisissez toujours Venia (COM Catalog), en anglais.

### 1.1 Le tableau de bord Utilisation de la recherche

Ouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage). Choisissez **COM Catalog** dans **Choisir un catalogue**, puis
l'anglais dans **Choisir une langue**. Laissez **Période** vide : le tableau de bord compte alors
tout l'historique.

- **Choisir une langue** démarre sur **Toutes les langues**, qui mélange les recherches françaises
  et anglaises. Choisissez l'anglais avant de commenter un chiffre.
- **L'historique est livré avec les données d'exemple.** Il a été généré, pas enregistré auprès de
  vrais acheteurs, pour que l'écran ait quelque chose à montrer sur une installation neuve. Vos
  propres recherches pendant la démo s'y ajoutent.

Ce qu'il y a à l'écran, de haut en bas :

| Élément | Ce qu'il compte | Quoi dire, avec les chiffres de Venia |
|---|---|---|
| 9 compteurs :<br>**Recherches**<br>**Catégories vues**<br>**Produits vus**<br>**Produits ajoutés au panier**<br>**Commandes**<br>**Visiteurs uniques**<br>**Sessions**<br>**Sessions avec recherche**<br>**Recherches par session** | les événements envoyés par la boutique, et les visites auxquelles ils appartiennent | **Sessions avec recherche** affiche 78,13 % : la plupart des visiteurs utilisent la recherche, elle vaut la peine d'être réglée |
| **Recherches populaires** | les 10 recherches faites dans le plus de sessions, en ne comptant que celles qui ont trouvé quelque chose.<br><br>Colonnes :<br>Terme<br>Sessions<br>Visiteurs uniques<br>**Nb résultats (moy.)**<br>**Taux de conv.** | dress en tête, puis jacket et pants.<br><br>Le **Taux de conv.** est la part des sessions avec cette recherche qui ont fini par une commande |
| **Recherches sans résultat** | les recherches qui n'ont rien trouvé, par nombre de sessions | walkman, chromecast, hoverboard, smartwatch<br><br>voir la note plus bas |
| **Sessions avec et sans recherche** | un graphique en anneau des deux parts | la même répartition que le compteur, en image |
| **Taux de conversion** | trois barres : Global, Avec recherche, Sans recherche | les sessions avec recherche convertissent au moins deux fois plus que les sessions sans.<br><br>Aucune valeur n'est écrite sur les barres |

**Le tableau des recherches sans résultat est le point de départ d'un thésaurus.** Son bouton
**Créer un thésaurus** ouvre Recherche > Thésaurus, l'écran des étapes 2.1 et 2.2. Dans Venia
pourtant, les mots qu'il contient sont des produits que la boutique ne vend pas : un synonyme
serait la mauvaise réponse. Dites-le dans l'autre sens : le tableau dit aussi au marchand ce que
les acheteurs s'attendaient à trouver. Les mots de la démo, `jumper` et `office`, ne sont pas dans
l'historique.

**Attention :** **Nb résultats (moy.)** vient de l'historique livré, pas du catalogue
d'aujourd'hui : `dress` y affiche 427, contre 18 produits dans une recherche en direct. Ne comparez
pas les deux.

**À souligner :** les recherches suggérées de l'étape 3.5 viennent des mêmes données. Gally les
filtre : pas de fautes de frappe, pas de recherche sans résultat, rien de plus de 180 jours.

### 1.2 Ce qui est déjà actif

Les grilles Boosts et Thésaurus ne sont pas vides au début de la démo. Venia livre un boost et trois
thésaurus, tous actifs avant que vous ne touchiez à quoi que ce soit. Ils façonnent déjà certains
résultats que vous allez montrer. Nommez-les pendant la visite, sinon l'audience attribuera un
classement à la mauvaise étape.

| Règle (nom dans la grille) | Type | Ce qu'elle fait | Où on la voit | Étapes qui la croisent |
|---|---|---|---|---|
| `Legacy - Tank products first, in Dresses and searches with dress` | boost | remonte chaque produit dont le nom contient Tank | la catégorie Dresses, et la page de résultats d'une recherche qui contient "dress"<br><br>pas la popup | 2.4 s'y ajoute, 2.5 l'étend à la popup, partie 4 |
| `Legacy (en) - trousers also finds pants, shorts` | expansion | `trousers` ramène aussi les pantalons et les shorts | cherchez `trousers` : 29 résultats, Portia Shorts en premier, Selena Pants 5e | 2.2 construit le même type de règle |
| `Legacy (fr, en) - robe = dress` | synonyme | le mot français trouve le mot anglais | cherchez `robe` : les mêmes 18 robes que `dress`, Candace Dress en premier<br><br>la règle Tank ne se déclenche pas, la recherche ne contient pas "dress" | 2.1 dit de ne pas faire ça : un thésaurus ne sert pas à traduire |
| `Legacy (locale fr_FR, fr_CA) - blazer also finds jackets, tanks` | expansion | langues françaises seulement | rien ici : `blazer` renvoie 0 en anglais | - |

**À souligner :** ces règles sont l'historique du marchand, pas un trucage de démo. La partie 2
s'y ajoute ; la remise à zéro n'enlève que ce que la démo a créé.

### 1.3 L'écran Résultats

Ouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results). Remplissez **Catalogue localisé** (COM Catalog, anglais), **Type de
requête** (**Search result** ou **Category listing**), puis un **Terme de recherche** ou une
**Catégorie**, et cliquez **Explication**.

Il lance la même recherche que la boutique : les mêmes boosts, le même thésaurus, les mêmes
produits épinglés et le même tri par défaut. Il laisse de côté les filtres et le tri choisis par
l'acheteur.

Ce qu'il y a à l'écran :

- **Produits correspondants - N produits (M épinglés)** : combien de produits correspondent, et
  combien sont épinglés dans cette catégorie.
- Un tableau dans l'ordre de la boutique : Code, Image, Nom, Score, Stock, Prix. Un produit épinglé
  porte une épingle sur son image.
- **x2 ( 1 boost)** sous un score veut dire qu'un boost a remonté ce produit : le multiplicateur,
  puis le nombre de boosts. L'écran ne nomme pas le boost. Ouvrez Merchandising > Boosts pour dire
  lequel c'était.
- Cliquez une ligne : **Détails du score** liste les champs qui ont correspondu
  (**Correspondances**), le **Score total**, puis le **Score après application des boosts**.
- **Un thésaurus ne laisse aucune trace.** Les produits ramenés par un synonyme ou une expansion
  sont dans la liste, mais aucune étiquette ne dit pourquoi. Le seul signe est le score : un
  produit trouvé par la règle a un score bien plus bas qu'un produit qui porte le mot.

Exemples dans l'état de départ. La dernière colonne dit quand revenir à la même requête :

| Requête | Ce qu'elle montre maintenant | Pourquoi, et quand revenir |
|---|---|---|
| Search result, `dress` | 18 produits.<br><br>Les cinq premiers sont tous des robes Tank, chacune marquée **x2 ( 1 boost)**.<br><br>Cliquez Angelina Tank Dress : 44,93, puis 89,85 après le boost | la règle Tank livrée (1.2).<br><br>Après l'étape 2.4, les robes en promotion portent aussi un boost |
| Search result, `tank` | 14 produits, aucune marque de boost | la règle Tank exige "dress" dans la recherche.<br><br>Après l'étape 2.4, les tanks en promotion portent une marque : ce boost couvre toutes les recherches |
| Search result, `trousers` | 29 produits, Portia Shorts en premier, aucune marque de boost.<br><br>Scores autour de 7, contre autour de 45 pour `dress` | l'expansion livrée `trousers` -> pants, shorts : ses produits ne portent pas le mot, donc leur score est bas |
| Search result, `jumper` | **Aucun produit n'a été trouvé** | pas encore de règle.<br><br>Après l'étape 2.1, les 8 produits du synonyme, sans marque |
| Category listing, Dresses | 12 produits, les robes Tank en tête, chacune marquée **x2 ( 1 boost)** | la règle Tank livrée couvre aussi la catégorie |
| Category listing, Default Category | **(0 épinglé)** | rien d'épinglé encore.<br><br>Après l'étape 2.6, **(1 épinglé)** : Karena Halter Dress, avec une épingle sur son image |

**Attention :** l'arbre **Catégorie** liste les catégories de tous les catalogues, avec des noms en
langues mélangées, et il ne filtre pas pendant la saisie. La catégorie Dresses de Venia s'affiche
**Robes**, sous Default Category. Dépliez l'arbre à la main avant la démo, pour savoir où cliquer.

**À souligner :** c'est le classement expliqué avant tout changement. Chaque étape de la partie 2
le déplace, et cet écran le prouve - la partie 4 y revient.

---

## Partie 2 - Action et réaction

Chaque étape suit le même schéma :

1. **Avant** - montrer la boutique.
2. **Back office** - faire un changement.
3. **Après** - recharger la boutique et montrer ce qui est apparu.

N'annulez pas le changement : l'étape suivante s'appuie dessus.

### 2.1 Créer un synonyme

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur emploie un mot, le catalogue un autre. La recherche ne trouve rien et la vente est perdue.
> - **Ce que ça fait :** Dit à Gally que deux mots veulent dire la même chose, dans les deux sens. Immédiat, sans réindexation.
> - **L'impact :** Moins de recherches sans résultat, sans toucher aux données produit.
> - **À dire :** "Vos clients ne parlent pas la langue de votre catalogue. Un synonyme, et l'impasse devient une vente."

1. **Avant :** cherchez `jumper` - **0 résultat**. Un acheteur britannique dit jumper, le
   catalogue emploie le mot américain, sweater. Les deux mots désignent le même vêtement.
2. **Back office :** ouvrez [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/create) - le formulaire de création s'ouvre.
3. Remplissez :
   - Nom : "Demo jumper", Actif : oui
   - Type de contexte : **Catalog localisé**, puis Catalogue(s) localisé(s) : COM English Catalog
   - Type de thésaurus : **Synonyme**
   - Synonymes : `jumper`, `sweater`
4. Cliquez **Créer**.
5. **Après :** cherchez `jumper` - **8 résultats** : Juno, Hanna, Echo, Roxana Cropped et Corina
   Lace-Back Sweater, puis trois cardigans dont la description dit sweater : Helena, Rosalina et
   Brigid Boucle.
6. Cherchez `sweater` - les mêmes 8, dans le même ordre.

**À souligner :**

- Pas de développeur, pas de réindexation. Cela s'applique à l'enregistrement.
- Un synonyme réunit des mots qui veulent dire exactement la même chose, dans la langue de la
  boutique : ici un mot britannique et un mot américain pour un même vêtement. Il marche dans
  tous les sens.
- Un cardigan n'est pas un jumper, donc `cardigan` reste hors de la liste. Un mot large qui doit
  ramener des mots plus précis (`knitwear` pour les sweaters et les cardigans) n'est pas non plus
  un synonyme. C'est une expansion - étape suivante.
- N'utilisez pas un thésaurus pour traduire (`robe` = `dress`). Chaque langue a son propre
  catalogue et son propre thésaurus.
- Le thésaurus compare les mots exacts, pas leurs variantes.

### 2.2 Créer une expansion

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un mot large, une saison ou un besoin, ne trouve rien : aucun produit ne porte ce mot.
> - **Ce que ça fait :** Un mot ramène une liste choisie de mots plus précis. Dans un seul sens.
> - **L'impact :** Le marchand construit un thème ou une saison depuis la recherche, sans créer de catégorie.
> - **À dire :** "Vous décidez ce qu'un mot large veut dire chez vous. Un terme, et toute une saison répond."

1. **Avant :** cherchez `office` - **0 résultat**.
2. **Back office :** [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/create) - le formulaire de création s'ouvre.
3. Remplissez :
   - Nom : "Demo office", Actif : oui
   - Type de contexte : Catalog localisé, puis Catalogue(s) localisé(s) : COM English Catalog
   - Type de thésaurus : **Expansion**
   - Terme de référence : `office`
   - Termes étendus : `blouse`, `cardigan`, `pants`
4. Cliquez **Créer**.
5. **Après :** cherchez `office` - **19 résultats** : quatre blouses d'abord (Serena, Penelope
   Peasant, Isabella Sleeveless, Aurora Sleeveless), puis cardigans et pantalons, et Candace
   Dress en dernier.

**À souligner :** une expansion va dans un seul sens. `office` ramène les blouses ; `blouse`
renvoie toujours ses 4 produits. C'est ainsi qu'un marchand construit une occasion, ou fait
ramener à un mot large les mots plus précis.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), une catégorie a le réglage **Nom de la catégorie
> cherchable**. Aujourd'hui `jewelry` ne trouve rien, alors que la catégorie existe. Avec ce
> réglage et une réindexation, le nom de la catégorie deviendrait un mot cherché et les bijoux
> reviendraient.

### 2.3 Répondre aux recherches que personne n'a prévues

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur tape un besoin ou une phrase qui ne correspond à aucun mot du catalogue.
> - **Ce que ça fait :** Quand la recherche normale ne trouve rien, Gally cherche par le sens (recherche vectorielle).
> - **L'impact :** La page sans résultat disparaît presque, sans liste de mots à entretenir.
> - **À dire :** "Quand les mots ne correspondent pas, Gally cherche par le sens. L'acheteur ne tombe jamais sur une page vide."

1. **Avant :** cherchez `a belt for my jeans` - **0 résultat**. Pareil pour `sparkly earrings` et
   `comfortable trousers for summer`.
2. **Back office :** allez dans [**Paramètres > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet **Recherche vectorielle**.
3. Dans **La configuration s'applique à:**, choisissez COM English Catalog.
4. Activez **Utiliser en cas d'absence de résultat**. Cliquez **Enregistrer**.
5. **Après :**
   - `a belt for my jeans` - Stretch Belt With Leather Clasp, puis deux ceintures en cuir tressé
   - `sparkly earrings` - Augusta, Gold Sol et Carmina Earrings
   - `comfortable trousers for summer` - Honora Wide Leg, Camilla Palazzo, Calista Linen Pants

**À souligner :** quand la recherche par mots ne trouve rien, Gally cherche par le sens. Le
thésaurus couvre les mots qu'on attend ; ceci couvre ceux auxquels on n'a pas pensé.

**Attention :**

- Utilisez ces phrases. `something to keep my neck warm` et `gift for my wife` donnent de
  mauvais premiers résultats.
- Le compteur affiche au plus 100 produits (la **Valeur K** du même formulaire), classés par
  proximité - pas un nombre de produits pertinents. Parlez de la première ligne, pas du nombre.
- À partir d'ici, aucune recherche n'affiche "0 résultat". Toutes les étapes qui partent de 0
  viennent avant celle-ci.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Recherche > Recherche vectorielle**](https://demo.gally.dev/admin/search/vector), les colonnes **Vectorisable** et
> **Prompt** choisissent quels attributs alimentent la recherche vectorielle, et le texte que Gally
> construit à partir d'eux. Aujourd'hui, seul **Product Name** est vectorisé. Ne cochez rien :
> une case est enregistrée tout de suite.

### 2.4 Créer un boost

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** La pertinence seule ne sait pas ce que le marchand veut vendre : promotions, nouveautés, une marque.
> - **Ce que ça fait :** Une règle fait monter les produits qui remplissent une condition, en plus de la pertinence, dans les recherches ou les catégories.
> - **L'impact :** Les priorités commerciales se voient dans chaque liste de résultats, sans trier chacune à la main.
> - **À dire :** "La pertinence décide ce qui correspond. Vous décidez ce qui passe en premier."

1. **Avant :** cherchez `tank`. Valeria Two-Layer Tank, avec le badge "On Sale", est 8e. Cherchez
   `pants` : Honora Wide Leg Pants, soldé lui aussi, est 6e.
2. **Back office :** ouvrez [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/create) - le formulaire de création s'ouvre.
3. Remplissez :
   - Nom : "Demo sale", Actif : oui
   - Catalogue(s) localisé(s) : COM English Catalog
   - Type de requête : **Search result**, Tous les termes de recherches
   - Règle virtuelle : **Ajouter une condition > Condition attribut**, **Promotion** est égal
     **vrai**
   - Modèle : **Constante**, Valeur du boost (%) : 100
4. Cliquez **Créer**.
5. **Après :** cherchez `tank` - Valeria Two-Layer Tank est 1er.
6. Cherchez `pants` - Honora Wide Leg Pants est 1er.

**À souligner :**

- Le formulaire a un bloc **Preview** : choisissez le catalogue localisé et un terme de recherche,
  puis cliquez **Prévisualiser** pour vérifier la règle avant de l'enregistrer.
- Le boost multiplie le score, il ne le remplace pas : sur `top`, Roxana Cropped Sweater, soldé,
  ne passe que de la 11e à la 6e place, et une robe soldée qui ne correspond que par sa
  description ne bouge pas.
- Il s'applique à toutes les recherches. `jumper` s'ouvre maintenant sur Roxana Cropped Sweater,
  et `office` sur Honora Wide Leg Pants.
- Le popup de la barre de recherche n'est pas concerné. C'est un type de requête à part,
  **Autocomplete** - étape suivante.

### 2.5 Étendre un boost à la barre de recherche

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** La fenêtre de la barre de recherche et la page de résultats peuvent montrer des produits différents pour le même mot.
> - **Ce que ça fait :** Une règle peut s'appliquer aux pages catégorie, à la page de résultats et à la fenêtre de la barre de recherche. Le marchand choisit.
> - **L'impact :** Le même message sur tout le parcours, des premières lettres tapées à la page de résultats.
> - **À dire :** "Une règle, appliquée où vous voulez - la fenêtre de recherche comprise."

Venia est livrée avec une règle, `Legacy - Tank products first, in Dresses and searches with dress` : sur les recherches qui contiennent
"dress", elle remonte les Tank dresses. Elle s'applique à la page de résultats, pas au popup de la
barre de recherche.

1. **Avant :** tapez `dress` et arrêtez-vous. Les produits du popup commencent par Candace Dress,
   puis Angelina Tank, Felicia Maxi, Veronica Maxi. Appuyez sur Entrée : la page de résultats
   montre Angelina, Valentina, Alexia Maxi, Karena Halter, Flora, Athena. Alexia et Karena sont
   soldées : le boost de l'étape 2.4 s'y ajoute à la règle Tank dress. Les deux listes diffèrent.
2. **Back office :** allez dans [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Tank), ouvrez **`Legacy - Tank products first, in Dresses and searches with dress`**.
3. Dans **Type de requête**, ajoutez **Autocomplete**, avec la même limitation de recherche. Enregistrer.
4. **Après :** tapez `dress` à nouveau. Le popup commence maintenant par Angelina, Valentina,
   Flora, Athena Tank Dress et Paulina Draped Tank Dress : les Tank dresses passent en tête.

**À souligner :**

- Une règle, trois endroits où elle peut s'appliquer - les pages catégorie, la page de résultats
  et la barre de recherche. Le marchand choisit lesquels.
- La page de résultats diffère toujours : Alexia Maxi et Karena Halter y sont 3e et 4e. Le boost
  soldes de l'étape 2.4 ne vaut que pour Search result, donc le popup ne le reçoit pas.

### 2.6 Épingler un produit sur la page d'accueil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Certains produits doivent être à une place précise - un lancement, la sélection de l'accueil - quel que soit le classement.
> - **Ce que ça fait :** Épingle un produit à une position dans une catégorie. Les autres gardent leur ordre automatique autour.
> - **L'impact :** La main là où ça compte, l'automatique partout ailleurs.
> - **À dire :** "Mettez ce produit exactement ici. Gally continue de classer le reste."

1. **Avant :** la rangée "Our selection" de la page d'accueil montre Gold Omni Bangle Set, Gold
   Cirque Earrings, Silver Cirque Earrings.
2. **Back office :** allez dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories).
3. Dans **Choisir un catalogue**, prenez COM Catalog ; dans **Choisir une langue**, prenez
   la langue anglaise.
4. Sélectionnez la **catégorie de tête** de l'arbre, **Default Category**.
5. Vérifiez que **Tri par défaut** est **Position**. Sinon l'épinglage est refusé.
   L'épingle vaut pour toutes les langues de la boutique.
6. Dans la liste des produits, trouvez **Karena Halter Dress** (`VD03`).
7. Cliquez **Épingler** et placez-la en premier. Cliquez **Enregistrer**.
8. **Après :** rechargez la page d'accueil. La robe ouvre la rangée "Our selection", avec son badge
   "On Sale".

**À souligner :** la rangée de la page d'accueil, c'est tout le catalogue dans son ordre marchand.
Le marchand décide de ce qui accueille l'acheteur.

### 2.7 Changer le tri par défaut d'une catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un seul ordre de tri ne convient pas à toutes les catégories : nouveautés, petits prix, meilleures ventes.
> - **Ce que ça fait :** Règle, catégorie par catégorie, l'ordre dans lequel la page s'ouvre.
> - **L'impact :** Chaque catégorie s'ouvre sur ce qui la vend le mieux.
> - **À dire :** "Chaque catégorie s'ouvre triée comme ses acheteurs achètent."

1. **Avant :** ouvrez [Accessories > Jewelry](https://demo.gally.dev/example/com_en/category/cat_5). Gold Omni Bangle Set (78) est premier.
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Default Category > Accessories > Jewelry**.
3. Passez **Tri par défaut** à **Price**. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
4. **Après :** rechargez la boutique avec **F5**. Jewelry s'ouvre du moins cher au plus cher : Gold
   Sol Earrings et Silver Sol Earrings à 48, et Night Out Collection à 156 en dernier.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes), la colonne **Triable** fait d'un attribut une option
> de tri dans la boutique, par exemple **Material**. L'option apparaîtrait tout de suite, mais le
> tri ne marcherait qu'après une réindexation.

### 2.8 Forcer une facette et la mettre en premier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Gally n'affiche un filtre que si la plupart des produits l'ont. Un filtre qui porte le message du marchand peut rester caché, ou tout en bas.
> - **Ce que ça fait :** Force l'affichage d'un filtre et fixe sa position.
> - **L'impact :** Le marchand met en avant le filtre qui vend la marque ou aide l'acheteur à choisir.
> - **À dire :** "Gally choisit les filtres tout seul. Vous pouvez quand même imposer celui qui compte pour vous, en tête."

1. **Avant :** ouvrez [Accessories](https://demo.gally.dev/example/com_en/category/cat_3). Pas de filtre Brand : seuls 4 des 24 produits ont une
   marque. Par défaut, Gally n'affiche un filtre que si au moins 90 % des produits de la page ont
   cet attribut, et il le recalcule pour chaque page, chaque recherche et chaque filtre.
2. **Back office :** allez dans [**Recherche > Facettes**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=accessory_brand). Dans le panneau **Catégories** à gauche,
   sous **Par catégorie**, sélectionnez **Default Category > Accessories**.
3. Sur la ligne de l'attribut de marque - libellé **Marque** dans le back office :
   - Affichage : **Affiché**
   - Position : **1**

   Il n'y a pas de bouton Enregistrer : chaque changement est enregistré tout de suite.
4. **Après :** rechargez. "Brand" est le premier filtre : Luma 3, Venia 2. Ouvrez Jewelry - rien
   n'a changé.

**À souligner :** Gally le masquait par défaut. Le marchand est passé outre, pour cette catégorie
seulement.

### 2.9 Ajouter un attribut à la barre de recherche

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne peut pas affiner avant d'arriver sur la page de résultats.
> - **Ce que ça fait :** Fait apparaître un attribut comme section dans la fenêtre de recherche, avec des valeurs qui suivent la saisie.
> - **L'impact :** L'acheteur affine en tapant : moins d'étapes jusqu'au produit.
> - **À dire :** "Vous choisissez quels attributs peuvent apparaître pendant la saisie. Gally montre ceux qui vont avec la recherche."

1. **Avant :** tapez `necklace`. Des sections Color et Material - pas de marque.
2. **Back office :** allez dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=accessory_brand).
3. Sur l'attribut de marque (**Marque**), cochez **Affiché dans l'autocomplete**. La case est enregistrée
   tout de suite, sans bouton Enregistrer.
4. **Après :** tapez `necklace` - une nouvelle section Brand : Luma 2, Venia 1.
5. Tapez `dress` - pas de section Brand : aucune robe n'a de marque. Les sections suivent la
   requête.

**À souligner :** le marchand choisit quels attributs peuvent apparaître : Color, Material, Size,
Style, et maintenant Brand. Gally choisit ceux qui vont avec la requête, et leurs valeurs :
`necklace` montre une section Brand, `dress` non.

**Attention :** les compteurs sont petits - seuls quelques accessoires ont une marque.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> **Recherchable** est sur cet écran. Les autres colonnes sont dans [**Recherche > Configuration >
> Attributs**](https://demo.gally.dev/admin/search/configuration/attributes), page **Attributs recherchables**. Montrez les colonnes, ne les cochez pas :
> une case est enregistrée tout de suite.
>
> - **Recherchable** - cette case est cochée pour **Marque**. C'est pour cela que `luma` trouve
>   3 produits, dont le Carmina Necklace : le mot n'est dans aucun nom ni aucune description de
>   produit, seulement dans cet attribut. Montrez-le en direct : c'est une recherche dans la
>   boutique, rien à cocher ici.
> - **Poids dans la recherche** - combien compte une correspondance dans cet attribut. Augmentez
>   **Material**, et `cashmere` placerait les hauts en cachemire avant les produits qui n'en parlent
>   que dans leur description.
> - **Utilisé dans le correcteur** - les mots de l'attribut alimentent la correction des fautes.
> - **Recherchable par proximité** - des mots trouvés proches l'un de l'autre dans cet attribut classent
>   plus haut.
> - **Analyseur** - une colonne visible, avec une liste déroulante sur chaque ligne : comment le
>   texte est découpé en mots. Un réglage de développeur ; nommez-le seulement.

### 2.10 Rendre une catégorie virtuelle

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une catégorie remplie à la main est périmée dès que le catalogue change.
> - **Ce que ça fait :** Remplit une catégorie par une règle sur un attribut : un pays de fabrication, les nouveautés, les outils sans fil. Elle se met à jour toute seule quand les produits changent.
> - **L'impact :** Des pages thème, nouveautés ou collection qui s'entretiennent toutes seules.
> - **À dire :** "Écrivez la règle une fois. La catégorie reste à jour toute seule."

1. **Avant :** ouvrez [New Products](https://demo.gally.dev/example/com_en/category/cat_7). 1 produit : Venia Stylist Consultation.
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Default Category > New Products**.
3. Activez **Catégorie virtuelle**.
4. Règle : **Nouveauté** (l'attribut nouveauté) est égal **vrai**. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
5. **Après :** rechargez. **12 produits**, tous avec le badge "New" : Night Out Collection, Luna
   Scarf, Angelina et Athena Tank Dress, Selena Pants, et d'autres.

**À souligner :**

- La catégorie se remplit maintenant à partir des données produit. Un produit marqué nouveau demain
  y apparaît de lui-même, et en sort quand la marque disparaît.
- La consultation n'y est plus : elle n'est pas marquée nouvelle.

**Attention :** le compteur à côté de la catégorie dans le menu reste à 1. Cliquez sur la page.

### 2.11 Créer des produits associés pour toute une catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Choisir les produits associés à la main, produit par produit, ne tient pas sur un vrai catalogue.
> - **Ce que ça fait :** Une règle donne des produits associés à tous les produits d'une catégorie.
> - **L'impact :** Chaque fiche produit suggère quelque chose, pour le travail d'une seule règle : plus de pages vues, des paniers plus gros.
> - **À dire :** "Une règle, et chaque produit de la catégorie en recommande d'autres."

1. **Avant :** ouvrez [Claudia Crochet Dress](https://demo.gally.dev/example/com_en/product/VD10) (`VD10`). Pas de bandeau de recommandation : cette
   boutique n'a aucune règle de recommandation.
2. **Back office :** ouvrez [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/create) - le formulaire de création s'ouvre.
3. Remplissez :
   - Actif : oui, Nom : "Demo related"
   - Catalogue(s) localisé(s) : COM English Catalog
   - Applied to : **Related product**
4. Règle source (**Source rule engine**) - quels produits reçoivent la recommandation :
   1. Cliquez **Ajouter une condition**, puis **Condition attribut**.
   2. Attribut : **Catégorie** (l'attribut catégorie). Opérateur : **est égal**.
   3. Dans l'arbre des catégories, choisissez **Default Category > Dresses**.
5. Activez la règle cible (**Enable target rule**). Règle cible (**Target rule engine**) - ce qui est recommandé : la même condition, la même catégorie.
6. Cliquez **Créer**.
7. **Après :** rechargez la robe. Un bandeau montre six autres robes : Petra Sundress, Athena Tank,
   Alexia Maxi, Valentina Tank, Paulina Draped Tank, Flora Tank.
8. Ouvrez **Candace Dress** - elle reçoit elle aussi six robes.
9. Ouvrez **Rowena Skirt** - rien n'a changé.

**À souligner :**

- Une règle, aucune liste de produits : elle couvre toutes les robes, et une nouvelle robe la
  rejoint toute seule.
- Ce sont des règles, pas un apprentissage sur les acheteurs. La liste vient dans un ordre fixe,
  moins le produit affiché - "le même rayon", pas une recommandation personnelle.

### 2.12 Créer un cross-sell pour le panier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Le panier est la dernière occasion d'ajouter un article, et il ne propose souvent rien.
> - **Ce que ça fait :** Une règle suggère des produits qui vont avec le contenu du panier.
> - **L'impact :** Un panier moyen plus élevé, au moment où l'acheteur achète.
> - **À dire :** "Ce qui va avec le panier, suggéré au moment de payer."

1. **Avant :** ajoutez **Johanna Skirt** au panier et ouvrez le panier. Pas de bandeau de
   suggestion.
2. **Back office :** [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/create) - le formulaire de création s'ouvre.
3. Remplissez :
   - Actif : oui, Nom : "Demo cross-sell"
   - Catalogue(s) localisé(s) : COM English Catalog
   - Applied to : **Cross-sell**
4. Règle source (**Source rule engine**) : **Catégorie** est égal **Default Category > Bottoms > Skirts**.
5. Activez la règle cible (**Enable target rule**). Règle cible (**Target rule engine**) : **Catégorie** est égal **Default Category > Accessories > Belts**.
6. Cliquez **Créer**.
7. **Après :** rechargez le panier. Un bandeau de suggestion montre les quatre ceintures : Stretch
   Belt With Leather Clasp, Thin Leather Braided Belt, Thick Leather Braided Belt, Laser Cut Stretch Belt.
8. Remplacez la jupe par **Pomona Skirt** - les mêmes quatre. Toute jupe les reçoit.

**À souligner :** la fiche produit d'une jupe montre maintenant les ceintures elle aussi. Sans
règle de produits associés, la fiche produit se rabat sur le cross-sell.

---

## Partie 3 - Ce que Gally fait tout seul

Le marchand a fait 12 changements en partie 2. Tout le reste de la boutique est le comportement
par défaut de Gally, et cette partie le montre. Gardez tous les changements de la partie 2 : les
exemples ci-dessous évitent ce qu'elle a changé.

### 3.1 Des filtres qui suivent la catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une seule liste de filtres pour toute la boutique ne sert à rien : un filtre de format de livre n'a pas de sens sur un crayon.
> - **Ce que ça fait :** Gally choisit, pour chaque page, les filtres que la plupart de ses produits ont.
> - **L'impact :** Des filtres utiles sur chaque page, sans réglage par catégorie.
> - **À dire :** "Personne n'a configuré ces filtres. Gally les choisit pour chaque page."

1. Ouvrez la catégorie de tête, [Default Category](https://demo.gally.dev/example/com_en/category/cat_2), et regardez les filtres du catalogue entier
   (85 produits) : Category, Price, Availability, Color, Material, Date_of_manufacture.
   Passez sur le dernier : il affiche un code brut.
   Manufacture_location n'y est pas : son filtre revient comme une seule tranche de distance,
   200 km et plus, avec 84 produits, donc la boutique le masque.
2. Ouvrez [Tops](https://demo.gally.dev/example/com_en/category/cat_8) (24 produits). S'ajoutent : Size et Style.
3. Ouvrez [Accessories > Jewelry](https://demo.gally.dev/example/com_en/category/cat_5) (14 produits). Ni Size ni Style : les bijoux n'en ont pas.
4. Ouvrez [Accessories > Belts](https://demo.gally.dev/example/com_en/category/cat_4) (4 produits). Size revient - chaque ceinture a une taille - mais
   pas Style, ni Brand. Color disparaît aussi : les quatre ceintures sont Cocoa.

**À souligner :** la règle des 90 % de l'étape 2.8 à l'oeuvre. Personne n'a configuré ces
filtres : Gally les choisit pour chaque page, chaque recherche et chaque filtre.

N'ouvrez pas Accessories elle-même ici : l'étape 2.8 y a forcé le filtre Brand.

### 3.2 Des compteurs qui restent complets

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Si cocher un filtre cache les autres choix, l'acheteur doit revenir en arrière pour comparer.
> - **Ce que ça fait :** Le filtre coché garde toutes ses valeurs avec leur compte complet. Les autres filtres ne comptent que la sélection.
> - **L'impact :** L'acheteur combine ses choix librement et voit toujours où sont les produits.
> - **À dire :** "Cochez une marque : les autres marques restent là, avec leurs compteurs."

1. Ouvrez [Tops](https://demo.gally.dev/example/com_en/category/cat_8) (24 produits).
2. Dans **Material**, cochez **Cashmere**.

**Vous devez voir :**

- 4 produits : Rosalina, Sabina Hooded, Helena Cardigan, Echo Sweater.
- Le filtre Material liste toujours toutes les matières avec leur compteur complet : Cotton 15,
  Rayon 6, Acrylic 4, et les autres. Cochez-en une deuxième et les produits s'additionnent.
- Style ne compte plus que les hauts en cachemire : Long Sleeve 3, Open Front 3.

### 3.3 Fautes de frappe et mots qui se prononcent pareil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les acheteurs font des fautes. Sans aide, une faute de frappe donne zéro résultat.
> - **Ce que ça fait :** Gally corrige les fautes de frappe et rapproche les mots qui se prononcent pareil. Rien à configurer.
> - **L'impact :** Les fautes de frappe ne coûtent plus de ventes.
> - **À dire :** "Vos clients tapent mal. Gally les comprend quand même."

1. Cherchez `skrit` - 13 résultats, avec les mêmes trois premiers que `skirt` : Johanna, Rowena,
   Pomona. Le boost soldes de l'étape 2.4 remonte Johanna Skirt en premier.
2. Cherchez `earings` - 8 résultats, avec les mêmes trois premiers que `earrings`.
3. Cherchez `kardigan` - les 7 cardigans : Helena, Carina, Phoebe et les autres.

**À souligner :**

- Les étapes 1-2 relèvent de la tolérance aux fautes.
- L'étape 3 change la première lettre, ce que la tolérance aux fautes ne fait jamais. Elle marche
  parce que les mots se prononcent pareil (correspondance phonétique).
- Aucun message "vouliez-vous dire". L'acheteur obtient simplement des résultats.
- Ce sont des réglages par défaut de toute la boutique, dans [**Paramètres > Configurations**](https://demo.gally.dev/admin/settings/configurations/relevance),
  onglet **Pertinence** : **Recherche approchante**, **Recherche phonétique**, **Minimum should
  match**, **Recherche par proximité**. Ils s'appliquent tout de suite, mais cette démo ne les
  change pas.

### 3.4 Le nom compte plus que la description

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un mot perdu dans une longue description ne doit pas passer devant un produit qui porte ce nom.
> - **Ce que ça fait :** Chaque attribut a un poids. Le nom du produit pèse plus que la description.
> - **L'impact :** Les produits les plus évidents arrivent en premier.
> - **À dire :** "Un mot dans le nom compte plus qu'un mot dans la description : le produit évident passe en premier."

1. Cherchez `lace` - 6 produits.

**Vous devez voir :**

- D'abord, les trois qui ont "Lace" dans leur nom : Liana Lace Shorts, Corina Lace-Back Sweater,
  Emilia Cropped Lace Top.
- En dernier, les trois qui ne parlent de dentelle que dans leur description : Anna Draped Top,
  Cora Open-Back Tank, Jillian Top.

Aucun des six n'est soldé, donc le boost de l'étape 2.4 ne change pas cet ordre.

**À souligner :** par défaut, le nom du produit pèse dix fois plus que les autres champs. Le poids
de chaque attribut se règle dans [**Recherche > Configuration > Attributs**](https://demo.gally.dev/admin/search/configuration/attributes), page **Attributs recherchables**
(étape 2.9), et s'applique après une réindexation.

### 3.5 Des recherches suggérées

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne sait pas toujours comment formuler ce qu'il cherche.
> - **Ce que ça fait :** Propose des recherches faites par de vrais acheteurs, en gardant seulement celles qui ont trouvé quelque chose.
> - **L'impact :** L'acheteur est guidé vers des recherches qui marchent, et personne n'entretient la liste.
> - **À dire :** "Ces suggestions viennent de vos propres clients. Pas de fautes, pas d'impasses."

1. Tapez `dre` et attendez, sans appuyer sur Entrée. Section des recherches populaires : "hot weather dress", "summer dress", "cocktail
   dress" et d'autres.

Dans une fenêtre étroite, les recherches suggérées sont sous l'onglet **Suggestions**.

**À souligner :** les recherches suggérées viennent de ce que les acheteurs ont réellement cherché
dans cette boutique. Personne ne les a écrites.

### 3.6 Une barre de recherche, plusieurs types de contenu

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les guides et les articles vivent à part des produits, dans une autre recherche ou dans aucune.
> - **Ce que ça fait :** Une seule recherche couvre les produits, les catégories et les pages de contenu, chacun classé à sa façon.
> - **L'impact :** Le contenu qui aide à choisir se trouve depuis la même barre, et mène aux produits.
> - **À dire :** "Une barre de recherche pour les produits, les catégories et les articles."

1. Tapez `dress` et attendez, sans appuyer sur Entrée. Sous les catégories, le popup a une section
   **Blog** : les articles qui correspondent au mot, les mêmes que l'onglet Articles au point 3 ci-dessous. Si le popup montre
   des onglets, la fenêtre est trop étroite : cliquez **Blog**.
2. Appuyez sur Entrée. La page de résultats montre 18 produits.
3. Passez de **Produits** à **Articles**. 27 articles, menés par "The Cocktail Dress Code, Decoded" et "Finding Your Dress Size Online".

**À souligner :**

- Gally indexe plus que des produits. Il indexe aussi les catégories et le contenu CMS - dans
  cette boutique, les articles du blog, qui sont des pages CMS.
- Chaque type de contenu est un type à part dans Gally, avec ses propres champs, filtres et
  classement. Des blocs CMS, des pages magasin ou des entrées de FAQ peuvent être indexés de la
  même façon, comme un type de plus.
- Une seule barre de recherche les sert tous. La boutique décide comment montrer chacun.

---

## Partie 4 - Dans l'autre sens

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Sans données, le marchand règle sa recherche à l'aveugle.
> - **Ce que ça fait :** La boutique envoie les recherches, les produits vus et les ajouts au panier. Gally montre ce qui est cherché, ce qui convertit, et pourquoi un produit est classé là.
> - **L'impact :** Le marchand sait quelle recherche corriger en premier, et vérifie qu'un changement a marché.
> - **À dire :** "Gally montre ce que vos clients cherchent et ce qui convertit : vous savez quoi corriger ensuite."

Chaque recherche, vue de produit et ajout au panier dans la boutique est envoyé à Gally.

1. Dans la boutique, cliquez le bouton **Gally Insights**, en bas à gauche. Le panneau liste
   les événements envoyés par la boutique.
2. Dans le back office, rouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage), COM Catalog en
   anglais, comme en [1.1](#11-le-tableau-de-bord-utilisation-de-la-recherche). Les recherches faites pendant la démo s'ajoutent aux
   compteurs. `jumper` et `office`, cherchés aux étapes 2.1 et 2.2 avant que leur règle n'existe,
   peuvent maintenant apparaître dans **Recherches sans résultat** : le tableau enregistre les
   recherches passées, même une fois qu'une règle les a corrigées.
3. Rouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results) et rejouez les requêtes de [1.3](#13-lécran-résultats). `dress` et `tank`
   montrent maintenant le boost promotions de l'étape 2.4, `jumper` trouve les 8 produits de
   l'étape 2.1, et Default Category affiche **(1 épinglé)**.

**Attention :** les événements sont traités chaque minute, mais le délai avant que le tableau de
bord les affiche n'a pas été mesuré. Faites quelques recherches avant la démo plutôt que de compter
dessus en direct.

**À souligner :** le marchand vérifie ici qu'un changement a fait ce qu'il voulait, et voit la
prochaine recherche à corriger.

---

## Si quelque chose cloche

- **Une recherche donne des résultats là où le guide dit 0** - la démo précédente n'a pas été
  remise à zéro, ou l'étape 2.3 est déjà faite. Vérifiez [Recherche > Thésaurus](https://demo.gally.dev/admin/search/thesaurus/grid) et [Paramètres >
  Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet Recherche vectorielle.
- **Le tri n'a pas changé** - rechargez avec F5.
- **Le popup ne montre ni articles ni recherches suggérées** - la fenêtre de la boutique fait 768
  pixels ou moins, le popup utilise donc des onglets. Élargissez la fenêtre, ou cliquez **Blog**
  ou **Suggestions**.
- **Un boost ne change rien** - vérifiez le terme cherché. Chaque étape de boost indique le terme à
  utiliser.
- **Le bandeau du panier n'apparaît pas** - vérifiez que c'est bien une jupe, et pas un autre
  produit, qui est dans le panier.

## Ce qui ne se montre pas en direct

Certains réglages ne s'appliquent qu'après une réindexation du catalogue. Sur la pile de démo,
réindexer veut dire recharger toutes les données d'exemple, ce qui efface aussi tous les
changements de cette démo. Chacun est expliqué, sans cliquer, dans l'étape qui traite du même
sujet :

- les attributs vectorisés et leurs prompts - étape [2.3](#23-répondre-aux-recherches-que-personne-na-prévues)
- utiliser le nom de la catégorie dans la recherche produit - étape [2.2](#22-créer-une-expansion)
- rendre un attribut triable - étape [2.7](#27-changer-le-tri-par-défaut-dune-catégorie)
- attributs cherchables, poids de recherche, correction orthographique, span, analyseur - étape [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche)
- les réglages de pertinence (ils s'appliquent tout de suite, mais la partie 3 s'appuie sur les
  valeurs par défaut) - étape [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil)

## Ce qui relève de la boutique, pas de Gally

Ne présentez pas ceci comme des fonctions de Gally :

- masquer un filtre qui n'a qu'une seule valeur
- les catégories du popup de recherche (une recherche de texte faite dans le navigateur)
- les pastilles de couleur, "voir plus" après cinq options, le popup qui attend deux caractères
- la règle de disponibilité et le bouton "ajouter au panier" désactivé
- l'upsell : la fiche produit a un bandeau de montée en gamme, mais Venia n'a aucune règle d'upsell, donc il reste caché

## À éviter dans cette boutique

Les résultats ci-dessous sont ceux de l'état de départ. Après l'étape 2.3, une recherche qui ne
trouvait rien renvoie à la place la liste de la recherche vectorielle.

- **Faire la démo en français** - les textes produits y sont aussi en anglais, et la barre de
  recherche n'a pas de recherches suggérées.
- **Le dernier filtre de la catégorie de tête** - il affiche un code brut, "Date_of_manufacture".
- **Chercher `jewelry`** - cela renvoie 0, alors qu'une catégorie porte ce nom.
- **Promettre un ordre de tailles** - aucun mode de tri ne donne XS, S, M, L, XL dans cet ordre.
- **Les recherches suggérées hors robes** - l'historique contient des recherches de robes,
  "shoes", que cette boutique ne vend pas, et quelques recherches sur les conditions de vente
  ("terms of sale", "sale conditions").

## Remise à zéro

Parcourez cette liste après la démo, ou avant si la vérification de l'état de départ a échoué.

1. [Recherche > Thésaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo) - supprimez "Demo jumper" et "Demo office".
2. [Paramètres > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet Recherche vectorielle, COM English Catalog -
   Utiliser en cas d'absence de résultat **désactivé**.
3. [Merchandising > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo) - supprimez "Demo sale" ; `Legacy - Tank products first, in Dresses and searches with dress` : types de requête de
   nouveau limités à **Category listing** et **Search result**.
4. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), catégorie de tête (**Default Category**) - Karena Halter Dress **désépinglée** (bouton **Détacher**).
5. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Default Category > Accessories > Jewelry** - Tri par défaut **Position**.
6. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Default Category > New Products** - Catégorie virtuelle **désactivée**, règle vidée.
7. [Recherche > Facettes](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=accessory_brand), panneau Catégories, **Default Category > Accessories**, Marque - Affichage **Auto**, sans position.
8. [Paramètres, onglet Attributs](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=accessory_brand) - Marque, Affiché dans l'autocomplete **décoché**.
9. [Merchandising > Recommandations > Recommandations automatiques](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo) - supprimez "Demo related" et "Demo cross-sell".
10. Dans la boutique, videz le panier.
11. Vérifiez à nouveau l'état de départ (Avant de commencer, étape 4).

Remettre une facette ou une configuration enregistre la valeur par défaut au lieu de la supprimer.
La boutique se comporte exactement comme avant.

---

Chaque étape, compteur et nom de produit a été vérifié sur une instance réelle le 2026-11-02, via
l'API du back office : les étapes dans cet ordre, chaque changement gardé, puis la remise à zéro.
Le 2026-11-09, un script Playwright a parcouru le guide de la boutique papershop dans les écrans
du back office et de la boutique, et les libellés d'écran de ce guide ont été corrigés d'après ce
passage.
Revérifié le 2026-12-03 sur une instance locale : écrans du back office en lecture seule, et
partie 2 appliquée avec la partie 3 mesurée, puis remise à zéro. Les autres boutiques d'exemple sont décrites dans leurs fiches - voir
[`README.md`](README.md).
