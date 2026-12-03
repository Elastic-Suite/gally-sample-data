[English](../en/demo-papershop.md)

# Guide de démo Gally - back office et boutique

> Script de démo. Pour les faits et chiffres de cette boutique, voir [`catalog-papershop.md`](catalog-papershop.md).

Ce guide déroule une démo Gally dans deux fenêtres : le back office et la boutique d'exemple. On
fait quelque chose dans le back office, on recharge la boutique, et on montre ce qui est apparu.

- **Public :** un marchand ou un product owner - quelqu'un qui utilisera le back office.
- **La question à laquelle il répond :** "qu'est-ce que je contrôle, et qu'est-ce que j'obtiens
  sans rien faire ?"
- **Il vous faut :** des notions de base de Gally (ce que sont un catalogue, une facette, un boost)
  et une pile locale avec les données d'exemple chargées.
- **Boutique utilisée :** Le livre & le lièvre (`papershop_fr`) : papeterie, livres et mobilier, en
  français. Ses chiffres et références sont dans [`catalog-papershop.md`](catalog-papershop.md).
- **Durée :** environ 30 minutes, ou 20 sans la partie 3 **(estimation)**.

Le guide a quatre parties :

1. [**Le back office**](#partie-1---le-back-office) - un court tour des menus qu'utilise la démo. Rien n'est encore changé.
2. [**Action et réaction**](#partie-2---action-et-réaction) - 12 actions dans le back office. Chacune s'ajoute aux précédentes.
   Rien n'est annulé avant la fin de la démo.
3. [**Ce que Gally fait tout seul**](#partie-3---ce-que-gally-fait-tout-seul) - boutique seulement : ce qui marche sans aucun réglage, tous
   les changements toujours en place.
4. [**Dans l'autre sens**](#partie-4---dans-lautre-sens) - ce que la boutique renvoie au back office.

---

## Avant de commencer

1. Ouvrez la boutique : `https://demo.gally.dev/example/papershop_fr`. La page d'accueil doit
   s'afficher.
2. Ouvrez le back office : `https://demo.gally.dev/fr`. Connectez-vous avec `admin@example.com` /
   `apassword`.
3. Placez les deux fenêtres côte à côte. Gardez la fenêtre de la boutique **plus large que 768
   pixels** : plus étroite, le popup de recherche passe en onglets (Produits, Blog, Suggestions) et
   ne montre que l'onglet Produits tant qu'on n'en clique pas un autre.
4. Vérifiez l'état de départ dans la boutique :
   - chercher `rame` - **0 résultat**
   - chercher `rentrée` - **0 résultat**
   - chercher `siège de bureau` - **0 résultat**
   - la rangée "Notre sélection" de la page d'accueil commence par Crayon graphite Tourbière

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
| [1](#partie-1---le-back-office) | back office | parcourir les menus | où se trouve chaque réglage |
| [2.1](#21-créer-un-synonyme) | back office | créer un synonyme | 0 résultat devient 7 |
| [2.2](#22-créer-une-expansion) | back office | créer une expansion | 0 résultat devient 46 |
| [2.3](#23-répondre-aux-recherches-que-personne-na-prévues) | back office | activer la recherche vectorielle sans résultat | une phrase trouve des chaises de bureau |
| [2.4](#24-activer-un-boost-préparé) | back office | activer un boost préparé | une marque prend la tête |
| [2.5](#25-créer-un-boost) | back office | créer un boost | les livres en promotion prennent la tête |
| [2.6](#26-épingler-un-produit-sur-la-page-daccueil) | back office | épingler un produit | la page d'accueil change |
| [2.7](#27-changer-le-tri-par-défaut-dune-catégorie) | back office | changer le tri par défaut d'une catégorie | la catégorie s'ouvre par prix |
| [2.8](#28-forcer-une-facette-et-la-mettre-en-premier) | back office | forcer une facette et la déplacer | un filtre masqué apparaît en premier |
| [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche) | back office | ajouter un attribut à l'autocomplétion | une nouvelle section dans la barre de recherche |
| [2.10](#210-rendre-une-catégorie-virtuelle) | back office | rendre une catégorie virtuelle | une catégorie vide reçoit 92 produits |
| [2.11](#211-créer-des-produits-associés-pour-toute-une-catégorie) | back office | créer des produits associés pour une catégorie | chaque classique montre d'autres classiques |
| [2.12](#212-créer-un-cross-sell-pour-le-panier) | back office | créer un cross-sell entre catégories | tout stylo plume suggère des encres |
| [3.1](#31-des-filtres-qui-suivent-la-catégorie) | boutique | ouvrir quatre catégories | des filtres différents dans chacune, sans réglage |
| [3.2](#32-des-compteurs-qui-restent-complets) | boutique | cocher une marque | des compteurs qui restent complets |
| [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil) | boutique | chercher avec des fautes | les bons produits malgré tout |
| [3.4](#34-le-nom-compte-plus-que-la-description) | boutique | chercher `voyage` | les titres avant les descriptions |
| [3.5](#35-des-recherches-suggérées) | boutique | taper `rom` | des recherches suggérées venues de vrais acheteurs |
| [3.6](#36-une-barre-de-recherche-plusieurs-types-de-contenu) | boutique | taper, puis chercher `papier` | produits et articles depuis une seule barre |
| [4](#partie-4---dans-lautre-sens) | les deux | ouvrir Analyse | l'activité de la boutique dans le back office |

---

## Partie 1 - Le back office

Environ 3 minutes, back office seulement. Ne changez rien pour l'instant : nommez chaque zone, et
dites quelle étape de la partie 2 l'utilisera.

1. **Analyse** - ce que font les acheteurs dans la boutique : **Résultats** et **Utilisation de la
   recherche**. On y revient en partie 4.
2. **Merchandising** - ce que voit l'acheteur, et dans quel ordre :
   - **Catégories** : l'arbre des catégories, l'ordre des produits, le tri par défaut, et les
     catégories construites par une règle (étapes 2.6, 2.7, 2.10).
   - **Recommandations** : produits associés et suggestions du panier (étapes 2.11, 2.12).
   - **Boosts** : des règles qui font monter certains produits dans les résultats de recherche
     (étapes 2.4, 2.5).
3. **Recherche** - comment une recherche est comprise et filtrée :
   - **Configuration > Attributs** : la page **Attributs recherchables**, combien compte chaque attribut dans
     une recherche, et comment son texte est lu (encadré de l'étape 2.9).
   - **Facettes** : quels filtres s'affichent, dans quelle catégorie, dans quel ordre (étape 2.8).
   - **Thésaurus** : synonymes et expansions (étapes 2.1, 2.2).
   - **Recherche vectorielle** : quels attributs alimentent la recherche vectorielle (encadré de
     l'étape 2.3).
4. **Paramètres** - le comportement de toute la boutique :
   - **Attributs** : quels attributs sont recherchables, triables, ou affichés dans
     l'autocomplete (étape 2.9, encadré de l'étape 2.7).
   - **Configurations** : la recherche vectorielle en cas d'absence de résultat (étape 2.3), et
     les réglages de pertinence de l'étape 3.3.

Il n'y a pas de sélecteur de catalogue pour tout le back office : chaque écran a le sien. Il
s'appelle **Choisir un catalogue** sur Catégories et Utilisation de la recherche,
**La configuration s'applique à:** sur Configurations, et **Catalogue localisé** sur Résultats.
Ici, choisissez toujours Le livre & le lièvre, en français.

**À souligner :** tout dans cette démo se fait ici, par le marchand, et se voit dans la boutique au
rechargement suivant. Pas de développeur, pas de réindexation.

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

1. **Avant :** cherchez `rame` - **0 résultat**. Les acheteurs disent rame, le catalogue dit
   ramette. Les deux mots désignent le même paquet de papier.
2. **Back office :** allez dans **Recherche > Thésaurus**, cliquez **Créer thésaurus**.
3. Remplissez :
   - Nom : au choix, par exemple "Demo rame"
   - Actif : oui
   - Type de contexte : **Catalog localisé**, puis Catalogue(s) localisé(s) : Le livre & le lièvre France
   - Type de thésaurus : **Synonyme**
   - Synonymes : `rame`, `ramette`
4. Cliquez **Créer**.
5. **Après :** cherchez `rame` - **7 résultats**, les sept ramettes de papier. Cherchez `ramette` -
   les mêmes 7, dans le même ordre.

**À souligner :**

- Pas de développeur, pas de réindexation. Cela s'applique à l'enregistrement.
- Un synonyme réunit des mots qui veulent dire exactement la même chose, dans la langue de la
  boutique : un mot courant, un mot régional, une abréviation. Il marche dans tous les sens.
- Un mot large qui doit ramener des mots plus précis (`siège` pour les chaises et les fauteuils)
  n'est pas un synonyme. En synonyme, `chaise` ramènerait aussi les fauteuils. C'est une
  expansion - étape suivante.
- N'utilisez pas un thésaurus pour traduire (`pen` = `stylo`). Chaque langue a son propre
  catalogue et son propre thésaurus.
- Le thésaurus compare le mot exact : `rames`, au pluriel, ne trouve toujours rien.

### 2.2 Créer une expansion

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Un mot large, une saison ou un besoin, ne trouve rien : aucun produit ne porte ce mot.
> - **Ce que ça fait :** Un mot ramène une liste choisie de mots plus précis. Dans un seul sens.
> - **L'impact :** Le marchand construit un thème ou une saison depuis la recherche, sans créer de catégorie.
> - **À dire :** "Vous décidez ce qu'un mot large veut dire chez vous. Un terme, et toute une saison répond."

1. **Avant :** cherchez `rentrée` - **0 résultat**.
2. **Back office :** **Recherche > Thésaurus**, cliquez **Créer thésaurus**.
3. Remplissez :
   - Nom : "Demo rentrée", Actif : oui
   - Type de contexte : Catalog localisé, puis Catalogue(s) localisé(s) : Le livre & le lièvre France
   - Type de thésaurus : **Expansion**
   - Terme de référence : `rentrée`
   - Termes étendus : `cahier`, `crayon`, `stylo`, `agenda`
4. Cliquez **Créer**.
5. **Après :** cherchez `rentrée` - **46 résultats**, tous de la papeterie : les crayons d'abord,
   puis agendas, cahiers, carnets, encres, stylos. `rentree` sans accent marche aussi.

**À souligner :** une expansion va dans un seul sens. `rentrée` ramène les cahiers ; `cahier` ne
ramène rien de plus. C'est ainsi qu'un marchand prépare une saison, ou fait ramener à un mot
large les mots plus précis.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans **Merchandising > Catégories**, une catégorie a le réglage **Nom de la catégorie
> cherchable**. Aujourd'hui `policier` ne trouve rien, alors que la catégorie existe. Avec ce
> réglage et une réindexation, le nom de la catégorie deviendrait un mot de recherche et les romans
> policiers reviendraient.

### 2.3 Répondre aux recherches que personne n'a prévues

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur tape un besoin ou une phrase qui ne correspond à aucun mot du catalogue.
> - **Ce que ça fait :** Quand la recherche normale ne trouve rien, Gally cherche par le sens (recherche vectorielle).
> - **L'impact :** La page sans résultat disparaît presque, sans liste de mots à entretenir.
> - **À dire :** "Quand les mots ne correspondent pas, Gally cherche par le sens. L'acheteur ne tombe jamais sur une page vide."

1. **Avant :** cherchez `siège de bureau` - **0 résultat**. Pareil pour `meubler un bureau` et
   `histoire de détective`.
2. **Back office :** allez dans **Paramètres > Configurations**, onglet **Recherche vectorielle**.
3. Dans **La configuration s'applique à:**, choisissez Le livre & le lièvre France.
4. Activez **Utiliser en cas d'absence de résultat**. Cliquez **Enregistrer**.
5. **Après :**
   - `siège de bureau` - les chaises de bureau en tête
   - `meubler un bureau` - les bureaux assis-debout en tête
   - `histoire de détective` - Histoires extraordinaires, Nouvelles histoires extraordinaires, puis
     un Sherlock Holmes

**À souligner :** quand la recherche par mots ne trouve rien, Gally cherche par le sens. Le
thésaurus couvre les mots qu'on attend ; ceci couvre ceux auxquels on n'a pas pensé.

**Attention :**

- N'utilisez que ces trois phrases. D'autres donnent des premiers résultats étranges.
- Le compteur affiche environ 100 produits, classés par proximité : c'est la **Valeur K** du même
  formulaire, pas un nombre de produits pertinents. Parlez de la première ligne, pas du nombre.
- À partir d'ici, aucune recherche n'affiche "0 résultat". Toutes les étapes qui partent de 0
  viennent avant celle-ci.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans **Recherche > Recherche vectorielle**, les colonnes **Vectorisable** et **Prompt**
> choisissent quels attributs alimentent la recherche vectorielle, et le texte que Gally construit
> à partir d'eux. N'y cochez rien : une case est enregistrée tout de suite.

### 2.4 Activer un boost préparé

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une campagne ou un accord avec une marque demande de mettre certains produits en avant, à une date donnée.
> - **Ce que ça fait :** Une règle de boost préparée à l'avance, activée d'un clic.
> - **L'impact :** Les campagnes démarrent et s'arrêtent à l'heure, sans retravail.
> - **À dire :** "Préparez votre campagne à l'avance, activez-la le jour J, coupez-la après."

1. **Avant :** cherchez `cahier`. Cahier piqué Bastide est 4e, Cahier piqué Colombage 6e.
2. **Back office :** **Merchandising > Boosts**. Ouvrez **"Reliure du Nord en tête"**. Il est livré
   désactivé.
3. Cochez **Actif**. Enregistrer.
4. **Après :** cherchez `cahier` - les deux cahiers Reliure du Nord sont 1er et 2e.
5. Cherchez `carnet` - Carnet de croquis Pigeonnier passe de la 4e place à la 1re.

**À souligner :** une règle peut attendre, désactivée ou datée, et passer en ligne au bon moment.

**Attention :** utilisez `cahier`, pas `papier` - sur `papier` les huit premiers ne changent pas.

### 2.5 Créer un boost

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** La pertinence seule ne sait pas ce que le marchand veut vendre : promotions, nouveautés, une marque.
> - **Ce que ça fait :** Une règle fait monter les produits qui remplissent une condition, en plus de la pertinence, dans les recherches ou les catégories.
> - **L'impact :** Les priorités commerciales se voient dans chaque liste de résultats, sans trier chacune à la main.
> - **À dire :** "La pertinence décide ce qui correspond. Vous décidez ce qui passe en premier."

1. **Avant :** cherchez `édition` - 69 livres. Trois des huit premiers portent le badge de
   promotion : Les Confessions 2e, Les Misérables 6e, Voyage en Italie 7e.
2. **Back office :** allez dans **Merchandising > Boosts**, cliquez **Créer boost**.
3. Remplissez :
   - Nom : "Demo promotions", Actif : oui
   - Catalogue(s) localisé(s) : Le livre & le lièvre France
   - Type de requête : **Search result**, Tous les termes de recherches
   - Règle virtuelle : **Ajouter une condition > Condition attribut**, **Promotion** est égal
     **vrai**
   - Modèle : **Constante**, Valeur du boost (%) : 100
4. Cliquez **Créer**.
5. **Après :** cherchez `édition` - **les huit** premiers livres sont en promotion : Les
   Confessions, Les Misérables, Voyage en Italie, Le Voyage du Beagle, et d'autres.
6. Cherchez `bureau` - les bureaux en promotion passent devant aussi.

**À souligner :**

- Le formulaire a un bloc **Preview** : choisissez le catalogue localisé et un terme de recherche,
  puis cliquez **Prévisualiser** pour vérifier la règle avant de l'enregistrer.
- Les boosts s'additionnent. Le boost Reliure du Nord de l'étape 2.4 est toujours actif : un
  cahier Reliure du Nord en promotion reçoit les deux.
- Le popup de la barre de recherche n'est pas concerné. C'est un type de requête à part,
  **Autocomplete**.

### 2.6 Épingler un produit sur la page d'accueil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Certains produits doivent être à une place précise - un lancement, la sélection de l'accueil - quel que soit le classement.
> - **Ce que ça fait :** Épingle un produit à une position dans une catégorie. Les autres gardent leur ordre automatique autour.
> - **L'impact :** La main là où ça compte, l'automatique partout ailleurs.
> - **À dire :** "Mettez ce produit exactement ici. Gally continue de classer le reste."

1. **Avant :** la rangée "Notre sélection" de la page d'accueil montre Crayon graphite Tourbière,
   Roller Lucarne, Roller Colline.
2. **Back office :** allez dans **Merchandising > Catégories**.
3. Dans **Choisir un catalogue**, prenez Le livre & le lièvre ; dans **Choisir une langue**, prenez
   la langue française.
4. Sélectionnez la **catégorie de tête** (**Le livre & le lièvre**) de l'arbre.
5. Vérifiez que **Tri par défaut** est **Position**. Sinon l'épinglage est refusé.
   L'épingle vaut pour toutes les langues de la boutique.
6. Dans la liste des produits, trouvez **Fauteuil de lecture Pigeonnier** (`LLV-MOB-FAU-004`).
7. Cliquez **Épingler** et placez-le en premier. Cliquez **Enregistrer**.
8. **Après :** rechargez la page d'accueil. Le fauteuil ouvre la rangée "Notre sélection".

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

1. **Avant :** ouvrez [Mobilier > Bureaux & tables > Bureaux](https://demo.gally.dev/example/papershop_fr/category/cat_llv_40). Pigeonnier (829 €) est premier.
2. **Back office :** **Merchandising > Catégories**, sélectionnez **Le livre & le lièvre > Mobilier > Bureaux & tables > Bureaux**.
3. Passez **Tri par défaut** à **Price**. Enregistrer.
4. **Après :** rechargez la boutique avec **F5**. Bureaux s'ouvre du moins cher au plus cher :
   Passerelle 189 €, Guéret 249 €, Colombage 329 €, et Pigeonnier en dernier.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> Dans **Paramètres**, onglet **Attributs**, la colonne **Triable** fait d'un attribut une option
> de tri dans la boutique, par exemple le nombre de pages d'un livre. L'option apparaîtrait tout de
> suite, mais le tri ne marcherait qu'après une réindexation.

### 2.8 Forcer une facette et la mettre en premier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Gally n'affiche un filtre que si la plupart des produits l'ont. Un filtre qui porte le message du marchand peut rester caché, ou tout en bas.
> - **Ce que ça fait :** Force l'affichage d'un filtre et fixe sa position.
> - **L'impact :** Le marchand met en avant le filtre qui vend la marque ou aide l'acheteur à choisir.
> - **À dire :** "Gally choisit les filtres tout seul. Vous pouvez quand même imposer celui qui compte pour vous, en tête."

1. **Avant :** le catalogue entier n'a pas de filtre "Matières durables". Seuls 160 des 250
   produits ont cet attribut. Par défaut, Gally n'affiche un filtre que si au moins 90 % des
   produits de la page ont cet attribut, et il le recalcule pour chaque page, chaque recherche et
   chaque filtre.
2. **Back office :** allez dans **Recherche > Facettes**. Dans le panneau **Catégories** à gauche,
   sous **Par catégorie**, sélectionnez la catégorie de tête, **Le livre & le lièvre**.
3. Sur la ligne **Matières durables** :
   - Affichage : **Affiché**
   - Position : **1**

   Il n'y a pas de bouton Enregistrer : chaque changement est enregistré tout de suite.
4. **Après :** rechargez. "Matières durables" est le premier filtre, avec une case **Oui**.

**À souligner :** Gally le masquait par défaut. Le marchand a décidé que la durabilité fait vendre,
et l'a mis en premier. Le réglage ne vaut que pour cette catégorie.

### 2.9 Ajouter un attribut à la barre de recherche

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne peut pas affiner avant d'arriver sur la page de résultats.
> - **Ce que ça fait :** Fait apparaître un attribut comme section dans la fenêtre de recherche, avec des valeurs qui suivent la saisie.
> - **L'impact :** L'acheteur affine en tapant : moins d'étapes jusqu'au produit.
> - **À dire :** "Vous choisissez quels attributs peuvent apparaître pendant la saisie. Gally montre ceux qui vont avec la recherche."

1. **Avant :** tapez `cahier`. Sections : Marque, Matière, Couleur, Réglure, Reliure.
2. **Back office :** allez dans **Paramètres**, onglet **Attributs**.
3. Sur **Pays de fabrication**, cochez **Affiché dans l'autocomplete**. La case est enregistrée
   tout de suite, sans bouton Enregistrer.
4. **Après :** tapez `cahier` - une nouvelle section Pays de fabrication : France 4, Allemagne 1,
   Espagne 1.
5. Tapez `bureau` - la même section, avec la Pologne en tête. Les valeurs suivent la requête.

**À souligner :** le marchand choisit quels attributs peuvent apparaître. Gally choisit ceux qui
conviennent à la requête, et leurs valeurs : `bureau` n'affiche pas de section Réglure ni Reliure,
`cahier` si.

> 🔧 **Demande une réindexation - expliquer, ne pas cliquer**
>
> **Recherchable** est sur cet écran. Les autres colonnes sont dans **Recherche > Configuration >
> Attributs**, page **Attributs recherchables**. Montrez les colonnes, ne les cochez pas :
> une case est enregistrée tout de suite.
>
> - **Recherchable** - les mots de cet attribut sont cherchés. Si **Pays de fabrication** était
>   recherchable, `pologne` trouverait les bureaux polonais.
> - **Poids dans la recherche** - combien compte un mot trouvé dans cet attribut. Exemple :
>   `chêne` trouve les meubles en chêne et la marque Chêne & Fer. Donnez plus de poids à
>   **Marque**, et la marque passe en tête.
> - **Utilisé dans le correcteur** - les mots de l'attribut alimentent la correction des fautes.
> - **Recherchable par proximité** - les mots trouvés proches les uns des autres dans cet attribut
>   sont mieux classés.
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

1. **Avant :** ouvrez [Fabriqué en France](https://demo.gally.dev/example/papershop_fr/category/cat_llv_55), le dernier élément du menu du haut. La page
   est vide : "0 produit dans cette catégorie", puis "Aucun produit trouvé". Dites : "Le marchand
   a créé le rayon. Il n'y a encore rien dedans."
2. **Back office :** **Merchandising > Catégories**, sélectionnez **Le livre & le lièvre > Fabriqué en France**.
3. Activez **Catégorie virtuelle**.
4. Règle : **Pays de fabrication** est égal **France**. Enregistrer.
5. **Après :** rechargez. **92 produits** venus de toute la boutique, tous fabriqués en France :
   Roller Fontenay, Roller Guéret, Stylo plume Pigeonnier en tête. 30 articles de papeterie, 46
   livres, 16 meubles.

**À souligner :**

- La boutique a déjà une catégorie de ce genre : "Sélection éco-responsable".
- La règle tient la catégorie à jour : un produit fabriqué en France y entre de lui-même.

### 2.11 Créer des produits associés pour toute une catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Choisir les produits associés à la main, produit par produit, ne tient pas sur un vrai catalogue.
> - **Ce que ça fait :** Une règle donne des produits associés à tous les produits d'une catégorie.
> - **L'impact :** Chaque fiche produit suggère quelque chose, pour le travail d'une seule règle : plus de pages vues, des paniers plus gros.
> - **À dire :** "Une règle, et chaque produit de la catégorie en recommande d'autres."

1. **Avant :** ouvrez [Orgueil et Préjugés](https://demo.gally.dev/example/papershop_fr/product/LLV-LIV-CLA-001) (`LLV-LIV-CLA-001`). Le bandeau "Vous aimerez aussi"
   montre du cross-sell : un carnet de croquis, une ramette, un trieur, un fauteuil. Cette boutique
   n'a aucune règle de produits associés.
2. **Back office :** allez dans **Merchandising > Recommandations > Recommandations automatiques**, cliquez
   **Créer recommandation automatique**.
3. Remplissez :
   - Actif : oui, Nom : "Demo related"
   - Catalogue(s) localisé(s) : Le livre & le lièvre France
   - Applied to : **Related product**
4. Règle source (**Source rule engine**) - quels produits reçoivent la recommandation :
   1. Cliquez **Ajouter une condition**, puis **Condition attribut**.
   2. Attribut : **Catégorie**. Opérateur : **est égal**.
   3. Dans l'arbre des catégories, choisissez **Le livre & le lièvre > Livres > Romans & littérature > Littérature
      classique**.
5. Règle cible (**Target rule engine**) - ce qui est recommandé : la même condition, la même catégorie.
6. Cliquez **Créer**.
7. **Après :** rechargez le livre. Le bandeau montre six autres classiques : Les Misérables,
   Madame Bovary, Les Hauts de Hurlevent, De grandes espérances, Moby Dick, La Métamorphose.
8. Ouvrez **Moby Dick** - il reçoit lui aussi six classiques, sans Moby Dick lui-même.
9. Ouvrez **Le Chien des Baskerville**, un roman policier - rien n'a changé.

**À souligner :**

- Une règle, aucune liste de produits : elle couvre les 12 classiques, et un classique ajouté
  demain la rejoint tout seul.
- La boutique demande d'abord les produits associés, et se rabat sur le cross-sell quand il n'y en
  a pas.
- Ce sont des règles, pas un apprentissage sur les acheteurs. La liste vient dans un ordre fixe, moins le
  produit affiché - "le même rayon", pas une recommandation personnelle.

### 2.12 Créer un cross-sell pour le panier

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Le panier est la dernière occasion d'ajouter un article, et il ne propose souvent rien.
> - **Ce que ça fait :** Une règle suggère des produits qui vont avec le contenu du panier.
> - **L'impact :** Un panier moyen plus élevé, au moment où l'acheteur achète.
> - **À dire :** "Ce qui va avec le panier, suggéré au moment de payer."

1. **Avant :** ajoutez [Stylo plume Encrier](https://demo.gally.dev/example/papershop_fr/product/LLV-PAP-PLU-001) (`LLV-PAP-PLU-001`) au panier et ouvrez le panier.
   Pas de bandeau de suggestion.
2. **Back office :** **Merchandising > Recommandations > Recommandations automatiques**, cliquez **Créer recommandation automatique**.
3. Remplissez :
   - Actif : oui, Nom : "Demo cross-sell"
   - Catalogue(s) localisé(s) : Le livre & le lièvre France
   - Applied to : **Cross-sell**
4. Règle source (**Source rule engine**) : **Catégorie** est égal **Le livre & le lièvre > Papeterie > Écriture > Stylos plume**.
5. Règle cible (**Target rule engine**) : **Catégorie** est égal **Le livre & le lièvre > Papeterie > Écriture > Encres & recharges**.
6. Cliquez **Créer**.
7. **Après :** rechargez le panier. Un bandeau "Complète bien votre panier" montre les sept
   encres : Bleu Frimaire, Noir Ardoise, Sauge Clairière, et les autres.
8. Remplacez le stylo par **Stylo plume Sillage** - les mêmes sept encres. Tout stylo plume les
   reçoit.

**À souligner :** avec deux produits dans le panier, les suggestions des deux sont réunies, jusqu'à
huit.

---

## Partie 3 - Ce que Gally fait tout seul

Le marchand a fait 12 changements dans la partie 2. Tout le reste de la boutique est le
comportement par défaut de Gally, et cette partie le montre. Gardez en place tous les changements
de la partie 2 : les exemples ci-dessous évitent ce qu'elle a changé.

### 3.1 Des filtres qui suivent la catégorie

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Une seule liste de filtres pour toute la boutique ne sert à rien : un filtre de format de livre n'a pas de sens sur un crayon.
> - **Ce que ça fait :** Gally choisit, pour chaque page, les filtres que la plupart de ses produits ont.
> - **L'impact :** Des filtres utiles sur chaque page, sans réglage par catégorie.
> - **À dire :** "Personne n'a configuré ces filtres. Gally les choisit pour chaque page."

1. Ouvrez la catégorie de tête, [Le livre & le lièvre](https://demo.gally.dev/example/papershop_fr/category/cat_llv_1). En premier vient Matières durables, le filtre
   forcé à l'étape 2.8. Les autres sont le choix de Gally : Catégorie, Prix, Disponibilité,
   Nouveauté, En promotion, Marque, Pays de fabrication.
2. Ouvrez [Papeterie](https://demo.gally.dev/example/papershop_fr/category/cat_llv_2). Deux filtres s'ajoutent : Matière et Couleur.
   Matières durables est toujours là, mais après Couleur : le réglage de l'étape 2.8 ne vaut que
   pour la catégorie de tête, et ici c'est la règle des 90 % qui l'affiche.
3. Ouvrez [Livres](https://demo.gally.dev/example/papershop_fr/category/cat_llv_20). Les filtres de la papeterie ont disparu. Cinq filtres des livres s'ajoutent :
   Format, Reliure, Auteur, Nombre de pages, Année de parution.
4. Ouvrez [Papeterie > Cahiers & carnets > Cahiers scolaires](https://demo.gally.dev/example/papershop_fr/category/cat_llv_4) (8 produits). Grammage (g/m²) et Réglure apparaissent.

**À souligner :** la règle des 90 % de l'étape 2.8 en action. Personne n'a configuré ces filtres :
Gally les choisit pour chaque page, chaque recherche et chaque filtre.

### 3.2 Des compteurs qui restent complets

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Si cocher un filtre cache les autres choix, l'acheteur doit revenir en arrière pour comparer.
> - **Ce que ça fait :** Le filtre coché garde toutes ses valeurs avec leur compte complet. Les autres filtres ne comptent que la sélection.
> - **L'impact :** L'acheteur combine ses choix librement et voit toujours où sont les produits.
> - **À dire :** "Cochez une marque : les autres marques restent là, avec leurs compteurs."

1. Ouvrez [Papeterie](https://demo.gally.dev/example/papershop_fr/category/cat_llv_2) (90 produits).
2. Dans **Marque**, cochez **Papeloup** - 17 produits.

**Vous devez voir :**

- Seulement les 17 produits Papeloup.
- Le filtre Marque liste toujours toutes les marques avec leur compteur complet : Verso 24,
  Papeloup 17, Lumen Atelier 12, Feuillet 10, etc. L'acheteur peut ajouter une deuxième marque.
- Couleur et les autres filtres ne comptent plus que les produits Papeloup : Terracotta 6, Vert
  sauge 6, Bleu nuit 3, etc. Couleur affiche des pastilles : survolez-en une pour voir son compteur.

### 3.3 Fautes de frappe et mots qui se prononcent pareil

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les acheteurs font des fautes. Sans aide, une faute de frappe donne zéro résultat.
> - **Ce que ça fait :** Gally corrige les fautes de frappe et rapproche les mots qui se prononcent pareil. Rien à configurer.
> - **L'impact :** Les fautes de frappe ne coûtent plus de ventes.
> - **À dire :** "Vos clients tapent mal. Gally les comprend quand même."

1. Cherchez `cahir` - les cahiers reviennent.
2. Cherchez `stilo` - les mêmes 15 résultats que `stylo`.
3. Cherchez `krayon` - 15 résultats, dont les 7 crayons graphite.
4. Cherchez `chèze` - 28 résultats. Les trois premiers sont en promotion, remontés par le boost
   de l'étape 2.5 : Bureau assis-debout Tramontane, Étagère murale Écluse, Bureau Bastide.
   Viennent ensuite les chaises de bureau, à commencer par Chaise de bureau Grisaille.

**À souligner :**

- Les étapes 1-2 relèvent de la tolérance aux fautes.
- Les étapes 3-4 changent la première lettre, ce que la tolérance aux fautes ne fait jamais. Elles
  marchent parce que les mots se prononcent pareil (correspondance phonétique).
- À l'étape 4, la correspondance phonétique a trouvé les chaises, et le boost des promotions du
  marchand s'applique toujours par-dessus.
- Aucun message "vouliez-vous dire". L'acheteur obtient simplement des résultats.
- Ce sont des réglages par défaut de toute la boutique, dans **Paramètres > Configurations**,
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

1. Cherchez `voyage` - 8 livres.

Le boost des promotions de l'étape 2.5 s'applique à toutes les recherches, mais il ne change pas
l'ordre ici : les cinq livres qui ont "Voyage" dans leur titre sont tous en promotion.

**Vous devez voir :**

- D'abord, les quatre titres qui contiennent "Voyage" : Voyage en Italie, Le Voyage du Beagle,
  Voyage au centre de la Terre, Voyage avec un âne.
- Puis Les Gravures des Voyages extraordinaires, dont le titre contient "Voyages".
- En dernier, les trois livres qui ne parlent de voyage que dans leur description.

**À souligner :** par défaut, le nom du produit pèse dix fois plus que les autres champs. Le poids
de chaque attribut se règle dans **Recherche > Configuration > Attributs**, page **Attributs recherchables**
(étape 2.9), et s'applique après une réindexation.

### 3.5 Des recherches suggérées

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** L'acheteur ne sait pas toujours comment formuler ce qu'il cherche.
> - **Ce que ça fait :** Propose des recherches faites par de vrais acheteurs, en gardant seulement celles qui ont trouvé quelque chose.
> - **L'impact :** L'acheteur est guidé vers des recherches qui marchent, et personne n'entretient la liste.
> - **À dire :** "Ces suggestions viennent de vos propres clients. Pas de fautes, pas d'impasses."

1. Tapez `rom` et attendez, sans appuyer sur Entrée. Section **Recherches populaires** : "roman policier", "romans ados".

Dans une fenêtre étroite, les recherches suggérées sont sous l'onglet **Suggestions**.

**À souligner :** les recherches suggérées viennent de ce que les acheteurs ont réellement
cherché dans cette boutique. Personne ne les a écrites.

### 3.6 Une barre de recherche, plusieurs types de contenu

> [!NOTE]
> 💡 **En bref**
>
> - **Le problème :** Les guides et les articles vivent à part des produits, dans une autre recherche ou dans aucune.
> - **Ce que ça fait :** Une seule recherche couvre les produits, les catégories et les pages de contenu, chacun classé à sa façon.
> - **L'impact :** Le contenu qui aide à choisir se trouve depuis la même barre, et mène aux produits.
> - **À dire :** "Une barre de recherche pour les produits, les catégories et les articles."

1. Tapez `papier` et attendez, sans appuyer sur Entrée. Sous les catégories, le popup a une section
   **Blog** : les articles qui correspondent au mot, les mêmes qu'à l'étape 3. Si le popup montre
   des onglets, la fenêtre est trop étroite : cliquez **Blog**.
2. Appuyez sur Entrée. La page de résultats montre 49 produits.
3. Passez de **Produits** à **Articles**. 5 articles, menés par "Le papier recyclé passe-t-il vraiment en imprimante" et "Le grammage, et pourquoi 80 g ne suffit pas toujours".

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
2. Dans le back office, ouvrez **Analyse > Utilisation de la recherche** : recherches, produits
   vus, ajouts au panier, sessions, et le tableau **Recherches populaires** avec sa colonne
   **Taux de conv.**
3. Ouvrez **Analyse > Résultats**. Choisissez le catalogue, le **Type de requête** (Search result
   ou Category listing), puis un terme de recherche ou une catégorie. Il montre le classement ;
   cliquez une ligne pour le détail de ce produit. Essayez `édition`, avec le boost de l'étape 2.5
   actif.

**Attention :** les événements sont traités chaque minute, mais le délai avant que le tableau de
bord les affiche n'a pas été mesuré. Faites quelques recherches avant la démo plutôt que de compter
dessus en direct.

**À souligner :** les recherches suggérées de l'étape 3.5 viennent des mêmes données. Gally les
filtre : pas de fautes de frappe, pas de recherche sans résultat, rien de plus de 180 jours.

---

## Si quelque chose cloche

- **Une recherche donne des résultats là où le guide dit 0** - la démo précédente n'a pas été
  remise à zéro, ou l'étape 2.3 est déjà faite. Vérifiez Recherche > Thésaurus et Paramètres >
  Configurations, onglet Recherche vectorielle.
- **Le tri n'a pas changé** - rechargez avec F5.
- **Le popup ne montre ni articles ni recherches suggérées** - la fenêtre de la boutique fait 768
  pixels ou moins, le popup utilise donc des onglets. Élargissez la fenêtre, ou cliquez **Blog**
  ou **Suggestions**.
- **Un boost ne change rien** - vérifiez le terme cherché. Chaque étape de boost indique le terme à
  utiliser.
- **Le bandeau du panier n'apparaît pas** - vérifiez que c'est bien le stylo, et pas un autre
  produit, qui est dans le panier.

## Ce qui ne se montre pas en direct

Certains réglages ne s'appliquent qu'après une réindexation du catalogue. Sur la pile de démo,
réindexer veut dire recharger toutes les données d'exemple, ce qui efface aussi tous les
changements de cette démo. Chacun est expliqué, sans cliquer, dans l'étape qui traite du même
sujet :

- les attributs vectorisés et leurs prompts - étape [2.3](#23-répondre-aux-recherches-que-personne-na-prévues)
- utiliser le nom de la catégorie dans la recherche de produits - étape [2.2](#22-créer-une-expansion)
- rendre un attribut triable - étape [2.7](#27-changer-le-tri-par-défaut-dune-catégorie)
- attributs cherchables, poids de recherche, correcteur, recherche par proximité, analyseur -
  étape [2.9](#29-ajouter-un-attribut-à-la-barre-de-recherche)
- les réglages de pertinence (ils s'appliquent tout de suite, mais la partie 3 s'appuie sur les
  valeurs par défaut) - étape [3.3](#33-fautes-de-frappe-et-mots-qui-se-prononcent-pareil)

## Ce qui relève de la boutique, pas de Gally

Ne présentez pas ceci comme des fonctions de Gally :

- masquer un filtre qui n'a qu'une seule valeur
- les catégories du popup de recherche (une recherche de texte faite dans le navigateur)
- les pastilles de couleur, "voir plus" après cinq options, le popup qui attend deux caractères
- la règle de disponibilité et le bouton "ajouter au panier" désactivé
- l'upsell : Gally a des règles d'upsell, mais la boutique ne les affiche jamais

## À éviter dans cette boutique

Les résultats ci-dessous sont ceux de l'état de départ. Après l'étape 2.3, une recherche qui ne
trouvait rien renvoie à la place la liste de la recherche vectorielle.

- **Chercher un nom de catégorie** - `policier` et `classique` ne renvoient rien, alors que ces
  catégories existent.
- **Faire glisser le filtre de prix** - sa plage est fausse. Utilisez le tri par prix à la place.

## Remise à zéro

Parcourez cette liste après la démo, ou avant si la vérification de l'état de départ a échoué.

1. Recherche > Thésaurus - supprimez "Demo rame" et "Demo rentrée".
2. Paramètres > Configurations, onglet Recherche vectorielle, Le livre & le lièvre France -
   Utiliser en cas d'absence de résultat **désactivé**.
3. Merchandising > Boosts - supprimez "Demo promotions" ; "Reliure du Nord en tête" **désactivé**.
4. Merchandising > Catégories, catégorie de tête (**Le livre & le lièvre**) - Fauteuil de lecture Pigeonnier **désépinglé** (bouton **Détacher**).
5. Merchandising > Catégories, **Le livre & le lièvre > Mobilier > Bureaux & tables > Bureaux** - Tri par défaut **Position**.
6. Merchandising > Catégories, **Le livre & le lièvre > Fabriqué en France** - Catégorie virtuelle **désactivée**, règle vidée.
7. Recherche > Facettes, panneau Catégories, catégorie de tête (**Le livre & le lièvre**), Matières durables - Affichage **Auto**, sans
   position.
8. Paramètres, onglet Attributs - Pays de fabrication, Affiché dans l'autocomplete
   **décoché**.
9. Merchandising > Recommandations > Recommandations automatiques - supprimez "Demo related" et "Demo cross-sell".
10. Dans la boutique, videz le panier.
11. Vérifiez à nouveau l'état de départ (Avant de commencer, étape 4).

Remettre une facette ou une configuration enregistre la valeur par défaut au lieu de la supprimer.
La boutique se comporte exactement comme avant.

---

Chaque étape, compteur et nom de produit a été vérifié sur une instance réelle le 2026-11-02, via
l'API du back office : les étapes dans cet ordre, chaque changement gardé, puis la remise à zéro.
Le 2026-11-09, un script Playwright a parcouru tout le guide dans les écrans du back office et de
la boutique, et ses libellés ont été corrigés d'après ce passage.
Revérifié le 2026-12-03 sur une instance locale : écrans du back office en lecture seule, et
partie 2 appliquée avec la partie 3 mesurée, puis remise à zéro. Les autres boutiques d'exemple sont décrites dans leurs fiches - voir
[`README.md`](README.md).
