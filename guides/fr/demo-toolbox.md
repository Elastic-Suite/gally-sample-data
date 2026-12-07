[English](../en/demo-toolbox.md)

# Guide de démo Gally - Bricolage

> Script de démo. Pour les faits et chiffres de cette boutique, voir [`catalog-toolbox.md`](catalog-toolbox.md).

Ce guide déroule une démo Gally dans deux fenêtres : le back office et la boutique d'exemple. On
fait quelque chose dans le back office, on recharge la boutique, et on montre ce qui est apparu.

- **Public :** un marchand ou un product owner - quelqu'un qui utilisera le back office.
- **La question à laquelle il répond :** "qu'est-ce que je contrôle, et qu'est-ce que j'obtiens
  sans rien faire ?"
- **Il vous faut :** des notions de base de Gally (ce que sont un catalogue, une facette, un boost)
  et une pile locale avec les données d'exemple chargées.
- **Boutique utilisée :** Bricolage (`toolbox_fr`), la boutique française du catalogue Hardware : électroportatif, outillage à main,
  peinture, jardin et équipements de protection, en français. Ses chiffres et références sont dans
  [`catalog-toolbox.md`](catalog-toolbox.md).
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

1. Ouvrez la boutique : `https://demo.gally.dev/example/toolbox_fr`. La page d'accueil doit
   s'afficher.
2. Ouvrez le back office : `https://demo.gally.dev/fr`. Connectez-vous avec `admin@example.com` /
   `apassword`.
3. Placez les deux fenêtres côte à côte. Gardez la fenêtre de la boutique **plus large que 768
   pixels** : plus étroite, le popup de recherche passe en onglets (Produits, Blog, Suggestions) et
   ne montre que l'onglet Produits tant qu'on n'en clique pas un autre.
4. Vérifiez l'état de départ dans la boutique :
   - chercher `clé anglaise` - **2 résultats**, les jeux de clés Torx et Allen
   - chercher `printemps` - **0 résultat**
   - chercher `outillage jardin` - **0 résultat**
   - la rangée "Notre sélection" de la page d'accueil commence par Ponceuse à bande 900W 75 x 533 mm

   Le synonyme, l'expansion, le boost promotions et les deux règles de recommandation des
   étapes 2.1, 2.2, 2.5, 2.11 et 2.12 sont livrés désactivés, avec un nom qui commence par
   "Demo". Chaque étape en active un.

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
| [2.1](#21-activer-un-synonyme-préparé) | back office | activer un synonyme préparé | 2 mauvais résultats deviennent 3 clés à molette |
| [2.2](#22-activer-une-expansion-préparée) | back office | activer une expansion préparée | 0 résultat devient 15 produits de jardin |
| [2.3](#23-répondre-aux-recherches-que-personne-na-prévues) | back office | activer la recherche vectorielle sans résultat | des phrases courtes trouvent gants et lunettes |
| [2.4](#24-activer-un-boost-préparé) | back office | activer un boost préparé | les outils brushless prennent la tête |
| [2.5](#25-activer-le-boost-promotions-préparé) | back office | activer un boost préparé | les produits en promotion prennent la tête |
| [2.6](#26-épingler-un-produit-sur-la-page-daccueil) | back office | épingler un produit | la page d'accueil change |
| [2.7](#27-changer-le-tri-par-défaut-dune-catégorie) | back office | changer le tri par défaut d'une catégorie | la catégorie s'ouvre par prix |
| [2.8](#28-forcer-une-facette-et-la-mettre-en-premier) | back office | forcer une facette et la déplacer | un filtre masqué apparaît en premier |
| [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche) | back office | ajouter un attribut à l'autocomplétion | une nouvelle section dans la barre de recherche |
| [2.10](#210-rendre-une-catégorie-virtuelle) | back office | rendre une catégorie virtuelle | une catégorie vide reçoit 31 produits |
| [2.11](#211-activer-des-produits-associés-préparés-pour-toute-une-catégorie) | back office | activer une règle de produits associés préparée pour une catégorie | chaque outil de mesure en montre d'autres |
| [2.12](#212-activer-un-cross-sell-préparé-pour-le-panier) | back office | activer un cross-sell préparé entre catégories | tout tournevis suggère des embouts |
| [3.1](#31-des-filtres-qui-suivent-la-catégorie) | boutique | ouvrir quatre catégories | des filtres différents dans chacune, sans réglage |
| [3.2](#32-des-compteurs-qui-restent-complets) | boutique | cocher une marque | des compteurs qui restent complets |
| [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil) | boutique | chercher avec des fautes | les bons produits malgré tout |
| [3.4](#34-le-nom-compte-plus-que-la-description) | boutique | chercher `carrelage` | les noms avant les descriptions |
| [3.5](#35-les-recherches-suggérées) | boutique | taper `sci` | des recherches suggérées par de vrais acheteurs |
| [3.6](#36-une-barre-de-recherche-plusieurs-types-de-contenu) | boutique | taper, puis chercher `peinture` | produits et articles depuis une seule barre |
| [4](#partie-4---dans-lautre-sens) | les deux | rouvrir Analyse | les recherches de la démo, et la partie 2 dans le classement |

---

## Partie 1 - Le back office

Environ 10 minutes, back office seulement **(estimation)**. Ne changez rien encore. Nommez d'abord
chaque zone, et dites quelle étape de la partie 2 s'en servira. Ouvrez ensuite les deux écrans
d'Analyse (1.1 à 1.3) : ils montrent la boutique avant tout changement - ce que cherchent les
acheteurs, et pourquoi les produits sont classés là.

1. **Analyse** - ce que font les acheteurs dans la boutique : [**Résultats**](https://demo.gally.dev/admin/analyze/results) et [**Utilisation de la
   recherche**](https://demo.gally.dev/admin/analyze/search_usage). Ouverts juste après cette visite
   (1.1 et 1.3), puis de nouveau en partie 4.
2. **Merchandising** - ce que voit l'acheteur, et dans quel ordre :
   - [**Catégories**](https://demo.gally.dev/admin/merchandize/categories) : l'arbre des catégories, l'ordre des produits, le tri par défaut, et les
     catégories construites par une règle (étapes 2.6, 2.7, 2.10).
   - [**Recommandations**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid) : les produits associés et les suggestions du panier (étapes 2.11,
     2.12).
   - [**Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid) : des règles qui font monter certains produits dans les résultats de recherche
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
Ici, choisissez toujours Hardware, en français ("Hardware - Bricolage (fr)"
dans une liste de catalogues localisés).

### 1.1 Le tableau de bord Utilisation de la recherche

Ouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage). Choisissez **Hardware** dans **Choisir un catalogue**, puis
le français dans **Choisir une langue**. Laissez **Période** vide : le tableau de bord compte alors
tout l'historique.

- **Choisir une langue** démarre sur **Toutes les langues**, qui mélange les recherches
  françaises, anglaises et allemandes : la première recherche est alors "Bohrer". Choisissez le
  français avant de commenter un chiffre.
- **L'historique est livré avec les données d'exemple.** Il a été généré, pas enregistré auprès de
  vrais acheteurs, pour que l'écran ait quelque chose à montrer sur une installation neuve. Vos
  propres recherches pendant la démo s'y ajoutent.

Ce qu'il y a à l'écran, de haut en bas :

| Élément | Ce qu'il compte | Quoi dire, avec les chiffres de la boutique française |
|---|---|---|
| 9 compteurs :<br>**Recherches**<br>**Catégories vues**<br>**Produits vus**<br>**Produits ajoutés au panier**<br>**Commandes**<br>**Visiteurs uniques**<br>**Sessions**<br>**Sessions avec recherche**<br>**Recherches par session** | les événements envoyés par la boutique, et les visites auxquelles ils appartiennent | 62 recherches, 25 commandes.<br><br>**Sessions avec recherche** affiche 67,39 % : la plupart des visiteurs utilisent la recherche, elle vaut la peine d'être réglée |
| **Recherches populaires** | les 10 recherches faites dans le plus de sessions, en ne comptant que celles qui ont trouvé quelque chose.<br><br>Colonnes :<br>Terme<br>Sessions<br>Visiteurs uniques<br>**Nb résultats (moy.)**<br>**Taux de conv.** | perceuse en tête, puis perceuse filaire et perceuse visseuse ForceMax.<br><br>Le **Taux de conv.** est la part des sessions avec cette recherche qui ont fini par une commande |
| **Recherches sans résultat** | les recherches qui n'ont rien trouvé, par nombre de sessions | machine à café, climatiseur, imprimante 3D<br><br>voir la note plus bas |
| **Sessions avec et sans recherche** | un graphique en anneau des deux parts | 67,39 % contre 32,61 %, la même répartition que le compteur |
| **Taux de conversion** | trois barres : Global, Avec recherche, Sans recherche | les sessions avec recherche convertissent au moins deux fois plus que les sessions sans.<br><br>Aucune valeur n'est écrite sur les barres |

**Le tableau des recherches sans résultat est le point de départ d'un thésaurus.** Son bouton
**Créer un thésaurus** ouvre Recherche > Thésaurus, l'écran des étapes 2.1 et 2.2. Dans cette
boutique pourtant, les mots qu'il contient sont des produits qu'elle ne vend pas : un synonyme
serait la mauvaise réponse. Dites-le dans l'autre sens : le tableau dit aussi au marchand ce que
les acheteurs s'attendaient à trouver. Les mots de la démo, `clé anglaise` et `printemps`, ne sont
pas dans l'historique.

**Attention :** **Nb résultats (moy.)** vient de l'historique livré, pas du catalogue
d'aujourd'hui : ne le comparez pas à une recherche en direct. `machine à café` en est l'exemple :
sans résultat dans l'historique, elle trouve aujourd'hui deux rouleaux de papier abrasif. Ne la
cherchez pas en direct.

**À souligner :** les recherches suggérées de l'étape 3.5 viennent des mêmes données. Gally les
filtre : pas de fautes de frappe, pas de recherche sans résultat, rien de plus de 180 jours.

### 1.2 Ce qui est déjà actif

Les grilles Boosts et Thésaurus ne sont pas vides au début de la démo. Bricolage livre un boost et,
pour la boutique française, deux thésaurus, tous actifs avant que vous ne touchiez à quoi que ce
soit. Ils façonnent déjà certains résultats que vous allez montrer. Nommez-les pendant la visite,
sinon l'audience attribuera un classement à la mauvaise étape.

| Règle (nom dans la grille) | Type | Ce qu'elle fait | Où on la voit | Étapes qui la croisent |
|---|---|---|---|---|
| `tbx: cordless first in Power tools` | boost | remonte chaque produit sans fil | la catégorie Power Tools, et la page de résultats d'une recherche qui contient "perceuse"<br><br>pas la popup | 2.4 et 2.5 ajoutent des boosts par-dessus, partie 4 |
| `tbx fr: disqueuse = meuleuse` | synonyme | le mot courant et le mot du catalogue se trouvent l'un l'autre | cherchez `disqueuse` : 12 produits, Meuleuse d'angle filaire 230 mm 2200W en premier | 2.1 active une règle du même type |
| `tbx fr: visseuse + perceuse, tournevis` | expansion | `visseuse` ramène aussi les perceuses et les tournevis | cherchez `visseuse` : 34 produits, les perceuses-visseuses en tête, sans boost<br><br>la règle sans fil lit les mots tapés, pas ceux que le thésaurus ajoute | 2.2 construit le même type de règle |
| `tbx en: spanner = wrench`, `tbx de: Flex = Winkelschleifer` | synonymes | boutiques anglaise et allemande seulement | rien ici | - |

Les grilles contiennent aussi des règles désactivées nommées `Demo tbx 2.x ...`. Les étapes 2.1,
2.2, 2.4 et 2.5 les activent. Ne les supprimez pas, et ne les expliquez pas encore.

**À souligner :** ces règles sont l'historique du marchand, pas un trucage de démo. La partie 2
s'y ajoute ; la remise à zéro ne désactive que ce que la démo a activé.

### 1.3 L'écran Résultats

Ouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results). Remplissez **Catalogue localisé** (Hardware, français), **Type de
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
| Search result, `perceuse` | 17 produits, les perceuses-visseuses sans fil en tête, chacune marquée **x2 ( 1 boost)**.<br><br>Cliquez Perceuse-visseuse sans fil TurboTec 18V 55 Nm : 88,44, puis 176,88 après le boost | la règle sans fil livrée (1.2) : elle se déclenche sur toute recherche qui contient "perceuse".<br><br>Après les étapes 2.4 et 2.5, les produits brushless et en promotion peuvent gagner un second boost |
| Search result, `sans fil` | 44 produits, aucune marque de boost | la règle livrée exige "perceuse" dans la recherche.<br><br>Après les étapes 2.4 et 2.5, les outils brushless et les promotions portent une marque, et la perceuse brushless en promotion compte les deux : ces boosts couvrent toutes les recherches |
| Search result, `disqueuse` | 12 produits, les meuleuses d'angle en tête, aucune marque de boost, avec des scores autour de 11<br><br>contre plus de 150 pour les perceuses boostées | le synonyme livré `disqueuse` = `meuleuse` : ses produits ne portent pas le mot, donc leur score est bas |
| Search result, `clé anglaise` | 2 produits, et tous deux sont faux : Jeu de 9 clés Torx T10-T50 et Jeu de 9 clés Allen hex 1.5-10 mm | pas encore de règle.<br><br>Après l'étape 2.1, les 3 clés à molette du synonyme, sans marque |
| Category listing, Power Tools | 61 produits, les outils sans fil en tête, chacun marqué **x2 ( 1 boost)** | la règle sans fil livrée couvre aussi cette catégorie |
| Category listing, catégorie de tête | **(0 épinglé)** | rien d'épinglé encore.<br><br>Après l'étape 2.6, **(1 épinglé)** : Perceuse-visseuse Brushless Kit 2x5Ah, avec une épingle sur son image |

**Attention :** l'arbre **Catégorie** liste les catégories de tous les catalogues, avec des noms en
langues mélangées, et il ne filtre pas pendant la saisie. La catégorie de tête de Bricolage
s'affiche **Heimwerken**, son nom allemand, avec Power Tools en dessous. Dépliez l'arbre à la main
avant la démo, pour savoir où cliquer.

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

1. **Avant :** cherchez `clé anglaise` - **2 résultats**, et tous deux sont faux : Jeu de 9 clés
   Torx et Jeu de 9 clés Allen. Les acheteurs disent clé anglaise, le catalogue dit clé à
   molette. Les deux mots désignent le même outil.
2. **Back office :** ouvrez [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.1). Ouvrez **"Demo tbx 2.1 fr: clé anglaise = clé à molette"**.
   Il est livré désactivé. Il est réglé ainsi :
   - Type de contexte : **Catalog localisé**, puis Catalogue(s) localisé(s) : Bricolage (fr)
   - Type de thésaurus : **Synonyme**
   - Synonymes : `clé anglaise`, `clé à molette`
3. Mettez **Actif** sur oui. Enregistrez.
4. **Après :** cherchez `clé anglaise` - **3 résultats**, les trois clés à molette : Clé à
   molette 300 mm ouverture 36 mm, Clé à molette 250 mm chromée FluxPro, Clé à molette 250 mm
   ouverture 30 mm. Cherchez `clé à molette` - les trois mêmes clés, dans un autre ordre.

**À souligner :**

- Pas de développeur, pas de réindexation. Cela s'applique à l'enregistrement.
- Un synonyme réunit des mots qui veulent dire exactement la même chose, dans la langue de la
  boutique : un mot courant, un mot régional, une abréviation. Il marche dans tous les sens.
- Un mot large qui doit ramener des mots plus précis (`luminaire` pour les ampoules et les spots)
  n'est pas un synonyme. En synonyme, `ampoule` ramènerait aussi les spots et les projecteurs.
  C'est une expansion - étape suivante.
- N'utilisez pas un thésaurus pour traduire (`drill` = `perceuse`). Chaque langue a son propre
  catalogue et son propre thésaurus.
- Le thésaurus compare les mots exacts : chercher `clé` seul donne toujours les mêmes 18
  résultats.

### 2.2 Activer une expansion préparée

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un mot large, une saison ou un besoin, ne trouve rien : aucun produit ne porte ce mot.
> - **Ce que ça fait :** Un mot ramène une liste choisie de mots plus précis. Dans un seul sens.
> - **L'impact :** Le marchand construit un thème ou une saison depuis la recherche, sans créer de catégorie.
> - **À dire :** "Vous décidez ce qu'un mot large veut dire chez vous. Un terme, et toute une saison répond."

1. **Avant :** cherchez `printemps` - **0 résultat**.
2. **Back office :** ouvrez [**Recherche > Thésaurus**](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx%202.2). Ouvrez
   **"Demo tbx 2.2 fr: printemps + tondeuse, taille-haie, ..."**. Il est livré désactivé. Il est réglé ainsi :
   - Type de contexte : **Catalog localisé**, puis Catalogue(s) localisé(s) : Bricolage (fr)
   - Type de thésaurus : **Expansion**
   - Terme de référence : `printemps`
   - Termes étendus : `tondeuse`, `taille-haie`, `arrosage`, `sécateur`, `terreau`
3. Mettez **Actif** sur oui. Enregistrez.
4. **Après :** cherchez `printemps` - **15 résultats**, dont 12 du rayon jardin : terreau,
   sécateurs, lance d'arrosage, programmateur d'arrosage, tondeuses.

**À souligner :** une expansion va dans un seul sens. `printemps` ramène les tondeuses ;
`tondeuse` renvoie toujours ses 5 produits. C'est ainsi qu'un marchand prépare une saison, ou
qu'un mot large ramène les mots plus précis.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), une catégorie a le réglage **Nom de la
> catégorie cherchable**. Aujourd'hui `robinetterie` ne trouve rien, alors que la
> catégorie Robinetterie existe, avec 6 produits : des mitigeurs, un robinet d'arrêt, un
> flexible de douche. Avec ce réglage et une réindexation, le nom de la catégorie deviendrait un
> mot cherché et ses produits reviendraient.

### 2.3 Répondre aux recherches que personne n'a prévues

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur tape un besoin ou une phrase qui ne correspond à aucun mot du catalogue.
> - **Ce que ça fait :** Quand la recherche normale ne trouve rien, Gally cherche par le sens (recherche vectorielle).
> - **L'impact :** La page sans résultat disparaît presque, sans liste de mots à entretenir.
> - **À dire :** "Quand les mots ne correspondent pas, Gally cherche par le sens. L'acheteur ne tombe jamais sur une page vide."

1. **Avant :** cherchez `outillage jardin` - **0 résultat**. Pareil pour `matériel électricien`
   et `anti-bruit`.
2. **Back office :** allez dans [**Paramètres > Configurations**](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet **Recherche vectorielle**.
3. Dans **La configuration s'applique à:**, choisissez Bricolage.
4. Activez **Utiliser en cas d'absence de résultat**. Cliquez **Enregistrer**.
5. **Après :**
   - `outillage jardin` - un kit d'outils de jardin à main, une bordure de jardin et un sécateur
     en tête
   - `matériel électricien` - le kit complet électricien, des gants isolants, puis des
     interrupteurs différentiels
   - `anti-bruit` - les deux casques antibruit en tête

**À souligner :** quand la recherche par mots ne trouve rien, Gally cherche par le sens. Le
thésaurus couvre les mots qu'on attend ; ceci couvre ceux auxquels on n'a pas pensé.

**Attention :**

- N'utilisez que des groupes nominaux courts comme ceux-ci. Les phrases complètes ("réparer une
  fuite", "peindre une chambre") donnent ici des premiers résultats sans rapport.
- Le compteur affiche 186 produits, quelle que soit la phrase (mesuré le 2026-12-11) : ce n'est
  pas un nombre de produits pertinents. Parlez de la première ligne, pas du nombre.
- À partir d'ici, aucune recherche n'affiche "0 résultat". Toutes les étapes qui partent de 0
  viennent avant celle-ci.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Recherche > Recherche vectorielle**](https://demo.gally.dev/admin/search/vector), les colonnes **Vectorisable** et
> **Prompt** choisissent quels attributs nourrissent la recherche vectorielle, et le texte que
> Gally construit à partir d'eux. N'y cochez rien : une case est enregistrée tout de suite.

### 2.4 Activer un boost préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une campagne ou un accord avec une marque demande de mettre certains produits en avant, à une date donnée.
> - **Ce que ça fait :** Une règle de boost préparée à l'avance, activée d'un clic.
> - **L'impact :** Les campagnes démarrent et s'arrêtent à l'heure, sans retravail.
> - **À dire :** "Préparez votre campagne à l'avance, activez-la le jour J, coupez-la après."

1. **Avant :** cherchez `sans fil` - 44 produits, aucun outil brushless dans les huit premiers.
2. **Back office :** [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4). Ouvrez **"Demo tbx 2.4: brushless first"**. Il est livré
   désactivé.
3. Cochez **Actif**. Enregistrer.
4. **Après :** cherchez `sans fil` - les six premiers sont tous les outils brushless.
5. Cherchez `meuleuse` - Meuleuse Brushless passe de la 8e place à la 1re.

**À souligner :** une règle peut attendre, désactivée ou datée, et passer en ligne au bon moment.

**Attention :** utilisez `sans fil` ou `meuleuse`. Sur `scie` ou `ponceuse` rien ne change - pas
de modèle brushless.

### 2.5 Activer le boost promotions préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** La pertinence seule ne sait pas ce que le marchand veut vendre : promotions, nouveautés, une marque.
> - **Ce que ça fait :** Une règle fait monter les produits qui remplissent une condition, en plus de la pertinence, dans les recherches ou les catégories.
> - **L'impact :** Les priorités commerciales se voient dans chaque liste de résultats, sans trier chacune à la main.
> - **À dire :** "La pertinence décide ce qui correspond. Vous décidez ce qui passe en premier."

1. **Avant :** cherchez `coffret`. Les deux premiers produits en promotion sont 5e et 19e. Cherchez `scie` :
   aucune promotion dans les huit premiers.
2. **Back office :** ouvrez [**Merchandising > Boosts**](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.5). Ouvrez **"Demo tbx 2.5: promotions first"**.
   Il est livré désactivé. Il est réglé ainsi :
   - Catalogue(s) localisé(s) : Bricolage (fr), Hardware (en), Heimwerken (de)
   - Type de requête : **Search result**, Tous les termes de recherches
   - Règle virtuelle : **Condition attribut**, **Promotion** est égal **vrai**
   - Modèle : **Constante**, Valeur du boost (%) : 100
3. Mettez **Actif** sur oui. Enregistrez.
4. **Après :** cherchez `coffret` - Coffret 25 forets HSS et Coffret 9 scies cloches, tous deux
   avec le badge "En promo", sont 1er et 2e.
5. Cherchez `scie` - Scie à onglet radiale 1800W et Scie circulaire sur table 1500W, toutes deux
   en promotion, sont 1re et 2e.

**À souligner :**

- La page d'édition a un bloc **Preview** : choisissez le catalogue localisé et un terme de recherche,
  puis cliquez **Prévisualiser** pour vérifier la règle avant de l'enregistrer.
- Le boost multiplie le score, il ne le remplace pas : un produit qui correspond mal à la
  recherche reste bas, même en promotion.
- Les boosts s'additionnent. Le boost "Demo tbx 2.4: brushless first" de l'étape 2.4 est toujours actif : un
  outil brushless en promotion reçoit les deux. Sur `sans fil`, deux kits de perceuse en promotion
  arrivent maintenant 5e et 6e, parmi les outils brushless.

### 2.6 Épingler un produit sur la page d'accueil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Certains produits doivent être à une place précise - un lancement, la sélection de l'accueil - quel que soit le classement.
> - **Ce que ça fait :** Épingle un produit à une position dans une catégorie. Les autres gardent leur ordre automatique autour.
> - **L'impact :** La main là où ça compte, l'automatique partout ailleurs.
> - **À dire :** "Mettez ce produit exactement ici. Gally continue de classer le reste."

1. **Avant :** la rangée "Notre sélection" de la page d'accueil montre Ponceuse à bande 900W,
   Ponceuse vibrante 1/3 de feuille 220W, Ponceuse excentrique filaire 400W.
2. **Back office :** allez dans [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories).
3. Dans **Choisir un catalogue**, prenez Hardware ; dans **Choisir une langue**, prenez
   la langue française.
4. Sélectionnez la **catégorie de tête** (**Bricolage**) de l'arbre.
5. Vérifiez que **Tri par défaut** est **Position**. Sinon l'épinglage est refusé.
   L'épingle vaut pour toutes les langues de la boutique.
6. Dans la liste des produits, trouvez **Perceuse-visseuse Brushless Kit 2x5Ah**
   (`TBX-ELP-PV-004`).
7. Cliquez **Épingler** et placez-la en premier. Cliquez **Enregistrer**.
8. **Après :** rechargez la page d'accueil. La perceuse ouvre la rangée "Notre sélection", avec
   son badge de promotion.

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

1. **Avant :** ouvrez [Outillage électroportatif > Scies électriques](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_15). Scie circulaire TurboTec (139,90 €) est première.
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Bricolage > Outillage électroportatif > Scies électriques**.
3. Passez **Tri par défaut** à **Price**. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
4. **Après :** rechargez la boutique avec **F5**. Scies électriques s'ouvre du moins cher au plus
   cher : Scie sauteuse filaire à 69,90 €, et Scie à onglet radiale à 269,90 € en dernier.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes), la colonne **Triable** fait d'un attribut une option
> de tri dans la boutique, par exemple le couple maximal d'une perceuse, **Couple max (Nm)**.
> L'option apparaîtrait tout de suite, mais le tri ne marcherait qu'après une réindexation.

### 2.8 Forcer une facette et la mettre en premier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Gally n'affiche un filtre que si la plupart des produits l'ont. Un filtre qui porte le message du marchand peut rester caché, ou tout en bas.
> - **Ce que ça fait :** Force l'affichage d'un filtre et fixe sa position.
> - **L'impact :** Le marchand met en avant le filtre qui vend la marque ou aide l'acheteur à choisir.
> - **À dire :** "Gally choisit les filtres tout seul. Vous pouvez quand même imposer celui qui compte pour vous, en tête."

1. **Avant :** le catalogue entier n'a pas de filtre "Marque". Seuls 388 des 525 produits ont
   une marque (74 %) : l'outillage à main et les accessoires n'en ont pas. Par défaut, Gally
   n'affiche un filtre que si au moins 90 % des produits de la page ont cet attribut, et il le
   recalcule pour chaque page, chaque recherche et chaque filtre.
2. **Back office :** allez dans [**Recherche > Facettes**](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand). Dans le panneau **Catégories** à gauche,
   sous **Par catégorie**, sélectionnez la
   catégorie de tête **Bricolage**.
3. Sur la ligne **Marque** :
   - Affichage : **Affiché**
   - Position : **1**

   Il n'y a pas de bouton Enregistrer : chaque changement est enregistré tout de suite.
4. **Après :** rechargez. "Marque" est le premier filtre : ForceMax 71, VoltSafe 55, AtelierPro
   50, FixMaster 48, et les autres.

**À souligner :** Gally le masquait par défaut. Le marchand a décidé que les marques font vendre,
et les a mises en premier. Le réglage ne vaut que pour cette catégorie.

### 2.9 Ajouter un attribut à la barre de recherche

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne peut pas affiner avant d'arriver sur la page de résultats.
> - **Ce que ça fait :** Fait apparaître un attribut comme section dans la fenêtre de recherche, avec des valeurs qui suivent la saisie.
> - **L'impact :** L'acheteur affine en tapant : moins d'étapes jusqu'au produit.
> - **À dire :** "Vous choisissez quels attributs peuvent apparaître pendant la saisie. Gally montre ceux qui vont avec la recherche."

1. **Avant :** tapez `visseuse`. Une seule section, Marque. Pas de section de tension.
2. **Back office :** allez dans [**Paramètres**, onglet **Attributs**](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage).
3. Sur **Tension**, cochez **Affiché dans l'autocomplete**. La case est enregistrée
   tout de suite, sans bouton Enregistrer.
4. **Après :** tapez `visseuse` - une nouvelle section Tension : 18V 10, 12V 2, 230V 2.
5. Tapez `meuleuse` - la même section avec 18V 4, 230V 3. Les valeurs suivent la requête.

**À souligner :** le marchand choisit quels attributs peuvent apparaître. Gally choisit ceux qui
conviennent à la requête, et leurs valeurs : `peinture` et `clé` montrent Tension avec les valeurs
de leurs propres produits, 230V 1 pour `peinture`, 18V 3 et 230V 2 pour `clé`. La section Marque
suit aussi : PeintExpress en tête pour `peinture`, ForceMax pour `clé`.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> **Recherchable** est sur cet écran. Les autres colonnes sont dans [**Recherche > Configuration >
> Attributs**](https://demo.gally.dev/admin/search/configuration/attributes), page **Attributs recherchables**. Montrez les colonnes, ne les cochez pas :
> une case est enregistrée tout de suite.
>
> - **Recherchable** - cette case est cochée pour **Couleur**. C'est pour cela que `brun` trouve
>   2 produits pour le bois, Lasure bois extérieur chêne clair et Huile pour teck : le mot n'est
>   dans aucun nom ni aucune description de produit, seulement dans cet attribut. Montrez-le en
>   direct : c'est une recherche dans la boutique, rien à cocher ici.
> - **Poids dans la recherche** - combien compte une correspondance dans cet attribut. Montez
>   **Marque**, et `forcemax` placerait les outils ForceMax avant les accessoires qui citent
>   seulement ForceMax comme marque compatible.
> - **Utilisé dans le correcteur** - les mots de l'attribut nourrissent la correction des fautes.
> - **Recherchable par proximité** - des mots trouvés proches l'un de l'autre dans cet attribut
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

1. **Avant :** ouvrez [Outils sans fil](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_86), le dernier élément du menu du haut. La page
   est vide : "0 produit dans cette catégorie", puis "Aucun produit trouvé". Dites : "Le marchand
   a créé le rayon. Il n'y a encore rien dedans."
2. **Back office :** [**Merchandising > Catégories**](https://demo.gally.dev/admin/merchandize/categories), sélectionnez **Bricolage > Outils sans fil**.
3. Activez **Catégorie virtuelle**. La règle apparaît, déjà remplie : **Sans fil** est égal
   **vrai**. Dites : "Le merchandiser a préparé la règle. Il suffit de l'activer."
4. Enregistrer. Si le premier enregistrement renvoie une erreur, enregistrez à nouveau.
5. **Après :** rechargez. **31 produits**, tous des outils sans fil d'Outillage électroportatif :
   Ponceuse excentrique sans fil ForceMax 18V 125 mm, Scie circulaire sans fil TurboTec 18V 165 mm,
   Scie sabre sans fil ForceMax 18V en tête, puis d'autres scies, des meuleuses et des perforateurs.

**À souligner :**

- La boutique en a déjà une sur un critère plus riche : [Rénover sa salle de bain](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_85),
  construite sur l'attribut Projet. Ses 38 produits viennent de 7 univers - plomberie, peinture,
  électricité, quincaillerie - une page que l'arbre des catégories ne sait pas faire.
- La règle tient la catégorie à jour : un nouvel outil sans fil y entre de lui-même.

### 2.11 Activer des produits associés préparés pour toute une catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Choisir les produits associés à la main, produit par produit, ne tient pas sur un vrai catalogue.
> - **Ce que ça fait :** Une règle donne des produits associés à tous les produits d'une catégorie.
> - **L'impact :** Chaque fiche produit suggère quelque chose, pour le travail d'une seule règle : plus de pages vues, des paniers plus gros.
> - **À dire :** "Une règle, et chaque produit de la catégorie en recommande d'autres."

1. **Avant :** ouvrez [Mètre ruban 5 m](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`). Le bandeau "Dans le même rayon"
   montre six tournevis : les outils de mesure n'ont pas de règle à eux, donc la règle générale de
   la boutique pour l'outillage à main remplit le bandeau.
2. **Back office :** ouvrez [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.11). Ouvrez
   **"Demo tbx 2.11: related within Mesure & Traçage"**. Elle est livrée désactivée. Elle est réglée ainsi :
   - Catalogue(s) localisé(s) : Bricolage (fr), Hardware (en), Heimwerken (de)
   - Applied to : **Related product**
   - Règle source (**Source rule engine**) - quels produits reçoivent la recommandation :
     **Catégorie** est égal **Bricolage > Outillage à main > Mesure & Traçage**.
   - Recommandations par règles, avec la règle cible activée (**Enable target rule**). Règle cible (**Target rule engine**) - ce qui est recommandé : la même condition, la même catégorie.
3. Mettez **Actif** sur oui. Enregistrez.
4. **Après :** rechargez le mètre ruban. Le bandeau montre maintenant six autres outils de mesure : Mètre
   ruban 8 m, deux niveaux à bulle, un niveau laser, un télémètre laser, une équerre.
5. Ouvrez **Détecteur de métaux** - il reçoit lui aussi six outils de mesure.
6. Ouvrez **Scie égoïne**, une scie à main - rien n'a changé : elle montre cinq autres scies à main,
   par sa propre règle de famille, puis un jeu de tournevis par le repli d'univers.

**À souligner :**

- Une règle, aucune liste de produits : elle couvre toute la catégorie, et un nouvel outil de
  mesure la rejoint tout seul.
- Ce sont des règles, pas un apprentissage sur les acheteurs. La liste vient dans un ordre fixe, moins le
  produit affiché - "le même rayon", pas une recommandation personnelle.
- La règle de démo passe avant la règle générale : elle a la priorité 0, celle d'une règle créée
  dans le back office, et la priorité la plus basse passe en premier. Les règles générales livrées ont la priorité 100.

### 2.12 Activer un cross-sell préparé pour le panier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Le panier est la dernière occasion d'ajouter un article, et il ne propose souvent rien.
> - **Ce que ça fait :** Une règle suggère des produits qui vont avec le contenu du panier.
> - **L'impact :** Un panier moyen plus élevé, au moment où l'acheteur achète.
> - **À dire :** "Ce qui va avec le panier, suggéré au moment de payer."

1. **Avant :** ajoutez [un tournevis](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-001) (`TBX-OAM-TV-001`) au panier et ouvrez le panier. Pas de
   bandeau de suggestion.
2. **Back office :** ouvrez [**Merchandising > Recommandations > Recommandations automatiques**](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx%202.12). Ouvrez
   **"Demo tbx 2.12: cross-sell Tournevis to Embouts de vissage"**. Elle est livrée désactivée. Elle est réglée ainsi :
   - Catalogue(s) localisé(s) : Bricolage (fr), Hardware (en), Heimwerken (de)
   - Applied to : **Cross-sell**
   - Règle source (**Source rule engine**) : **Catégorie** est égal **Bricolage > Outillage à main > Tournevis**.
   - Recommandations par règles, avec la règle cible activée (**Enable target rule**). Règle cible (**Target rule engine**) : **Catégorie** est égal **Bricolage > Accessoires & Consommables > Embouts de vissage**.
3. Mettez **Actif** sur oui. Enregistrez.
4. **Après :** rechargez le panier. Un bandeau "N'oubliez pas" montre huit
   embouts et porte-embouts : Coffret 32 embouts, les lots PH2, PZ2, T20 et T25, un porte-embout, et d'autres.
5. Remplacez le tournevis par [un autre](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-004) (`TBX-OAM-TV-004`) - les mêmes huit. Tout tournevis les
   reçoit.

**À souligner :** les perceuses ne sont pas utilisées ici volontairement : chacune a déjà sa
propre règle de cross-sell, le bandeau serait donc déjà à l'écran.

---

## Partie 3 - Ce que Gally fait tout seul

Le marchand a fait 12 changements en partie 2. Tout le reste de la boutique est le comportement
par défaut de Gally, et cette partie le montre. Gardez en place chaque changement de la partie 2 :
les exemples ci-dessous évitent ce qu'elle a changé.

### 3.1 Des filtres qui suivent la catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une seule liste de filtres pour toute la boutique ne sert à rien : un filtre de format de livre n'a pas de sens sur un crayon.
> - **Ce que ça fait :** Gally choisit, pour chaque page, les filtres que la plupart de ses produits ont.
> - **L'impact :** Des filtres utiles sur chaque page, sans réglage par catégorie.
> - **À dire :** "Personne n'a configuré ces filtres. Gally les choisit pour chaque page."

1. Ouvrez la catégorie de tête, [Bricolage](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_1) (525 produits). D'abord vient Marque, le filtre
   forcé à l'étape 2.8. Les autres sont le choix de Gally : Catégorie, Prix, Disponibilité,
   Nouveauté, En promotion.
2. Ouvrez [Outillage électroportatif](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_10) (61 produits). S'ajoutent : Tension, Type de moteur,
   Vitesses, Sans fil. Marque est toujours là, mais après Sans fil : le réglage de l'étape 2.8 ne
   vaut que pour la catégorie de tête, et ici c'est la règle des 90 % qui l'affiche.
3. Ouvrez [Peinture & Décoration > Peintures murales](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_32) (10 produits). Ceux-là ont disparu. S'ajoutent : Couleur,
   Finition, Rendement, Séchage rapide. Pas de Marque ici : les dix sont des PeintExpress, donc la
   boutique la masque.
4. Ouvrez [Sécurité & EPI](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_68) (35 produits). S'ajoutent : Tailles disponibles, Haute visibilité,
   Niveau de confort.

**À souligner :** la règle des 90 % de l'étape 2.8 à l'oeuvre. Personne n'a configuré ces
filtres : Gally les choisit pour chaque page, chaque recherche et chaque filtre. Une boutique qui
vend de l'électroportatif et de la peinture obtient des filtres différents pour chacun, sans rien
faire.

### 3.2 Des compteurs qui restent complets

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Si cocher un filtre cache les autres choix, l'acheteur doit revenir en arrière pour comparer.
> - **Ce que ça fait :** Le filtre coché garde toutes ses valeurs avec leur compte complet. Les autres filtres ne comptent que la sélection.
> - **L'impact :** L'acheteur combine ses choix librement et voit toujours où sont les produits.
> - **À dire :** "Cochez une marque : les autres marques restent là, avec leurs compteurs."

1. Ouvrez [Outillage électroportatif](https://demo.gally.dev/example/toolbox_fr/category/cat_tbx_10) (61 produits).
2. Dans **Marque**, cochez **TurboTec**.

**Vous devez voir :**

- 9 produits.
- Le filtre Marque liste toujours toutes les marques avec leur compteur complet : ForceMax 50,
  TurboTec 9, AtelierPro 1. L'acheteur peut ajouter une deuxième marque.
- Tension ne compte plus que les produits TurboTec : 18V 8, 12V 1.

### 3.3 Fautes de frappe et mots qui se prononcent pareil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les acheteurs font des fautes. Sans aide, une faute de frappe donne zéro résultat.
> - **Ce que ça fait :** Gally corrige les fautes de frappe et rapproche les mots qui se prononcent pareil. Rien à configurer.
> - **L'impact :** Les fautes de frappe ne coûtent plus de ventes.
> - **À dire :** "Vos clients tapent mal. Gally les comprend quand même."

1. Cherchez `ponseuse` - les ponceuses, avec les mêmes trois premiers que `ponceuse` : Ponceuse
   girafe, en promotion, puis Ponceuse multifonction delta et Ponceuse excentrique filaire.
2. Cherchez `meleuse` - les mêmes 12 résultats que `meuleuse`.
3. Cherchez `kable` - les mêmes 6 résultats que `cable`.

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

1. Cherchez `carrelage` - 10 produits.

Le boost promotions de l'étape 2.5 vaut pour toutes les recherches, mais l'ordre ci-dessous
tient. Niveau laser croix vert, en promotion, ne parle de carrelage que dans sa description : il
arrive 5e, en tête de ces six produits.

**Vous devez voir :**

- D'abord, quatre produits dont le nom correspond : Disque diamant carrelage, puis trois trépans
  pour carrelage (Trépan Ø 55, Trépan Ø 35, Coffret 4 trépans).
- En dernier, six produits qui ne parlent de carrelage que dans leur description, comme Maillet
  caoutchouc et Mastic silicone.

**À souligner :** par défaut, le nom du produit pèse dix fois plus que les autres champs. Le poids
de chaque attribut se règle dans [**Recherche > Configuration > Attributs**](https://demo.gally.dev/admin/search/configuration/attributes), page **Attributs recherchables**
(étape 2.9), et s'applique après une réindexation.

### 3.5 Les recherches suggérées

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne sait pas toujours comment formuler ce qu'il cherche.
> - **Ce que ça fait :** Propose des recherches faites par de vrais acheteurs, en gardant seulement celles qui ont trouvé quelque chose.
> - **L'impact :** L'acheteur est guidé vers des recherches qui marchent, et personne n'entretient la liste.
> - **À dire :** "Ces suggestions viennent de vos propres clients. Pas de fautes, pas d'impasses."

1. Tapez `sci` et attendez, sans appuyer sur Entrée. Section **Recherches populaires** : "scie à onglet", "scie circulaire", "scie
   sabre" et d'autres.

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

1. Tapez `peinture` et attendez, sans appuyer sur Entrée. Sous les catégories, le popup a une section
   **Blog** : les articles qui correspondent au mot, les mêmes que l'onglet Articles au point 3 ci-dessous. Si le popup montre
   des onglets, la fenêtre est trop étroite : cliquez **Blog**.
2. Appuyez sur Entrée. La page de résultats montre 49 produits.
3. Passez de **Produits** à **Articles**. 2 articles, menés par "Quel rouleau pour quelle peinture" et "Peindre un mur sans laisser de traces".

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
2. Dans le back office, rouvrez [**Analyse > Utilisation de la recherche**](https://demo.gally.dev/admin/analyze/search_usage), Bricolage en
   français, comme en [1.1](#11-le-tableau-de-bord-utilisation-de-la-recherche). Les recherches faites pendant la démo s'ajoutent aux
   compteurs. `clé anglaise` et `printemps`, cherchés aux étapes 2.1 et 2.2 avant que leur règle
   n'existe, peuvent maintenant apparaître dans les tableaux : `printemps` dans **Recherches sans
   résultat**, puisqu'elle ne trouvait rien alors. Le tableau enregistre les recherches passées,
   même une fois qu'une règle les a corrigées.
3. Rouvrez [**Analyse > Résultats**](https://demo.gally.dev/admin/analyze/results) et rejouez les requêtes de [1.3](#13-lécran-résultats). `sans fil` montre
   maintenant les boosts des étapes 2.4 et 2.5, `clé anglaise` trouve les clés à molette de
   l'étape 2.1, et la catégorie de tête affiche **(1 épinglé)** après l'étape 2.6. `perceuse`,
   `disqueuse` et Power Tools ne changent que là où un produit brushless ou en promotion gagne un
   boost.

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
- **Le bandeau du panier n'apparaît pas** - vérifiez que c'est bien un tournevis, et pas un autre
  produit, qui est dans le panier.

## Ce qui ne se montre pas en direct

Certains réglages ne s'appliquent qu'après une réindexation du catalogue. Sur la pile de démo,
réindexer veut dire recharger toutes les données d'exemple, ce qui efface aussi tous les
changements de cette démo. Chacun est expliqué, sans cliquer, dans l'étape du même sujet :

- les attributs vectorisés et leurs prompts - étape [2.3](#23-répondre-aux-recherches-que-personne-na-prévues)
- utiliser le nom de la catégorie dans la recherche de produits - étape [2.2](#22-activer-une-expansion-préparée)
- rendre un attribut triable - étape [2.7](#27-changer-le-tri-par-défaut-dune-catégorie)
- attributs recherchables, poids dans la recherche, correcteur, proximité, analyseur - étape [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche)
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

- **Passer la boutique en anglais** - certains produits y ont un autre nom : `TBX-ELP-PO-004` est
  une ponceuse à bande en français et une ponceuse vibrante en anglais.
- **Mal écrire `perceuse` en montrant "tbx: cordless first in Power tools"** - ce boost livré se déclenche quand la
  recherche contient "perceuse", donc `perseuse` trouve les perceuses mais sans le boost.
- **La section Tension sur `batterie`** - elle ne montre que 18V et 12V ; la tension des batteries
  est dans un attribut à part, les batteries 36V n'y apparaissent donc pas.

## Remise à zéro

Parcourez cette liste après la démo, ou avant si la vérification de l'état de départ a échoué.

1. [Recherche > Thésaurus](https://demo.gally.dev/admin/search/thesaurus/grid?thesaurus_name=Demo%20tbx) - "Demo tbx 2.1 fr: clé anglaise = clé à molette" et "Demo tbx 2.2 fr: printemps + tondeuse, taille-haie, ..." **désactivés**.
2. [Paramètres > Configurations](https://demo.gally.dev/admin/settings/configurations/vector_search), onglet Recherche vectorielle, Bricolage -
   Utiliser en cas d'absence de résultat **désactivé**.
3. [Merchandising > Boosts](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx) - "Demo tbx 2.5: promotions first" **désactivé** ; ["Demo tbx 2.4: brushless first"](https://demo.gally.dev/admin/merchandize/boost/grid?boost_name=Demo%20tbx%202.4) **désactivé**.
4. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), catégorie de tête (**Bricolage**) - Perceuse-visseuse Brushless Kit 2x5Ah
   **désépinglée** (bouton **Détacher**).
5. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Bricolage > Outillage électroportatif > Scies électriques** - Tri par défaut **Position**.
6. [Merchandising > Catégories](https://demo.gally.dev/admin/merchandize/categories), **Bricolage > Outils sans fil** - Catégorie virtuelle **désactivée**. Gardez la règle : elle fait partie de l'état de départ.
7. [Recherche > Facettes](https://demo.gally.dev/admin/search/facets?facetconfiguration_search=tbx_brand), panneau Catégories, catégorie de tête (**Bricolage**), Marque - Affichage **Auto**, sans position.
8. [Paramètres, onglet Attributs](https://demo.gally.dev/admin/settings/attributes?sourcefield_search=tbx_voltage) - Tension, Affiché dans l'autocomplete
   **décoché**.
9. [Merchandising > Recommandations > Recommandations automatiques](https://demo.gally.dev/admin/merchandize/recommender/auto_recommender/grid?recommender_name=Demo%20tbx) - "Demo tbx 2.11: related within Mesure & Traçage" et "Demo tbx 2.12: cross-sell Tournevis to Embouts de vissage" **désactivées**.
10. Dans la boutique, videz le panier.
11. Vérifiez à nouveau l'état de départ (Avant de commencer, étape 4).

Remettre une facette ou une configuration enregistre la valeur par défaut au lieu de la supprimer.
La boutique se comporte exactement comme avant.

---

Chaque étape, compteur et nom de produit a été vérifié sur une instance réelle le 2026-11-02, via
l'API du back office : les étapes dans cet ordre, chaque changement gardé, puis la remise à zéro.
L'étape 2.1 a été mesurée seule, depuis l'état de départ : le parcours cumulé utilisait un autre
synonyme. Elle a été revérifiée le 2026-12-09 sur une stack locale, avec le synonyme de ce guide :
chaque nombre et chaque nom correspondent, et `clé` seul (18 résultats, la section Matériau de
l'autocomplete) ne change pas, donc les étapes suivantes ne sont pas touchées.
Le 2026-11-09, un script Playwright a parcouru le guide de la boutique papershop dans les écrans
du back office et de la boutique, et les libellés d'écran de ce guide ont été corrigés d'après ce
passage.
Revérifié le 2026-12-03 sur une instance locale : écrans du back office en lecture seule, et
partie 2 appliquée avec la partie 3 mesurée, puis remise à zéro. Les autres boutiques d'exemple sont décrites dans leurs fiches - voir
[`README.md`](README.md).
