# Papeterie - données du catalogue

> Fiche catalogue. Pour mener la démo, utilisez [`demo-papershop.md`](demo-papershop.md).

Une papeterie, une librairie et un vendeur de mobilier sous un même toit : 250 produits, une seule
liste de prix en euros, un seul catalogue derrière trois vitrines (`papershop_fr`, `papershop_en`,
`papershop_de`). Le français (`papershop_fr`) marche le mieux : les produits sont nommés en français
et tous les contrôles en direct y ont été faits. La recherche vectorielle répond aussi en anglais et
en allemand.

La démo elle-même est dans [demo-papershop.md](demo-papershop.md). La démo anglaise se déroule sur la boutique anglaise,
`papershop_en`, avec des mots de recherche anglais ; la démo française se déroule sur `papershop_fr`.

## En un coup d'œil

| Élément | Dans cette boutique |
|---|---|
| Produits | 250 |
| Rayons | 3 : Écriture & papier 90, Livres 90, Mobilier 70 |
| Langues | français `papershop_fr`, anglais `papershop_en`, allemand `papershop_de` |
| Catégories | 54, quatre niveaux, une construite par une règle |
| Prix | de 1,20 € à 1290 €, la fourchette la plus large des quatre boutiques |
| Rupture de stock | 11 produits |
| En promotion | 51 produits |
| Articles | 18, le plus par produit de toutes les boutiques, chacun lié à de vrais produits |
| Types de produits | 199 simples, 51 avec variantes (certains cahiers en trois couleurs) ; chaque gamme a ses propres attributs |
| Attributs en autocomplétion | marque seule |

## Catégories

Ids, facettes et nombres mesurés en direct sur `papershop_fr`.

| Catégorie | Id | Produits | Particularité |
|---|---|---|---|
| Papeterie (racine) | `cat_pap_1` | 250 | facettes : Catégorie, Prix, Disponibilité, Nouveauté, En promotion, Marque, Pays de fabrication ; ses 3 premiers produits remplissent "Notre sélection" sur la page d'accueil |
| Écriture & papier | `cat_pap_2` | 90 | ajoute Matière, Couleur, Matières durables, Exclusivité ; pas de Réglure à ce niveau |
| Cahiers scolaires | `cat_pap_4` | 8 | ajoute Grammage, Réglure (6 valeurs), Format, Reliure, Nombre de pages |
| Livres | `cat_pap_20` | 90 | ajoute Format, Reliure, Auteur, Nombre de pages, Année de parution. Langue du texte reste masqué : tous les livres sont en anglais, volontairement, pour qu'une seule couverture serve à toutes les boutiques, et la boutique masque un filtre qui n'a qu'une valeur |
| Littérature classique | `cat_pap_22` | 12 | Auteur : Charles Dickens 2, Jane Austen 2, Victor Hugo 2, et d'autres |
| Mobilier | `cat_pap_38` | 70 | ajoute Matière, Couleur, Matières durables, Exclusivité, Largeur, Hauteur, Profondeur, Montage nécessaire ; pas d'Auteur |
| Bureaux | `cat_pap_40` | 8 | tri par défaut par position ; prix de 189 € à 829 € |
| Accessoires d'atelier | `cat_pap_52` | 5 | uniquement des serre-livres, alors que 25 produits portent la marque Lumen Atelier |
| Sélection éco-responsable | `cat_pap_54` | 104 | construite par une règle : tout produit marqué durable ; label vert "Éco", jamais sur un livre |

## Produits à connaître

| SKU | Nom | Pourquoi |
|---|---|---|
| `PAP-PAP-AGE-008` | Agenda Vannerie, Poche | durable et en promotion à la fois - les deux marques sur une carte, coins opposés |
| `PAP-MOB-FAU-004` | Fauteuil de lecture Pigeonnier | 1290 €, le haut de la fourchette, avec largeur, hauteur et profondeur |
| `PAP-PAP-CRA-003` | Crayon graphite Vannerie | 1,20 €, le bas de la fourchette ; premier sur un tri par prix |
| `PAP-LIV-CLA-001` | Orgueil et Préjugés - édition intégrale | un livre : auteur, nombre de pages, année ; pas de règle de produits associés active (celle de l'étape 2.11 est livrée désactivée), donc la fiche affiche le repli des produits associés : les nouveautés |
| `PAP-PAP-CAH-001` | Cahier piqué Volute | dix filtres (le maximum, partagé par tous les cahiers scolaires) et trois couleurs |
| `PAP-PAP-CRO-002` | Carnet de croquis Estampe | en rupture de stock, donc "ajouter au panier" est désactivé |
| `PAP-PAP-PLU-001` | Stylo plume Encrier | pas de règle de vente croisée active à lui (celle de l'étape 2.12 est livrée désactivée), donc un panier qui ne contient que lui affiche le repli éco-responsable |

## Recherches à connaître

| Terme | Langue | Résultat mesuré | Ce que ça montre |
|---|---|---|---|
| `papier` | `papershop_fr` | 49 ; les cinq sections de suggestions remplies | le boost éco se déclenche ; recherches populaires : papier dessin, papier machine, papier aquarelle |
| `atelier` | `papershop_fr` | 25 : Écriture & papier 12, Livres 5, Mobilier 8 | trois gammes sur une même page ; les 25 viennent de la marque Lumen Atelier |
| `chêne` | `papershop_fr` | 23, tous du mobilier | marques Chêne & Fer 15, Boisclair 5 |
| `cahier` | `papershop_fr` | 8 | la popup propose Marque, Matière, Couleur, Réglure, Reliure |
| `cahir`, `stilo`, `crayom`, `ajenda` | `papershop_fr` | 39, 15, 15, 8 | fautes corrigées (`stilo` = `stylo`, `ajenda` = `agenda`) |
| `krayon`, `kaier`, `karnet`, `buro`, `chèze` | `papershop_fr` | 15, 35, 8, 30, 28 | correspondances phonétiques, scores faibles |
| `voyage` | `papershop_fr` | 8 | une correspondance dans le nom passe devant une dans la description |
| `édition` | `papershop_fr` | 69 | 1 produit en promotion dans les 8 premiers (6e), sur un chargement neuf, mesuré le 2026-11-27 |
| `siège`, `rentrée` | `papershop_fr` | 0, 0 | aucun thésaurus ne les couvre ; `chaise` 8, `fauteuil` 7 |
| `calepin` | `papershop_fr` | les 23 carnets, cahiers et blocs, comme `carnet` | synonyme `calepin` = `carnet`, qui profite aussi de l'expansion de `carnet` |
| `austen` | `papershop_fr` | 2 livres dans la colonne Produits de l'autocomplétion | trouvé par le nom de l'auteur ; plus de section Auteur, seule la marque est en autocomplétion |
| "furnish a home office" | `papershop_en` | 0 depuis la barre de recherche ; page vectorielle : un bureau, une chaise de bureau, une lampe de bureau | l'intention à travers une gamme |
| "aménager mon bureau" | `papershop_fr` | 0 depuis la barre de recherche ; page vectorielle : les bureaux, puis une lampe et une chaise de bureau | l'intention à travers une gamme |
| "organiser son planning" | `papershop_fr` | 0 depuis la barre de recherche ; page vectorielle : 8 agendas dans les 9 premiers | une intention, et la boutique dit "agenda" |
| "Füllfederhalter" | `papershop_de` | 0 depuis la barre de recherche ; page vectorielle : tous les stylos plume | la boutique dit "Füllhalter" |

## Recommandations dans la boutique

État de départ, avant les étapes 2.11-2.12 de la démo, mesuré en direct sur `papershop_fr` le
2026-12-08. Les liens ouvrent la boutique française (`papershop_fr`) ; les mêmes SKU donnent les
mêmes produits dans `papershop_en` et `papershop_de`. En français, les bandeaux s'appellent "Sur la
même étagère" (fiche produit) et "À glisser dans votre sac" (panier) ; en anglais "On the same
shelf" et "To slip into your bag".

La fiche produit affiche deux bandeaux. Le premier demande les produits associés et se rabat sur
la vente croisée, jusqu'à 6. Le second, "Nos plus belles pièces", demande la montée en gamme, jusqu'à
6. Le panier demande la vente croisée de ses produits, jusqu'à 8.

Chaque recommandation est une règle sur des catégories et des attributs, pas une liste de
produits. Il y en a 15 actives : des règles précises pour quelques catégories, et des règles de
repli, qui passent après elles et remplit les places qu'elles laissent. Deux autres sont livrées
désactivées, pour les étapes 2.11 et 2.12 de la démo.

- Produits associés : Suspense & imaginaire, et Fauteuils de lecture - même famille. Repli : les
  nouveautés, sur tous les produits.
- Ventes croisées : Livres vers Liseuses et Serre-livres ; Bureaux & tables vers Chaises de bureau
  et Lampes de bureau ; Cahiers & carnets vers Stylos bille & rollers et Crayons. Repli : les
  produits éco-responsables, pour les produits hors de ces trois catégories.
- Montées en gamme : Littérature classique à partir de 10 €, Stylos plume à partir de 44 € - la
  partie la plus chère du même rayon. Replis par univers, pour qu'un livre propose des livres et pas un bureau,
  chacun sur deux paliers de prix :
  - Écriture & papier : moins de 15 € vers 15 € et plus, 15 à 39 € vers 40 € et plus ;
  - Livres : moins de 15 € vers 15 € et plus, 15 à 29 € vers 30 € et plus ;
  - Mobilier : moins de 500 € vers 500 € et plus, 500 à 999 € vers 1 000 € et plus.

Les règles précises ont la priorité 10 et passent d'abord, les replis ont la priorité 100. Une
règle créée dans le back-office reçoit la priorité 0 et passe avant les deux. Chaque cible ne garde
que les produits en stock.

| Où | Ouvrir ou ajouter | Ce qui s'affiche | Pourquoi |
|---|---|---|---|
| Fiche produit | [Orgueil et Préjugés](https://demo.gally.dev/example/papershop_fr/product/PAP-LIV-CLA-001) (`PAP-LIV-CLA-001`) | produits associés, 6 nouveautés : Carnet de croquis Rémige, Calendrier Bruyère, Calendrier Clairière, Roller Colline, Crayon graphite Tourbière, Crayon graphite Genévrier. Montée en gamme, 6 : Les Misérables, De grandes espérances, Moby Dick, Faust, Notre-Dame de Paris, Contes de l'enfance et du foyer | les classiques n'ont pas de règle de produits associés active (celle de l'étape 2.11 est livrée désactivée), donc le repli s'affiche ; la règle de montée en gamme des classiques remplit 5 places, le repli Livres (15 € et plus) la dernière |
| Fiche produit | [Stylo plume Encrier](https://demo.gally.dev/example/papershop_fr/product/PAP-PAP-PLU-001) (`PAP-PAP-PLU-001`) | produits associés : les mêmes 6 nouveautés. Montée en gamme, 3 : Stylo plume Sillage, Vasque, Pigeonnier (les seuls stylos plume plus chers en stock) | la règle de montée en gamme des stylos plume (Marelle, 48 €, est en rupture) ; le repli Écriture & papier (40 € et plus) trouve les trois mêmes stylos |
| Fiche produit | [Fauteuil de lecture Pigeonnier](https://demo.gally.dev/example/papershop_fr/product/PAP-MOB-FAU-004) (`PAP-MOB-FAU-004`) | produits associés, 6 : Fauteuil de lecture Clairière, Bastide, Tourbière, Genévrier, Lucarne, Balluchon. Pas de bandeau de montée en gamme | la règle de produits associés des Fauteuils de lecture ; à 1 290 €, rien dans la boutique ne coûte plus cher |
| Panier | ajouter [Bureau Bastide](https://demo.gally.dev/example/papershop_fr/product/PAP-MOB-BUR-001) (`PAP-MOB-BUR-001`) | 8 chaises de bureau, de Vannerie à Grisaille | la règle de vente croisée de Bureaux & tables ; les chaises remplissent les 8 places avant les lampes |
| Panier | ajouter seulement Stylo plume Encrier | 8 cahiers éco-responsables : Cahier piqué Volute, Marelle, Guéret, et d'autres | pas de règle de vente croisée active pour les Stylos plume (celle de l'étape 2.12 est livrée désactivée), donc le repli éco remplit le bandeau |

- Les replis viennent dans l'ordre de l'index et sont les mêmes sur toutes les pages qu'ils
  couvrent : de quoi afficher quelque chose, pas une vraie recommandation. Ils seront remplacés
  quand le Recommender saura comparer avec "le même attribut que le produit affiché" ou suivre le
  comportement des acheteurs.
- Un panier remplit son bandeau avec son premier produit, dans l'ordre des SKU. Le repli éco laisse
  de côté les trois catégories qui ont une règle de vente croisée, pour ne pas chasser la leur, mais
  un panier dont le premier produit n'a pas de règle n'affiche que des produits éco : une
  Bibliothèque avec un Bureau Bastide affiche 8 cahiers éco, pas les chaises.
- Après l'étape 2.11 de la démo, la fiche d'un classique affiche les classiques associés à la place
  des nouveautés. Après l'étape 2.12, le panier du stylo affiche les sept encres, et un cahier éco
  à la huitième place.

## Merchandising configuré

- **Boosts**
  - "pap: eco products first in Sélection éco-responsable" - actif, +100, les trois vitrines. Remonte les produits durables sur
    les recherches contenant `papier` ou `paper`, et dans `cat_pap_54`.
  - "Demo pap 2.4: exclusives first" - inactif, +80, Exclusivité = vrai, sur toute recherche. Activé : `carnet`
    fait passer ses deux carnets exclusifs de la 4e et la 8e place aux deux premières, `stylo`
    fait passer Stylo plume Marelle de la 5e à la 1re.
  - "Demo pap 2.5: promotions first" - inactif, +100, `papershop_fr` seulement, Promotion (`sale`) = vrai, sur toute
    recherche. L'étape 2.5 de la démo l'active.
- **Thésaurus**
  - synonymes, un thésaurus par vitrine : `calepin` = `carnet` (fr), `planner` = `diary` (en), `füller` = `füllhalter` (de) ; `polar` = `policier` (fr), **désactivé** : l'étape 2.1 de la démo l'active
  - expansion `carnet` -> `cahier`, `bloc` (`papershop_fr` uniquement, dans un seul sens)
  - expansion `rentrée` -> `cahier`, `crayon`, `stylo`, `agenda` (`papershop_fr` uniquement),
    "Demo pap 2.2 fr: rentrée + cahier, crayon, ...", **désactivée** : l'étape 2.2 de la démo l'active
  - pour la démo anglaise, tous deux `papershop_en` uniquement et **désactivés** : synonyme
    `crime novel` = `detective novel`, "Demo pap 2.1 en: crime novel = detective novel" (étape 2.1 :
    0 résultat devient 5) ; expansion `school` -> `exercise book`, `pencil`, `pen`, `diary`,
    "Demo pap 2.2 en: school + exercise book, pencil, ..." (étape 2.2 : 0 résultat devient 46)
- **Catégorie construite par une règle (virtuelle)** - "Sélection éco-responsable" `cat_pap_54`,
  104 produits sur 250.
- **Recommandations** - 15 règles : 2 produits associés, 3 ventes croisées et 2 montées en gamme
  sur des catégories et le prix, plus 8 règles de repli (6 pour la montée en gamme : deux paliers
  de prix dans chaque univers). Chaque fiche produit affiche un bandeau de produits associés, et
  un bandeau de montée en gamme sauf pour les produits les plus chers de leur univers (40 € et plus
  en Écriture & papier, 30 € et plus en Livres, 1 000 € et plus en Mobilier). Deux autres sont livrées
  désactivées, priorité 0, `papershop_fr` seulement, pour les étapes 2.11 et 2.12 : "Demo pap 2.11: related within Littérature classique" et
  "Demo pap 2.12: cross-sell Stylos plume to Encres & recharges".
- **Attributs en autocomplétion** - `pap_brand` seul, pour que la section ajoutée à l'étape 2.9
  (Pays de fabrication) se voie. Les autres attributs restent des facettes.
- **Recherches populaires** - les fixtures contiennent 91 recherches `papershop_fr` sur 48 termes,
  aucune mal orthographiée. 15 sont sans résultat, `polar` en tête (7 sessions), puis `cartable`,
  `calculatrice`, `puzzle`, `carte cadeau`. Exemples : `rom` -> roman policier, romans ados ;
  `sey` -> seyès ; `hug` -> hugo.
- **Recherche vectorielle** - la page de recherche vectorielle propose des requêtes mesurées sur
  cette boutique. En anglais et en allemand, la dernière est un témoin que la recherche par mots
  gère bien. En français, les deux ("aménager mon bureau", "organiser son planning") donnent 0 par
  mots et des résultats justes en vectoriel ; le modèle est faible en français, et aucun
  autre candidat essayé ne tenait. "Use on no result" est désactivé. Activé, il sauve "siège de bureau", "meubler un
  bureau" et "histoire de détective", mais renvoie exactement 100 produits (la Valeur K) pour n'importe quelle
  phrase, même `zzqx` (mesuré le 2026-12-09).

## Lacunes connues

- La plage du filtre de prix est fausse sur toutes les pages : sur le catalogue entier elle
  s'arrête à 10 euros. Le tri par prix fonctionne.
- L'historique de recherche ne contient aucune faute d'orthographe. La tolérance aux fautes dans la
  recherche elle-même fonctionne, voir les fautes ci-dessus.
- Les 90 livres affichent "Langue du texte : Anglais", titres français compris.
- La popularité de chaque terme de recherche suggéré vaut 0.
- En allemand la requête témoin vectorielle "Märchen" renvoie aussi 0 depuis la barre de recherche.
- Les variantes restent légères : 51 produits en ont, mais rien ne se compare à la chaussure à 27
  variantes du catalogue Fashion.
- Les recommandations viennent dans un ordre fixe (celui de l'index), pas selon la popularité, et
  une règle ne peut pas se référer au produit affiché ("même couleur", "plus cher que celui-ci").
  Un panier remplit son bandeau avec son premier produit avant de passer au suivant.
- "Matières durables" est masqué sur la catégorie racine : seuls 160 produits sur 250 ont une
  valeur.
- Dans l'admin, le premier enregistrement du tri par défaut ou de la règle virtuelle d'une
  catégorie a renvoyé une erreur HTTP 500, deux fois ; le même enregistrement relancé a fonctionné.

## Sources et reproduction

Chiffres repris de l'ancien script de démo (date de mesure non notée). Ids de catégories,
facettes, recherches, boosts et recommandations mesurés en direct sur `papershop_fr` le
2026-11-02. Thésaurus et nombre de recommandations recomptés dans les fixtures
(`src/DataFixtures/02_papershop/`).

**Mesuré en direct le 2026-11-27**, sur un chargement neuf de cette branche :

- `édition` dans `papershop_fr` : 69 livres, 1 en promotion dans les 8 premiers (6e)
- synonymes : `calepin` et `carnet` 23 chacun dans `papershop_fr`, `planner` et `diary` 8 dans
  `papershop_en`, `füller` et `füllhalter` 8 dans `papershop_de`. La paire `calepin` a été posée
  par l'API pour correspondre à la fixture, pas chargée depuis elle

Ce catalogue a été généré, pas écrit à la main (skill `gally-sample-data`,
`references/authoring.md` §9). La version du générateur et la graine ne sont pas notées.

**Reproduire**

- Chargez-le avec `make fixtures_load catalogs=02_papershop`. La commande efface la base et demande
  confirmation. Ne lui envoyez pas `y` par un pipe sans `catalogs=` : le chargement est sauté sans
  message. Boosts, thésaurus, recommandations et recherche vectorielle demandent les bundles
  premium.
- Un chiffre est **attendu** (lu dans les fixtures de `src/DataFixtures/02_papershop/`) sauf si
  cette section le dit **mesuré** en direct, avec sa date.
- Mesurez sur un chargement neuf, ou après la section Remise à zéro du guide de démo. Ce que la démo
  active en direct (le thésaurus, le boost et les recommandations "Demo" désactivés, et les réglages
  nommés dans ses étapes) change les résultats de recherche.
