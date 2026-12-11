# Bricolage - données du catalogue

> Fiche catalogue. Pour mener la démo, utilisez [`demo-toolbox.md`](demo-toolbox.md).

Une boutique de bricolage et de quincaillerie : 525 produits, une seule liste de prix en euros, un
seul catalogue derrière trois vitrines (`toolbox_fr`, `toolbox_en`, `toolbox_de`). Le français est
la langue de référence. La recherche vectorielle est la plus fiable en anglais (`toolbox_en`) ; en
français elle marche sur des phrases courtes, comme le montre l'étape 2.3 de la démo.

Les démos sont listées dans [README.md](README.md). La démo anglaise se déroule sur la vitrine
anglaise (`toolbox_en`), avec des mots de recherche anglais ; la démo française sur `toolbox_fr`.

## En un coup d'œil

| Élément | Dans cette boutique |
|---|---|
| Produits | 525, tous vendus à l'unité - pas de variantes |
| Rayons | 11 : outillage à main, électroportatif, batteries et chargeurs, accessoires, peinture, plomberie, électricité, quincaillerie, jardin, sécurité, machines d'atelier |
| Langues | français `toolbox_fr`, anglais `toolbox_en`, allemand `toolbox_de` |
| Catégories | 85, trois niveaux, une construite par une règle |
| Prix | de 3,90 € à 699,90 € |
| Rupture de stock | 11 produits |
| En promotion | 38 produits |
| Articles | 15 |
| Types de produits | simples uniquement ; 48 filtres, dont 6 spécifications triables |
| Attributs en autocomplétion | marque seule |

## Catégories

Nombre de produits tiré des fixtures (`toolbox_fr`), sauf pour la catégorie construite par une
règle.

| Catégorie | Id | Produits | Particularité |
|---|---|---|---|
| Outillage électroportatif (Power Tools) | `cat_tbx_10` | 61 | filtres les plus denses : Sans fil, Tension, Type de moteur, Vitesses, Marque ; aucune valeur de puissance, donc le tri par puissance n'a pas d'effet |
| Perceuses & Visseuses (Drills & Drivers) | `cat_tbx_11` | 10 | perceuses ; les modèles sans fil arrivent en tête sur une recherche `perceuse` |
| Batteries & Chargeurs (Batteries & Chargers) | `cat_tbx_19` | 25 | batteries 12V, 18V, 36V et chargeurs |
| Protection des yeux (Eye Protection) | `cat_tbx_69` | 5 | fait partie de Sécurité & EPI (Safety & PPE, 35 produits) |
| Machines d'atelier (Workshop Machines) | `cat_tbx_76` | 49 | le tri par "Puissance (W)" fonctionne ici, la plus petite machine d'abord |
| Rénover sa salle de bain (Bathroom makeover) | `cat_tbx_85` | 38 | construite par une règle sur l'attribut Projet : tous les produits pour une salle de bain, de 7 univers ; uniquement dans le menu principal |

## Produits à connaître

| SKU | Nom ou type | Pourquoi |
|---|---|---|
| `TBX-ELP-PV-001` | Perceuse-visseuse sans fil ForceMax 18V 50 Nm | un des 31 produits sans fil que le boost remonte ; a des règles de produits associés, de vente croisée et de montée en gamme |
| `TBX-MAT-TM-002` | Fraiseuse d'établi AtelierPro | 699,90 €, le haut de la fourchette de prix |
| `TBX-PEI-BA-003` | Ruban de masquage peintre bleu | 3,90 €, le bas de la fourchette de prix |
| `TBX-ELP-SE-008` | Scie à onglet 216 mm 1500W | en rupture de stock, donc "ajouter au panier" est désactivé |
| `TBX-OAM-TV-005` | Jeu de 7 tournevis isolés 1000V | en promotion, 34,90 € au lieu de 39,90 € |

## Recherches à connaître

| Terme | Langue | Résultat mesuré | Ce que ça montre |
|---|---|---|---|
| `perceuse` | `toolbox_fr` | les cinq sections de suggestions : recherches populaires, marque, produits, catégorie, articles | le boost sans fil se déclenche ; l'article "Bien choisir sa perceuse-visseuse" est suggéré |
| `ponceuse` | `toolbox_fr` | ordre de pertinence simple | pas de boost sur ce terme |
| `disqueuse` | `toolbox_fr` | les meuleuses | synonyme `disqueuse` = `meuleuse` |
| `Bohrschruber` | `toolbox_de` | les bons produits | faute d'orthographe corrigée |
| `sandre` | `toolbox_en` | les bons produits | faute de frappe pour "sander", tirée de vrais journaux de recherche, corrigée |
| `forcemax` | `toolbox_fr` | trois sections de suggestions, la marque et ses produits | un nom de marque |
| "protect my eyes while drilling" | `toolbox_en` | 0 depuis la barre de recherche ; la page vectorielle renvoie des lunettes-masque, une visière, des lunettes de sécurité | aucun texte produit ne contient "eyes" ni tous les mots |

## Recommandations dans la boutique

État de départ, avant les étapes 2.11-2.12 de la démo, mesuré en direct sur `toolbox_fr` le
2026-12-09. Les liens ouvrent la boutique française (`toolbox_fr`) ; les mêmes SKU donnent les
mêmes produits dans `toolbox_en` et `toolbox_de`. Les bandeaux s'appellent :

| Bandeau | Français | Anglais |
|---|---|---|
| Fiche produit, produits associés | Dans le même rayon | In the same aisle |
| Fiche produit, montée en gamme | Pour les bricoleurs les plus exigeants | For the most demanding DIYers |
| Panier | N'oubliez pas | Don't forget |

La fiche produit demande les produits associés et se rabat sur la vente croisée, jusqu'à 6, puis
la montée en gamme, jusqu'à 6, dans un second bandeau. Le panier demande la vente croisée de
chaque produit qu'il contient et fusionne les listes, jusqu'à 8.

Les règles portent sur les catégories et le prix, pas sur des listes de produits : un produit
ajouté plus tard est couvert aussi.

- **Produits associés :** la même famille d'abord, pour 20 familles d'outillage à main,
  d'électroportatif et d'accessoires : toutes sauf la mesure. Puis le même univers (Outillage à main, Peinture...).
- **Vente croisée :** 13 associations entre familles, comme les perceuses vers les batteries, les
  chargeurs, les forets et les lunettes de protection.
- **Montée en gamme :** le même univers, en deux paliers de prix. Les produits les plus chers d'un
  univers n'ont pas de montée en gamme.

Les cibles ne gardent que les produits en stock, dans un ordre fixe. Les 525 produits affichent un
bandeau sur leur fiche, 447 une montée en gamme, et 227 un bandeau dans le panier.

| Où | Ouvrir ou ajouter | Ce qui s'affiche | Pourquoi |
|---|---|---|---|
| Fiche produit | [Perceuse-visseuse sans fil ForceMax 18V 50 Nm](https://demo.gally.dev/example/toolbox_fr/product/TBX-ELP-PV-001) (`TBX-ELP-PV-001`) | produits associés, 6 perceuses : la même en kit 2x4Ah, ForceMax 18V Brushless 82 Nm et son kit, ForceMax 12V 30 Nm, TurboTec 18V 55 Nm et son kit. Montée en gamme, 6 : le kit 50 Nm, la Brushless 82 Nm et son kit, le kit TurboTec, une visseuse à chocs 350 Nm, une clé à chocs 400 Nm | règle de famille Perceuses & Visseuses ; montée en gamme de l'électroportatif à partir de 110 € |
| Fiche produit, repli sur l'univers | [Mètre ruban 5 m](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`) | produits associés, 6 tournevis, de Jeu de 6 tournevis plat et cruciforme à Tournevis dynamométrique réglable 1-5 Nm. Montée en gamme, 6 : deux jeux de tournevis, un porte-embouts, deux jeux de clés, une clé à molette | la mesure n'a pas de règle de famille, donc la règle de l'outillage à main remplit le bandeau. C'est le "avant" de l'étape 2.11 de la démo |
| Panier | ajouter la perceuse `TBX-ELP-PV-001` | vente croisée, 8 batteries : ForceMax 18V 2.0, 4.0, 5.0 et 8.0 Ah, TurboTec 18V 2.0, 4.0, 5.0 et 6.0 Ah | association des perceuses. Les batteries viennent en premier dans son ordre fixe et prennent les 8 places : forets et lunettes ne s'affichent pas |
| Panier, deux produits | ajouter la perceuse et la perceuse à percussion `TBX-ELP-PV-010` | les mêmes 8 batteries | les deux sont des perceuses : une seule association, fusionnée sans doublon |

- **Pas de bandeau dans le panier :** l'outillage à main n'a pas de vente croisée. Un panier qui ne
  contient qu'[un tournevis](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-TV-001)
  (`TBX-OAM-TV-001`) ou le mètre ruban n'affiche aucun bandeau. Le tournevis est le "avant" de
  l'étape 2.12 de la démo.
- **Pas de montée en gamme :** [Peinture murale mat blanc 10 L PeintExpress](https://demo.gally.dev/example/toolbox_fr/product/TBX-PEI-PM-001)
  (`TBX-PEI-PM-001`), 49,90 €, est au-dessus du palier haut de la peinture (40 €) : elle n'affiche
  que les produits associés.
- **Le même produit dans deux bandeaux :** les produits associés et la montée en gamme de la
  perceuse ont quatre produits en commun. Une règle ne peut pas écarter ce qu'un autre bandeau
  affiche déjà.

## Merchandising configuré

- **Boosts**
  - "tbx: cordless first in Power tools" - actif, +100, les trois vitrines. Remonte les produits Sans fil = oui sur
    les recherches contenant `perceuse` ou `drill`, et dans la catégorie Outillage électroportatif `cat_tbx_10`.
  - "Demo tbx 2.4: brushless first" - inactif, +80, type de moteur = brushless, sur toute recherche. Livré
    désactivé pour être activé depuis l'admin.
  - "Demo tbx 2.5: promotions first" - inactif, +100, Promotion = oui, sur toute
    recherche, les trois vitrines. Livré désactivé pour l'étape 2.5 de la démo.
- **Thésaurus**
  - synonymes, un thésaurus par vitrine : `disqueuse` = `meuleuse` (fr), `spanner` = `wrench` (en), `flex` = `winkelschleifer` (de)
  - expansion `visseuse` -> `perceuse`, `tournevis` (`toolbox_fr` uniquement, dans un seul sens)
  - livrés désactivés pour les étapes 2.1 et 2.2 de la démo, `toolbox_fr` uniquement : le synonyme
    `clé anglaise` = `clé à molette` et l'expansion `printemps` vers `tondeuse`, `taille-haie`,
    `arrosage`, `sécateur`, `terreau`. Leurs noms commencent par "Demo tbx 2.1 fr" et "Demo tbx 2.2 fr".
  - livrés désactivés pour la démo anglaise, étapes 2.1 et 2.2, `toolbox_en` uniquement : "Demo tbx
    2.1 en: faucet = tap" et "Demo tbx 2.2 en: lawn care + lawnmower, hedge trimmer, ...", qui
    étend `lawn care` à `lawnmower`, `hedge trimmer`, `sprinkler`, `secateurs`, `compost`.
- **Catégorie construite par une règle (virtuelle)** - "Rénover sa salle de bain" `cat_tbx_85`, 38
  produits. Règle : Projet contient Salle de bain. Elle rassemble robinetterie, mastics, peinture
  pour pièces humides, trépans carrelage, éclairage étanche, fixations et gants, de 7 univers que
  l'arbre des catégories sépare.
  - Projet (`tbx_project`) est un filtre à choix multiples posé sur 268 produits : Salle de bain,
    Repeindre une pièce, Jardin & terrasse, Électricité, Premier logement, Atelier bois. Un produit
    peut servir plusieurs projets.
- **Recommandations** - 66 règles sur les catégories et le prix, pour les trois vitrines. Le
  storefront affiche les trois sortes.
  - produits associés : 20 règles de famille, priorité 10, puis 11 règles d'univers, priorité 100
  - vente croisée : 13 associations entre familles
  - montée en gamme : 22 règles, deux paliers de prix par univers
  - deux règles de plus, livrées désactivées pour la démo, les trois vitrines, priorité 0 :
    "Demo tbx 2.11" (produits associés, Mesure & Traçage vers Mesure & Traçage) et "Demo tbx 2.12" (vente
    croisée, Tournevis vers Embouts de vissage). Les 66 ci-dessus sont les règles actives.
- **Attributs en autocomplétion** - `tbx_brand` seul, pour que la section ajoutée à l'étape 2.9
  (Tension) se voie. Les autres attributs restent des facettes.
- **Recherche vectorielle** - la page de recherche vectorielle propose des requêtes mesurées sur
  cette boutique : les premières renvoient 0 depuis la barre de recherche, la dernière est un
  témoin que la recherche par mots gère bien.

## Lacunes connues

- "Rénover sa salle de bain" n'apparaît pas dans le filtre de catégorie de la catégorie de tête, "Bricolage".
- Aucun produit n'a de variantes, donc pas de sélecteur de taille ou de couleur.
- L'électroportatif n'a aucune valeur de puissance ; le trier par puissance n'a pas d'effet.
- Le modèle vectoriel est pensé d'abord pour l'anglais. En français, les phrases courtes marchent :
  `outillage jardin` ramène d'abord des outils de jardin, `anti-bruit` les casques antibruit
  (mesuré le 2026-12-11). Les phrases longues en français ou en allemand n'ont pas été mesurées : restez sur
  des phrases courtes.
- Certains SKU portent un nom de produit différent selon la langue, avec le même prix, le même stock
  et la même catégorie : `TBX-ELP-SE-008` est "Scie à onglet 216 mm 1500W" en français et "Cordless
  reciprocating saw 18V body only ForceMax" en anglais ; `TBX-OAM-TV-005` est un jeu de 7 tournevis
  isolés en français et un seul tournevis court en anglais.
- Les recommandations sont des règles sur les catégories et le prix, pas un apprentissage sur les
  données de tracking. Elles viennent dans un ordre fixe : un outil de mesure affiche six
  tournevis, et le panier de la perceuse n'affiche que des batteries. Une règle ne peut pas dire
  "la même marque" ni "plus cher que ce produit".

## Sources et reproduction

Chiffres repris de l'ancien script de démo (date de mesure non notée). Nombre de produits par
catégorie, boosts et thésaurus recomptés dans les fixtures (`src/DataFixtures/00_toolbox/`) le
2026-11-02 ; nombre de recommandations et couverture le 2026-12-09.

**Mesuré en direct le 2026-11-27**, sur un chargement neuf de cette branche :

- synonymes : `disqueuse` et `meuleuse` 12 chacun dans `toolbox_fr`, `spanner` et `wrench` 10 dans
  `toolbox_en`, `flex` et `winkelschleifer` 17 dans `toolbox_de`
- recherche vectorielle dans `toolbox_fr` : `outillage jardin`, `matériel électricien`,
  `anti-bruit` renvoient 0, puis des outils de jardin, du matériel électrique ou des casques
  antibruit en tête une fois "Utiliser si aucun résultat" activé (étape 2.3 de la démo)

**Reproduire**

- Chargez-le avec `make fixtures_load catalogs=00_toolbox`. La commande efface la base et demande
  confirmation. Ne lui envoyez pas `y` par un pipe sans `catalogs=` : le chargement est sauté sans
  message. Boosts, thésaurus, recommandations et recherche vectorielle demandent les bundles
  premium.
- Un chiffre est **attendu** (lu dans les fixtures de `src/DataFixtures/00_toolbox/`) sauf si cette
  section le dit **mesuré** en direct, avec sa date.
- Mesurez sur un chargement neuf, ou après la section Remise à zéro du guide de démo. Ce que la démo
  change en direct (les éléments "Demo" qu'elle active et les réglages nommés dans ses étapes) n'est
  pas dans l'état commité, et change les résultats de recherche.
