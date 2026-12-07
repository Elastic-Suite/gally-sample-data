[English](../en/demo-fashion.md)

# Guide de démo Gally - Mode

> Script de démo. Pour les faits et chiffres de cette boutique, voir [`catalog-fashion.md`](catalog-fashion.md).

Ce guide déroule une démo Gally dans deux fenêtres : le back office et la boutique d'exemple. On
fait quelque chose dans le back office, on recharge la boutique, et on montre ce qui est apparu.

- **Public :** un marchand ou un product owner - quelqu'un qui utilisera le back office.
- **La question à laquelle il répond :** "qu'est-ce que je contrôle, et qu'est-ce que j'obtiens
  sans rien faire ?"
- **Il vous faut :** des notions de base de Gally (ce que sont un catalogue, une facette, un boost)
  et une pile locale avec les données d'exemple chargées.
- **Boutique utilisée :** Mode (`fashion_fr`), la boutique française du catalogue Fashion : vêtements femme et homme, chaussures,
  sport, accessoires et bijoux, en français. Ses chiffres et références sont dans
  [`catalog-fashion.md`](catalog-fashion.md).
- **Durée :** environ 35 minutes, ou 25 sans la partie 3 **(estimation)**.

Le guide a quatre parties :

1. [**Le back office**](#partie-1---le-back-office) - un court tour des menus que la démo utilise. Rien n'est encore changé.
2. [**Action et réaction**](#partie-2---action-et-réaction) - 12 actions dans le back office. Chacune s'ajoute aux précédentes.
   Rien n'est annulé avant la fin de la démo.
3. [**Ce que Gally fait tout seul**](#partie-3---ce-que-gally-fait-tout-seul) - boutique seulement : ce qui marche sans réglage, tous les
   changements toujours en place.
4. [**Dans l'autre sens**](#partie-4---dans-lautre-sens) - ce que la boutique renvoie au back office.

---

## Avant de commencer

1. Ouvrez la boutique : `https://demo.gally.dev/example/fashion_fr`. La page d'accueil doit
   s'afficher.
2. Ouvrez le back office : `https://demo.gally.dev/fr`. Connectez-vous avec `admin@example.com` /
   `apassword`.
3. Placez les deux fenêtres côte à côte. Gardez la fenêtre de la boutique **plus large que 768
   pixels** : plus étroite, le popup de recherche passe en onglets (Produits, Blog, Suggestions) et
   ne montre que l'onglet Produits tant qu'on n'en clique pas un autre.
4. Vérifiez l'état de départ dans la boutique :
   - chercher `stiletto` - **0 résultat**
   - chercher `réveillon` - **0 résultat**
   - la rangée "Notre sélection" de la page d'accueil commence par Robe longue drapée en jersey Muse

   Dans le back office, les cinq éléments "Demo fsh 2.x" sont livrés désactivés : deux dans
   [Recherche > Thésaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh), un dans [Merchandising > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh), deux dans
   [Recommandations automatiques](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh).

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
| [2.1](#21-activer-un-synonyme-préparé) | back office | activer un synonyme préparé | 0 résultat devient 4 |
| [2.2](#22-activer-une-expansion-préparée) | back office | activer une expansion préparée | 0 résultat devient 28 pièces de soirée |
| [2.3](#23-répondre-aux-recherches-que-personne-na-prévues) | back office | activer la recherche vectorielle sans résultat | des phrases courtes trouvent lunettes, tenue de yoga, sandales |
| [2.4](#24-activer-un-boost-préparé) | back office | activer un boost préparé | le cuir passe devant, étiqueté |
| [2.5](#25-activer-un-boost-nouveautés-préparé) | back office | activer un boost préparé sur les nouveautés | les nouveautés prennent la tête |
| [2.6](#26-épingler-un-produit-sur-la-page-daccueil) | back office | épingler un produit | la page d'accueil change |
| [2.7](#27-changer-le-tri-par-défaut-dune-catégorie) | back office | changer le tri par défaut d'une catégorie | la catégorie s'ouvre par prix |
| [2.8](#28-forcer-une-facette-et-la-mettre-en-premier) | back office | forcer une facette et la déplacer | un filtre masqué apparaît en premier |
| [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche) | back office | ajouter un attribut à l'autocomplétion | une nouvelle section dans la barre de recherche |
| [2.10](#210-rendre-une-catégorie-virtuelle) | back office | rendre une catégorie virtuelle | une catégorie vide reçoit 36 produits |
| [2.11](#211-activer-des-produits-associés-préparés-pour-toute-une-catégorie) | back office | activer une règle de produits associés préparée pour une catégorie | chaque collant en montre d'autres |
| [2.12](#212-activer-un-cross-sell-préparé-pour-le-panier) | back office | activer un cross-sell préparé entre catégories | toute cape suggère des chapeaux |
| [3.1](#31-des-filtres-qui-suivent-la-catégorie) | boutique | ouvrir quatre catégories | des filtres différents dans chacune, sans réglage |
| [3.2](#32-des-compteurs-qui-restent-complets) | boutique | cocher une marque | des compteurs qui restent complets |
| [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil) | boutique | chercher avec des fautes | les bons produits malgré tout |
| [3.4](#34-le-nom-compte-plus-que-la-description) | boutique | chercher `velours` | les noms avant les descriptions |
| [3.5](#35-des-recherches-suggérées) | boutique | taper `rob` | des recherches suggérées venues de vrais acheteurs |
| [3.6](#36-une-barre-de-recherche-plusieurs-types-de-contenu) | boutique | taper, puis chercher `robe` | produits et articles depuis une seule barre |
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
   - [**Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid) : des règles qui remontent certains produits dans les résultats de recherche
     (étapes 2.4, 2.5).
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
Ici, choisissez toujours Fashion, en français ("Fashion - Mode (fr)"
dans une liste de catalogues localisés).

### 1.1 Le tableau de bord Utilisation de la recherche

Ouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage). Choisissez **Fashion** dans **Choisir un catalogue**, puis
le français dans **Choisir une langue**. Laissez **Période** vide : le tableau de bord compte alors
tout l'historique.

- **Choisir une langue** démarre sur **Toutes les langues**, qui mélange les recherches
  françaises, anglaises et allemandes. Choisissez le français avant de commenter un chiffre.
- **L'historique est livré avec les données d'exemple.** Il a été généré, pas enregistré auprès de
  vrais acheteurs, pour que l'écran ait quelque chose à montrer sur une installation neuve. Vos
  propres recherches pendant la démo s'y ajoutent.

Ce qu'il y a à l'écran, de haut en bas :

| Élément | Ce qu'il compte | Quoi dire, avec les chiffres de la boutique française |
|---|---|---|
| 9 compteurs :<br>**Recherches**<br>**Catégories vues**<br>**Produits vus**<br>**Produits ajoutés au panier**<br>**Commandes**<br>**Visiteurs uniques**<br>**Sessions**<br>**Sessions avec recherche**<br>**Recherches par session** | les événements envoyés par la boutique, et les visites auxquelles ils appartiennent | **Sessions avec recherche** affiche 74,76 % : la plupart des visiteurs utilisent la recherche, elle vaut la peine d'être réglée |
| **Recherches populaires** | les 10 recherches faites dans le plus de sessions, en ne comptant que celles qui ont trouvé quelque chose.<br><br>Colonnes :<br>Terme<br>Sessions<br>Visiteurs uniques<br>**Nb résultats (moy.)**<br>**Taux de conv.** | robe en tête, puis robe noire et robe noire courte.<br><br>Le **Taux de conv.** est la part des sessions avec cette recherche qui ont fini par une commande |
| **Recherches sans résultat** | les recherches qui n'ont rien trouvé, par nombre de sessions | stiletto, bikini, réveillon<br><br>voir la note plus bas |
| **Sessions avec et sans recherche** | un graphique en anneau des deux parts | la même répartition que le compteur, en image |
| **Taux de conversion** | trois barres : Global, Avec recherche, Sans recherche | les sessions avec recherche convertissent au moins deux fois plus que les sessions sans.<br><br>Aucune valeur n'est écrite sur les barres |

**Le tableau des recherches sans résultat est le point de départ de la partie 2.** `stiletto` et
`réveillon` sont les deux mots que les étapes 2.1 et 2.2 vont corriger : aujourd'hui, les deux
renvoient 0 dans la boutique. Son bouton **Créer un thésaurus** ouvre Recherche > Thésaurus,
l'écran de ces deux étapes. `bikini` reste sans résultat jusqu'à l'étape 2.3. Dites-le ainsi :
c'est ici que le marchand repère quoi corriger ensuite.

**Attention :** **Nb résultats (moy.)** vient de l'historique livré, pas du catalogue
d'aujourd'hui : `robe` y affiche 35, contre 44 produits dans une recherche en direct. Ne comparez
pas les deux.

**À souligner :** les recherches suggérées de l'étape 3.5 viennent des mêmes données. Gally les
filtre : pas de fautes de frappe, pas de recherche sans résultat, rien de plus de 180 jours.

### 1.2 Ce qui est déjà actif

Les grilles Boosts et Thésaurus ne sont pas vides au début de la démo. La boutique française a un
boost, un synonyme et une expansion actifs avant que vous ne touchiez à quoi que ce soit. Ils
façonnent déjà certains résultats que vous allez montrer. Nommez-les pendant la visite, sinon
l'audience attribuera un classement à la mauvaise étape.

| Règle (nom dans la grille) | Type | Ce qu'elle fait | Où on la voit | Étapes qui la croisent |
|---|---|---|---|---|
| `fsh: sale items first in Dresses & Jumpsuits` | boost | remonte les produits en promotion | la catégorie Robes & Combinaisons, et la page de résultats d'une recherche qui contient "robe" ou "dress"<br><br>pas la popup | 2.5 ajoute une deuxième règle par-dessus, partie 4 |
| `fsh fr: chandail = pull` | synonyme | les deux mots se trouvent l'un l'autre, dans les deux sens | cherchez `chandail` ou `pull` : les mêmes 19 produits | 2.1 construit le même type de règle |
| `fsh fr: veste + manteau, trench` | expansion | `veste` ramène aussi les manteaux et les trenchs | cherchez `veste` : 38 résultats, les vestes d'abord, puis manteaux et trenchs à partir de la 20e place | 2.2 construit le même type de règle |

Les grilles contiennent aussi les règles des boutiques anglaise et allemande (`fsh en: ...`,
`fsh de: ...`), sans effet ici, et des règles nommées `Demo fsh 2.x ...`, désactivées. Les étapes
2.1, 2.2, 2.4 et 2.5 les activent : ne les supprimez pas, et ne les expliquez pas avant leur étape.

**À souligner :** les règles actives sont l'historique du marchand, pas un trucage de démo. La
partie 2 s'y ajoute ; la remise à zéro ne désactive que ce que la démo a activé.

### 1.3 L'écran Résultats

Ouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results). Remplissez **Catalogue localisé** (Fashion - Mode (fr)), **Type de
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
| Search result, `robe` | 44 produits.<br><br>Les cinq premiers sont tous marqués **x2 ( 1 boost)**.<br><br>Cliquez Robe portefeuille imprimée Dolce : 66,45, puis 132,89 après le boost | le boost promotions livré (1.2).<br><br>Après l'étape 2.5, les nouveautés portent aussi un boost |
| Search result, `veste` | 38 produits, Veste sans manches matelassée Down Vest en tête.<br><br>Les manteaux et les trenchs à partir de la 20e place, sans marque de boost | l'expansion livrée `veste` -> manteau, trench : les manteaux ne portent pas le mot, leur score est plus bas.<br><br>Après l'étape 2.5, Veste Shacket passe 1re, avec une marque de boost |
| Search result, `stiletto` | **Aucun produit n'a été trouvé** | pas encore de règle.<br><br>Après l'étape 2.1, les 4 produits du synonyme, sans marque |
| Search result, `pochette` | 12 produits, Pochette perlée brodée Maharani en tête, aucune marque de boost | le boost promotions ne se déclenche que sur "robe".<br><br>Après l'étape 2.4, les pochettes en cuir passent en tête, chacune avec une marque de boost.<br><br>Cherchez alors aussi `cuir` |
| Category listing, Robes & Combinaisons | 40 produits, les cinq premiers marqués **x2 ( 1 boost)** | le boost promotions livré couvre aussi la catégorie |
| Category listing, Mode | **(0 épinglé)** | rien d'épinglé encore.<br><br>Après l'étape 2.6, **(1 épinglé)** : Basket minimaliste en cuir blanc Essential, avec une épingle sur son image |

**Attention :** l'arbre **Catégorie** liste les catégories de tous les catalogues, avec des noms en
langues mélangées, et il ne filtre pas pendant la saisie. La catégorie de tête de la boutique
s'affiche **Mode**, avec Robes & Combinaisons dessous. Dépliez l'arbre à la main avant la démo,
pour savoir où cliquer.

**À souligner :** c'est le classement expliqué avant tout changement. Chaque étape de la partie 2
le déplace, et cet écran le prouve - la partie 4 y revient.

---

## Partie 2 - Action et réaction

Chaque étape suit le même schéma :

1. **Avant** - montrer la boutique.
2. **Back office** - faire un changement.
3. **Après** - recharger la boutique et montrer ce qui est apparu.

N'annulez pas le changement : l'étape suivante s'appuie dessus.

### 2.1 Activer un synonyme préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur emploie un mot, le catalogue un autre. La recherche ne trouve rien et la vente est perdue.
> - **Ce que ça fait :** Dit à Gally que deux mots veulent dire la même chose, dans les deux sens. Immédiat, sans réindexation.
> - **L'impact :** Moins de recherches sans résultat, sans toucher aux données produit.
> - **À dire :** "Vos clients ne parlent pas la langue de votre catalogue. Un synonyme, et l'impasse devient une vente."

1. **Avant :** cherchez `stiletto` - **0 résultat**. Les acheteuses disent stiletto, le catalogue
   dit talon aiguille. Les deux mots désignent les mêmes chaussures.
2. **Back office :** ouvrez [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.1). Ouvrez **"Demo fsh 2.1 fr: stiletto = talon aiguille"**. Il
   est livré désactivé. Il est réglé ainsi :
   - Type de contexte : **Catalog localisé**, Catalogue(s) localisé(s) : Mode (fr)
   - Type de thésaurus : **Synonyme**
   - Synonymes : `stiletto`, `talon aiguille`
3. Cochez **Actif**. Enregistrez.
4. **Après :** cherchez `stiletto` - **4 résultats**, les talons aiguilles : Mule à talon aiguille
   satin Soirée, Bottine chaussette stretch Moderne, Escarpin classique cuir noir Diva 85, Escarpin
   rouge verni Passion.
5. Cherchez `talon aiguille` - les mêmes 4, dans le même ordre.

**À souligner :**

- Pas de développeur, pas de réindexation. Cela s'applique à l'enregistrement.
- Un synonyme réunit des mots qui veulent dire exactement la même chose, dans la langue de la
  boutique : un mot courant, un mot régional, une abréviation. Il marche dans tous les sens.
- Un mot large qui doit ramener des mots plus précis (`anorak` pour les doudounes, les parkas et
  les coupe-vent) n'est pas un synonyme. En synonyme, `parka` ramènerait aussi les doudounes.
  C'est une expansion - étape suivante.
- N'utilisez pas un thésaurus pour traduire (`dress` = `robe`). Chaque langue a son propre
  catalogue et son propre thésaurus.
- Le thésaurus compare le mot exact. Gardez des mots simples : `cache-nez`, avec son trait
  d'union, n'a pas ramené `écharpe` lors d'un test.

### 2.2 Activer une expansion préparée

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un mot large, une saison ou un besoin, ne trouve rien : aucun produit ne porte ce mot.
> - **Ce que ça fait :** Un mot ramène une liste choisie de mots plus précis. Dans un seul sens.
> - **L'impact :** Le marchand construit un thème ou une saison depuis la recherche, sans créer de catégorie.
> - **À dire :** "Vous décidez ce qu'un mot large veut dire chez vous. Un terme, et toute une saison répond."

1. **Avant :** cherchez `réveillon` - **0 résultat**.
2. **Back office :** ouvrez [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh%202.2). Ouvrez **"Demo fsh 2.2 fr: réveillon + soirée, sequins, ..."**. Il
   est livré désactivé. Il est réglé ainsi :
   - Type de contexte : **Catalog localisé**, Catalogue(s) localisé(s) : Mode (fr)
   - Type de thésaurus : **Expansion**
   - Terme de référence : `réveillon`
   - Termes étendus : `soirée`, `sequins`, `paillettes`, `fourreau`, `taffetas`
3. Cochez **Actif**. Enregistrez.
4. **Après :** cherchez `réveillon` - **28 résultats**, les pièces de soirée en tête : Robe
   bustier taffetas Opéra, Escarpin pailleté Sparkle, Robe fourreau pailletée Midnight, puis d'autres robes de soirée,
   une mule en satin et une pochette plus bas.

**À souligner :** une expansion va dans un seul sens. `réveillon` ramène les robes de soirée ;
`soirée` renvoie toujours ses 27 produits. C'est ainsi qu'un marchand prépare une saison, ou
fait ramener à un mot large les mots plus précis.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), une catégorie a **Nom de la catégorie cherchable**.
> Aujourd'hui `maroquinerie` ne trouve rien, alors que le rayon Sacs & Maroquinerie existe. Avec ce
> réglage et une réindexation, le nom de la catégorie deviendrait un mot de recherche et les sacs
> et portefeuilles reviendraient.

### 2.3 Répondre aux recherches que personne n'a prévues

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur tape un besoin ou une phrase qui ne correspond à aucun mot du catalogue.
> - **Ce que ça fait :** Quand la recherche normale ne trouve rien, Gally cherche par le sens (recherche vectorielle).
> - **L'impact :** La page sans résultat disparaît presque, sans liste de mots à entretenir.
> - **À dire :** "Quand les mots ne correspondent pas, Gally cherche par le sens. L'acheteur ne tombe jamais sur une page vide."

1. **Avant :** cherchez `lunettes soleil femme` - **0 résultat**. Pareil pour `tenue yoga` et
   `sandales plage`.
2. **Back office :** allez dans [**Paramètres > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet **Recherche vectorielle**.
3. Dans **La configuration s'applique à:**, choisissez Mode.
4. Activez **Utiliser en cas d'absence de résultat**. Cliquez **Enregistrer**.
5. **Après :**
   - `lunettes soleil femme` - trois paires de lunettes de soleil en tête
   - `tenue yoga` - Legging yoga Zen, Short yoga Flow, Sweat Pilates
   - `sandales plage` - trois paires de sandales en tête

**À souligner :** quand la recherche par mots ne trouve rien, Gally cherche par le sens. Le
thésaurus couvre les mots qu'on attend ; ceci couvre ceux auxquels on n'a pas pensé.

**Attention :**

- N'utilisez que ces trois phrases. Les phrases avec "chaussures" ramènent d'abord des chaussettes,
  et `tenue de plage` ramène un portefeuille.
- Le compteur affiche 237 produits, quelle que soit la phrase (mesuré le 2026-12-11) : ce n'est
  pas un nombre de produits pertinents. Parlez de la première ligne, pas du nombre.
- À partir d'ici, aucune recherche n'affiche "0 résultat". Toutes les étapes qui partent de 0
  viennent avant celle-ci.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Recherche > Recherche vectorielle**](https://demo.gally.dev/admin/search/vector), les colonnes **Vectorisable** et
> **Prompt** choisissent quels attributs alimentent la recherche vectorielle, et le texte que Gally
> construit à partir d'eux. Ne cochez rien : une case est enregistrée tout de suite.

### 2.4 Activer un boost préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une campagne, comme une semaine du cuir, demande de mettre certains produits en avant, à une date donnée.
> - **Ce que ça fait :** Une règle de boost préparée à l'avance, activée d'un clic.
> - **L'impact :** Les campagnes démarrent et s'arrêtent à l'heure, sans retravail.
> - **À dire :** "Préparez votre campagne à l'avance, activez-la le jour J, coupez-la après."

1. **Avant :** cherchez `pochette` - 12 produits, cuir et non-cuir mélangés : la Pochette perlée
   brodée Maharani en 1re place, la Pochette transparente en PVC Summer en 3e. Les articles en cuir
   portent l'étiquette **Cuir** en haut à droite de la photo.
2. **Back office :** [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.4). Ouvrez **"Demo fsh 2.4: leather first"**. Il est livré
   désactivé.
3. Cochez **Actif**. Enregistrer.
4. **Après :** cherchez `pochette` - les cinq pochettes en cuir prennent les places 1 à 5 :
   Minaudière, Lettre, Festival, Travel Wallet, Wild. Les pochettes perlée, en PVC et en satin
   passent 6e à 8e.
5. Cherchez `bottine` - la Bottine chaussette stretch Moderne, la seule sans cuir, passe de la 1re
   à la dernière place.

**À souligner :** une règle peut attendre, désactivée ou datée, et passer en ligne au bon moment.
L'étiquette et la règle lisent le même attribut, Cuir : ce que le boost pousse se voit sur la
photo. Le boost s'ajoute à la pertinence, il ne la remplace pas : la Ballerine pliable voyage
Travel, en cuir, reste 9e sur `pochette`, car seule sa description parle de pochette.

**Attention :** utilisez `pochette` ou `bottine`. Sur `sac`, presque tout est déjà en cuir : rien
ne bouge à l'œil.

### 2.5 Activer un boost nouveautés préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** La pertinence seule ne sait pas ce que le marchand veut vendre : promotions, nouveautés, une marque.
> - **Ce que ça fait :** Une règle fait monter les produits qui remplissent une condition, en plus de la pertinence, dans les recherches ou les catégories.
> - **L'impact :** Les priorités commerciales se voient dans chaque liste de résultats, sans trier chacune à la main.
> - **À dire :** "La pertinence décide ce qui correspond. Vous décidez ce qui passe en premier."

1. **Avant :** cherchez `jean`. Jean bio regular Natural, avec le badge "Nouveau", est 4e. Jean
   slim brut selvedge Premium, nouveau lui aussi, est 16e.
2. **Back office :** ouvrez [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.5). Ouvrez **"Demo fsh 2.5: new products first"**. Il
   est livré désactivé. Il est réglé ainsi :
   - Catalogue(s) localisé(s) : Mode (fr), Fashion (en), Mode (de)
   - Type de requête : **Search result**, Tous les termes de recherches
   - Règle virtuelle : **Nouveauté** est égal **vrai**
   - Modèle : **Constante**, Valeur du boost (%) : 100
3. Cochez **Actif**. Enregistrez.
4. **Après :** cherchez `jean` - les deux jeans nouveaux sont 1er et 2e.
5. Cherchez `veste` - Veste Shacket passe de la 13e place à la 1re.

**À souligner :**

- La boutique a déjà une règle de promotions ("fsh: sale items first in Dresses & Jumpsuits") sur les robes. Celle-ci
  remonte les nouveautés - une règle de plus, sur un autre attribut.
- La page d'édition a un bloc **Preview** : choisissez le catalogue localisé et un terme de recherche,
  puis cliquez **Prévisualiser** pour vérifier une règle avant de l'enregistrer.
- Les boosts s'additionnent. Le boost LuxeLine de l'étape 2.4 est toujours actif : un nouveau
  produit LuxeLine reçoit les deux. Cherchez à nouveau `cuir` - Ceinture boucle dorée et Montre
  Rose, nouvelles et LuxeLine, sont maintenant 1re et 2e, puis trois chaussures Fiora nouvelles,
  puis les autres articles LuxeLine.

### 2.6 Épingler un produit sur la page d'accueil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Certains produits doivent être à une place précise - un lancement, la sélection de l'accueil - quel que soit le classement.
> - **Ce que ça fait :** Épingle un produit à une position dans une catégorie. Les autres gardent leur ordre automatique autour.
> - **L'impact :** La main là où ça compte, l'automatique partout ailleurs.
> - **À dire :** "Mettez ce produit exactement ici. Gally continue de classer le reste."

1. **Avant :** la rangée "Notre sélection" de la page d'accueil montre Robe longue drapée en jersey
   Muse, Robe cocktail en dentelle Guipure Sublime, Robe de soirée bustier en taffetas Opéra.
2. **Back office :** allez dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories).
3. Dans **Choisir un catalogue**, prenez Fashion ; dans **Choisir une langue**, prenez
   la langue française.
4. Sélectionnez la **catégorie de tête** de l'arbre, **Mode**.
5. Vérifiez que **Tri par défaut** est **Position**. Sinon l'épinglage est refusé.
   L'épingle vaut pour toutes les langues de la boutique.
6. Dans la liste des produits, trouvez **Basket minimaliste en cuir blanc Essential**
   (`FSH-CHA-BA-001`).
7. Cliquez **Épingler** et placez-la en premier. Cliquez **Enregistrer**.
8. **Après :** rechargez la page d'accueil. La basket ouvre la rangée "Notre sélection", avec son
   badge "Nouveau".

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

1. **Avant :** ouvrez [Accessoires & Bijoux > Bijoux](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_58) (16 produits). Collier rivière Éternité
   (89,90 €) est premier.
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Mode > Accessoires & Bijoux > Bijoux**.
3. Passez **Tri par défaut** à **Price**. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
4. **Après :** rechargez la boutique avec **F5**. Bijoux s'ouvre du moins cher au plus cher :
   Chaîne de cheville Summer à 15,90 €, et les boucles puces diamant à 199,90 € en dernier.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes), la colonne **Triable** fait d'un
> attribut une option de tri dans la boutique, par exemple **Poids**, le poids d'un produit, dans
> **Sacs & Maroquinerie** : du porte-cartes Eco Card à la valise cabine Jet.
> L'option apparaîtrait tout de suite, mais le tri ne marcherait qu'après une réindexation.

### 2.8 Forcer une facette et la mettre en premier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Gally n'affiche un filtre que si la plupart des produits l'ont. Un filtre qui porte le message du marchand peut rester caché, ou tout en bas.
> - **Ce que ça fait :** Force l'affichage d'un filtre et fixe sa position.
> - **L'impact :** Le marchand met en avant le filtre qui vend la marque ou aide l'acheteur à choisir.
> - **À dire :** "Gally choisit les filtres tout seul. Vous pouvez quand même imposer celui qui compte pour vous, en tête."

1. **Avant :** ouvrez [Accessoires & Bijoux](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_54). Pas de filtre "Couleur" : seuls 28 des 52
   produits en ont une (54 %) - ceintures, lunettes et chapeaux. Par défaut, Gally n'affiche un
   filtre que si au moins 90 % des produits de la page ont cet attribut, et il le recalcule pour
   chaque page, chaque recherche et chaque filtre.
2. **Back office :** allez dans [**Recherche > Facettes**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fsh_color). Dans le panneau **Catégories** à gauche,
   sous **Par catégorie**, sélectionnez **Mode > Accessoires & Bijoux**.
3. Sur la ligne **Couleur** :
   - Affichage : **Affiché**
   - Position : **1**

   Il n'y a pas de bouton Enregistrer : chaque changement est enregistré tout de suite.
4. **Après :** rechargez. "Couleur" est le premier filtre : Beige 15, Bordeaux 13, Camel 12, Gris
   chiné 11, et les autres.

**À souligner :** Gally le masquait par défaut. Le marchand a décidé que la couleur compte ici, et
l'a mise en premier. Le réglage ne vaut que pour cette catégorie.

### 2.9 Ajouter un attribut à la barre de recherche

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne peut pas affiner avant d'arriver sur la page de résultats.
> - **Ce que ça fait :** Fait apparaître un attribut comme section dans la fenêtre de recherche, avec des valeurs qui suivent la saisie.
> - **L'impact :** L'acheteur affine en tapant : moins d'étapes jusqu'au produit.
> - **À dire :** "Vous choisissez quels attributs peuvent apparaître pendant la saisie. Gally montre ceux qui vont avec la recherche."

1. **Avant :** tapez `robe`. Une seule section, Marque. Pas de section de longueur.
2. **Back office :** allez dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fsh_dress_length).
3. Sur **Longueur robe**, cochez **Affiché dans l'autocomplete**. La case est enregistrée
   tout de suite, sans bouton Enregistrer.
4. **Après :** tapez `robe` - une nouvelle section Longueur robe : Maxi 14, Midi 10, Au-dessus du
   genou 9.
5. Tapez `soirée` - la même section avec Maxi 7 en tête. Tapez `jean` - pas de section : aucun
   jean n'a de longueur de robe. Les valeurs suivent la requête.

**À souligner :** le marchand choisit quels attributs peuvent apparaître. Gally choisit ceux qui
conviennent à la requête, et leurs valeurs : `jean` n'a pas de section Longueur robe, `robe` en a
une.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> **Recherchable** est sur cet écran. Les autres colonnes sont dans [**Recherche > Configuration >
> Attributs**](https://demo.gally.dev/admin/search/configuration/attributes), page **Attributs recherchables**. Montrez les colonnes, ne les cochez pas :
> une case est enregistrée tout de suite.
>
> - **Recherchable** - cette case est cochée pour **Couleur robe**. C'est pour cela que
>   `émeraude` trouve 2 robes, Robe portefeuille imprimée Dolce et Robe fourreau pailletée
>   Midnight : le mot n'est dans aucun nom ni aucune description de produit, seulement dans cet
>   attribut. Montrez-le en direct : c'est une recherche dans la boutique, rien à cocher ici.
> - **Poids dans la recherche** - combien compte une correspondance dans cet attribut. Augmentez
>   **Couleur**, et `bordeaux` placerait les produits bordeaux au-dessus de ceux qui ne citent la
>   couleur que dans leur description.
> - **Utilisé dans le correcteur** - les mots de l'attribut alimentent la correction des fautes.
> - **Recherchable par proximité** - les mots trouvés proches l'un de l'autre dans cet attribut
>   classent plus haut.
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

1. **Avant :** ouvrez [Nouveautés](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_64), le dernier élément du menu du haut. La page est
   vide : "0 produit dans cette catégorie", puis "Aucun produit trouvé". Dites : "Le marchand a
   créé le rayon. Il n'y a encore rien dedans."
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Mode > Nouveautés**.
3. Activez **Catégorie virtuelle**. La règle apparaît, déjà remplie : **Nouveauté** est égal
   **vrai**. Dites : "Le merchandiser a préparé la règle. Il suffit de l'activer."
4. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
5. **Après :** rechargez. **36 produits** venus de toute la boutique, tous avec le badge "Nouveau" :
   Robe longue drapée en jersey Muse, Blouse en lin lavé Côte d'Azur, Robe longue côtelée fendue
   Minimaliste en tête. 15 pour femme, 5 pour homme, 6 chaussures, 9 accessoires, 1 article de
   sport.

**À souligner :** la règle tient la catégorie à jour : un produit marqué nouveau y entre de
lui-même, et en sort quand la marque disparaît.

### 2.11 Activer des produits associés préparés pour toute une catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Choisir les produits associés à la main, produit par produit, ne tient pas sur un vrai catalogue.
> - **Ce que ça fait :** Une règle donne des produits associés à tous les produits d'une catégorie.
> - **L'impact :** Chaque fiche produit suggère quelque chose, pour le travail d'une seule règle : plus de pages vues, des paniers plus gros.
> - **À dire :** "Une règle, et chaque produit de la catégorie en recommande d'autres."

1. **Avant :** ouvrez [Collant opaque 80 deniers Everyday](https://demo.gally.dev/example/fashion_fr/product/FSH-LIN-CC-001) (`FSH-LIN-CC-001`). Le bandeau "Dans le
   même esprit" montre six soutiens-gorge : collants et chaussettes n'ont pas de règle à eux, donc
   la règle générale de la boutique pour Lingerie & Homewear remplit le bandeau.
2. **Back office :** ouvrez [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh%202.11).
   Ouvrez **"Demo fsh 2.11: related within Collants & Chaussettes"**. Elle est livrée désactivée. Elle est réglée ainsi :
   - Catalogue(s) localisé(s) : Mode (fr), Fashion (en), Mode (de)
   - Applied to : **Related product**
   - Règle source (**Source rule engine**) - quels produits reçoivent la recommandation :
     **Catégorie** est égal **Mode > Femme > Lingerie & Homewear > Collants & Chaussettes**
   - Recommandations par règles, avec la règle cible activée (**Enable target rule**). Règle cible (**Target rule engine**) - ce qui est recommandé : la même condition, la même
     catégorie.
3. Cochez **Actif**. Enregistrez.
4. **Après :** rechargez le collant. Le bandeau montre maintenant six autres collants et chaussettes.
5. Ouvrez un autre produit de la même catégorie - il en reçoit six lui aussi.
6. Ouvrez [un legging](https://demo.gally.dev/example/fashion_fr/product/FSH-FBA-LE-001) (`FSH-FBA-LE-001`) - rien n'a changé.

**À souligner :**

- Une règle, aucune liste de produits : elle couvre toute la catégorie, et un nouveau collant la
  rejoint tout seul.
- Ce sont des règles, pas un apprentissage sur les acheteurs. La liste vient dans un ordre fixe,
  moins le produit affiché - "le même rayon", pas une recommandation personnelle.
- La règle de démo passe avant la règle générale : elle a la priorité 0, la valeur par défaut
  d'une règle créée ici, et la priorité la plus basse passe en premier. Les règles générales livrées ont la priorité 100.

### 2.12 Activer un cross-sell préparé pour le panier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Le panier est la dernière occasion d'ajouter un article, et il ne propose souvent rien.
> - **Ce que ça fait :** Une règle suggère des produits qui vont avec le contenu du panier.
> - **L'impact :** Un panier moyen plus élevé, au moment où l'acheteur achète.
> - **À dire :** "Ce qui va avec le panier, suggéré au moment de payer."

1. **Avant :** ajoutez [Cape Élégance](https://demo.gally.dev/example/fashion_fr/product/FSH-MAN-CP-001) (`FSH-MAN-CP-001`) au panier et ouvrez le panier. Pas de
   bandeau de suggestion.
2. **Back office :** ouvrez [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh%202.12).
   Ouvrez **"Demo fsh 2.12: cross-sell Capes & Ponchos to Chapeaux & Bonnets"**. Elle est livrée désactivée. Elle est réglée ainsi :
   - Catalogue(s) localisé(s) : Mode (fr), Fashion (en), Mode (de)
   - Applied to : **Cross-sell**
   - Règle source (**Source rule engine**) : **Catégorie** est égal **Mode > Femme > Manteaux
     & Vestes > Capes & Ponchos**. Celle sous Femme : Homme a aussi un "Manteaux & Vestes".
   - Recommandations par règles, avec la règle cible activée (**Enable target rule**). Règle cible (**Target rule engine**) : **Catégorie** est égal **Mode > Accessoires &
     Bijoux > Chapeaux & Bonnets**.
3. Cochez **Actif**. Enregistrez.
4. **Après :** rechargez le panier. Un bandeau de suggestion montre les sept chapeaux : un fedora,
   un bonnet mérinos, une casquette, un bob, un béret, un Panama, un bonnet cachemire.
5. Remplacez la cape par [un poncho](https://demo.gally.dev/example/fashion_fr/product/FSH-MAN-CP-004) (`FSH-MAN-CP-004`) - les mêmes sept. Toute cape ou tout poncho
   les reçoit.

---

## Partie 3 - Ce que Gally fait tout seul

Le marchand a fait 12 changements dans la partie 2. Tout le reste de la boutique est le
comportement par défaut de Gally, et cette partie le montre. Gardez tous les changements de la
partie 2 en place : les exemples ci-dessous évitent ce qu'elle a changé.

### 3.1 Des filtres qui suivent la catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une seule liste de filtres pour toute la boutique ne sert à rien : un filtre de format de livre n'a pas de sens sur un crayon.
> - **Ce que ça fait :** Gally choisit, pour chaque page, les filtres que la plupart de ses produits ont.
> - **L'impact :** Des filtres utiles sur chaque page, sans réglage par catégorie.
> - **À dire :** "Personne n'a configuré ces filtres. Gally les choisit pour chaque page."

1. Ouvrez la catégorie de tête, [Mode](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_1), et regardez les filtres du catalogue entier
   (433 produits) : Catégorie, Prix, Disponibilité, Nouveauté, En promotion, Couleur, Marque.
2. Ouvrez [Femme > Robes & Combinaisons](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_16) (40 produits). S'ajoutent : Taille vêtement, Occasion, Matière
   robe, Dos nu, Couleur robe, Longueur robe.
3. Ouvrez [Chaussures](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_44) (50 produits). Les filtres des robes ont disparu. S'ajoutent : Pointure,
   Hauteur de talon, Matière chaussure, Type de semelle, Vegan.
4. Ouvrez [Sport & Performance](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_60) (40 produits). S'ajoutent : Taille sport, Tissu technique,
   Intensité, Protection UV, Séchage rapide.

**À souligner :** la règle des 90 % de l'étape 2.8 à l'œuvre. Personne n'a configuré ces
filtres : Gally les choisit pour chaque page, chaque recherche et chaque filtre. Les robes ont des
filtres de robe et les chaussures des filtres de chaussure, sans rien faire.

N'utilisez pas Accessoires & Bijoux ici : l'étape 2.8 y a forcé Couleur.

### 3.2 Des compteurs qui restent complets

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Si cocher un filtre cache les autres choix, l'acheteur doit revenir en arrière pour comparer.
> - **Ce que ça fait :** Le filtre coché garde toutes ses valeurs avec leur compte complet. Les autres filtres ne comptent que la sélection.
> - **L'impact :** L'acheteur combine ses choix librement et voit toujours où sont les produits.
> - **À dire :** "Cochez une marque : les autres marques restent là, avec leurs compteurs."

1. Ouvrez [Femme > Robes & Combinaisons](https://demo.gally.dev/example/fashion_fr/category/cat_fsh_16) (40 produits).
2. Dans **Marque**, cochez **PureBasics**.

**Vous devez voir :**

- 8 produits.
- Le filtre Marque liste toujours toutes les marques avec leur compteur complet : Fiora 29,
  PureBasics 8, UrbanEdge 3. L'acheteur peut ajouter une deuxième marque.
- Occasion ne compte plus que les robes PureBasics : Casual 4, Bureau 3, Cocktail 1.

### 3.3 Fautes de frappe et mots qui se prononcent pareil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les acheteurs font des fautes. Sans aide, une faute de frappe donne zéro résultat.
> - **Ce que ça fait :** Gally corrige les fautes de frappe et rapproche les mots qui se prononcent pareil. Rien à configurer.
> - **L'impact :** Les fautes de frappe ne coûtent plus de ventes.
> - **À dire :** "Vos clients tapent mal. Gally les comprend quand même."

1. Cherchez `juppe` - 23 résultats, comme `jupe`.
2. Cherchez `ecarpin` - 8 résultats, avec les mêmes trois premiers que `escarpin`.
3. Cherchez `kachemire` - 9 résultats, comme `cachemire`.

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

1. Cherchez `velours` - 8 produits.

Le boost des nouveautés de l'étape 2.5 s'applique à toutes les recherches. Sweat à capuche
velours Cozy est nouveau : il passe maintenant en tête. Les trois produits cités en dernier ne
sont ni nouveaux ni LuxeLine : ils restent en dernier.

**Vous devez voir :**

- D'abord, les cinq produits qui ont "velours" dans leur nom : Sweat à capuche velours Cozy,
  Pantalon velours côtelé Automnal, Blazer en velours côtelé Bohème, Robe de soirée en velours
  Noblesse, Escarpin kitten heel en velours Rétro.
- En dernier, trois produits dont le nom ne dit pas velours : Blouson en daim Seventies et
  Mocassin Tassel le mentionnent dans leur description, la Veste denim Atelier a Velours comme
  matière.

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

1. Tapez `rob` et attendez, sans appuyer sur Entrée. Section **Recherches populaires** : "robe longue", "robe noire", "robe soirée" et
   d'autres.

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

1. Tapez `robe` et attendez, sans appuyer sur Entrée. Sous les catégories, le popup a une section
   **Blog** : les articles qui correspondent au mot, les mêmes que l'onglet Articles au point 3 ci-dessous. Si le popup montre
   des onglets, la fenêtre est trop étroite : cliquez **Blog**.
2. Appuyez sur Entrée. La page de résultats montre 44 produits.
3. Passez de **Produits** à **Articles**. 4 articles, menés par "Choisir sa robe de soirée" et "S'habiller pour un mariage sans se tromper".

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

1. Dans la boutique, cliquez le bouton **Gally Insights**, en bas à gauche. Le panneau "Ce que
   Gally sait" liste les événements envoyés par la boutique.
2. Dans le back office, rouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage), Fashion en
   français, comme en [1.1](#11-le-tableau-de-bord-utilisation-de-la-recherche). Les recherches faites pendant la démo s'ajoutent aux
   compteurs. `stiletto` et `réveillon` trouvent des produits depuis les étapes 2.1 et 2.2, et
   pourtant **Recherches sans résultat** les liste encore : le tableau enregistre les recherches
   passées, pas les résultats d'aujourd'hui.
3. Rouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results) et rejouez les requêtes de [1.3](#13-lécran-résultats). `stiletto` trouve
   les 4 produits de l'étape 2.1, `pochette` met les pochettes en cuir en tête avec une marque de
   boost (étape 2.4), `veste` met Veste Shacket en tête et `robe` remonte aussi les nouveautés
   (étape 2.5), et Mode affiche **(1 épinglé)** (étape 2.6).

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
- **Le bandeau du panier n'apparaît pas** - vérifiez que c'est bien une cape ou un poncho, et pas
  un autre produit, qui est dans le panier.

## Ce qui ne se montre pas en direct

Certains réglages ne s'appliquent qu'après une réindexation du catalogue. Sur la pile de démo,
réindexer veut dire recharger toutes les données d'exemple, ce qui efface aussi tous les
changements de cette démo. Chacun est expliqué, sans cliquer, dans l'étape qui traite du même
sujet :

- les attributs vectorisés et leurs prompts - étape [2.3](#23-répondre-aux-recherches-que-personne-na-prévues)
- utiliser le nom de la catégorie dans la recherche de produits - étape [2.2](#22-activer-une-expansion-préparée)
- rendre un attribut triable - étape [2.7](#27-changer-le-tri-par-défaut-dune-catégorie)
- attributs recherchables, poids dans la recherche, correcteur, recherche par proximité,
  analyseur - étape [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche)
- les réglages de pertinence (ils s'appliquent tout de suite, mais la partie 3 s'appuie sur les
  valeurs par défaut) - étape [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil)

## Ce qui relève de la boutique, pas de Gally

Ne présentez pas ceci comme des fonctions de Gally :

- masquer un filtre qui n'a qu'une seule valeur
- les catégories du popup de recherche (une recherche de texte faite dans le navigateur)
- les pastilles de couleur, "voir plus" après cinq options, le popup qui attend deux caractères
- la règle de disponibilité et le bouton "ajouter au panier" désactivé
- les titres des bandeaux de recommandation, choisis par la boutique pour chaque vitrine

## À éviter dans cette boutique

Les résultats ci-dessous sont ceux de l'état de départ. Après l'étape 2.3, une recherche qui ne
trouvait rien renvoie à la place la liste de la recherche vectorielle.

- **Les recherches de plusieurs mots** - chaque mot doit correspondre : `tenue de soirée` renvoie
  0, alors que `soirée` renvoie 27.
- **`lin`** - 86 résultats : les 12 produits en lin, puis 74 articles de lingerie.
- **Les fautes de frappe en montrant "fsh: sale items first in Dresses & Jumpsuits"** - ce boost livré se déclenche quand la
  recherche contient "robe", donc `rboe` trouve les robes mais dans un autre ordre.
- **Un synonyme avec un trait d'union** - `nu-pieds` tapé avec son trait d'union n'a pas
  correspondu lors d'un test ; préférez des mots simples, comme à l'étape 2.1.
- **Passer la boutique en anglais** - certains produits y ont un autre nom (par exemple
  `FSH-FTP-BL-002`, `FSH-FTP-BL-003`).

## Remise à zéro

Parcourez cette liste après la démo, ou avant si la vérification de l'état de départ a échoué.

1. [Recherche > Thésaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20fsh) - "Demo fsh 2.1 fr: stiletto = talon aiguille" et "Demo fsh 2.2 fr: réveillon + soirée, sequins, ..."
   **désactivés**.
2. [Paramètres > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet Recherche vectorielle, Mode -
   Utiliser en cas d'absence de résultat **désactivé**.
3. [Merchandising > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh) - "Demo fsh 2.5: new products first" **désactivé** ; ["Demo fsh 2.4: leather first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20fsh%202.4) **désactivé**.
4. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), catégorie de tête (**Mode**) - Basket minimaliste en cuir blanc Essential
   **désépinglée** (bouton **Détacher**).
5. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Mode > Accessoires & Bijoux > Bijoux** - Tri par défaut **Position**.
6. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Mode > Nouveautés** - Catégorie virtuelle **désactivée**. Gardez la règle : elle fait partie de l'état de départ.
7. [Recherche > Facettes](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=fsh_color), panneau Catégories, **Mode > Accessoires & Bijoux**, Couleur - Affichage **Auto**, sans position.
8. [Paramètres, onglet Attributs](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=fsh_dress_length) - Longueur robe, Affiché dans l'autocomplete
   **décoché**.
9. [Merchandising > Recommandations > Recommandations automatiques](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20fsh) - "Demo fsh 2.11: related within Collants & Chaussettes" et
   "Demo fsh 2.12: cross-sell Capes & Ponchos to Chapeaux & Bonnets" **désactivées**.
10. Dans la boutique, videz le panier.
11. Vérifiez à nouveau l'état de départ (Avant de commencer, étape 4).

Remettre une facette ou une configuration enregistre la valeur par défaut au lieu de la supprimer.
La boutique se comporte exactement comme avant.

---

Chaque étape, compteur et nom de produit a été vérifié sur une instance réelle le 2026-11-02, via
l'API du back office : les étapes dans cet ordre, chaque changement gardé, puis la remise à zéro. Le 2026-11-09, un script Playwright a parcouru le guide de la boutique papershop dans les écrans
du back office et de la boutique, et les libellés d'écran de ce guide ont été corrigés d'après ce
passage.
Revérifié le 2026-12-03 sur une instance locale : écrans du back office en lecture seule, et
partie 2 appliquée avec la partie 3 mesurée, puis remise à zéro. Les autres boutiques d'exemple sont décrites dans leurs fiches - voir
[`README.md`](README.md).
