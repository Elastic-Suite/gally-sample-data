# Toolbox Bricolage - données du catalogue

> Fiche catalogue. Pour mener la démo, utilisez [`demo-toolbox.md`](demo-toolbox.md).

Une boutique de bricolage et de quincaillerie : 525 produits, une seule liste de prix en euros, un
seul catalogue derrière trois vitrines (`toolbox_fr`, `toolbox_en`, `toolbox_de`). Le français est
la langue de référence. La recherche vectorielle est la plus fiable en anglais (`toolbox_en`) ; en
français elle marche sur des phrases courtes, comme le montre l'étape 2.3 de la démo.

Les démos sont listées dans [README.md](README.md).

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
| Types de produits | simples uniquement ; 47 filtres, dont 6 spécifications triables |
| Attributs en autocomplétion | marque, matériau de l'outil, couleur de peinture |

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
| Univers 18V sans fil (18V cordless range) | `cat_tbx_85` | 45 | construite par une règle : sans fil, ou batterie 18V ; uniquement dans le menu principal |

## Produits à connaître

| SKU | Nom ou type | Pourquoi |
|---|---|---|
| `TBX-ELP-PV-001` | Perceuse-visseuse sans fil ForceMax 18V 50 Nm | un des 32 produits sans fil que le boost remonte ; a des règles de produits associés, de vente croisée et de montée en gamme |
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
2026-12-03. Les liens ouvrent la boutique française (`toolbox_fr`) ; les mêmes SKU donnent les
mêmes produits dans `toolbox_en` et `toolbox_de`. En français, les bandeaux s'appellent "Vous
aimerez aussi" (fiche produit) et "Complète bien votre panier" (panier) ; en anglais "You May Also
Like" et "Goes well with your cart".

La fiche produit demande les produits associés et se rabat sur la vente croisée, jusqu'à 6. Le
panier demande la vente croisée de chaque produit qu'il contient et fusionne les listes, jusqu'à 8.
La montée en gamme n'est jamais demandée.

Chaque règle relie un SKU source à une liste fixe de SKU. 247 produits sur 525 affichent un bandeau
sur leur fiche, 190 dans le panier.

| Où | Ouvrir ou ajouter | Ce qui s'affiche | Pourquoi |
|---|---|---|---|
| Fiche produit | [Perceuse-visseuse sans fil ForceMax 18V 50 Nm](https://demo.gally.dev/example/toolbox_fr/product/TBX-ELP-PV-001) (`TBX-ELP-PV-001`) | produits associés, 3 autres perceuses : ForceMax 18V Brushless 82 Nm, ForceMax 12V 30 Nm, TurboTec 18V 55 Nm | règle de produits associés de `TBX-ELP-PV-001` ; sa vente croisée attend le panier |
| Fiche produit, repli | [Perceuse à percussion filaire 1010W mandrin 16 mm Pro](https://demo.gally.dev/example/toolbox_fr/product/TBX-ELP-PV-010) (`TBX-ELP-PV-010`) | vente croisée, 4 : Coffret 25 forets HSS métal 1-13 mm, Foret étagé HSS 4-32 mm, Lunettes de protection teintées solaires BricoSafe, Casque antibruit électronique 24 dB BricoSafe | aucune règle de produits associés, donc la fiche se rabat sur la vente croisée de `TBX-ELP-PV-010` |
| Panier | ajouter la perceuse `TBX-ELP-PV-001` | vente croisée, 6 : Batterie ForceMax 18V 2.0 Ah, Batterie ForceMax 18V 4.0 Ah, Chargeur ForceMax 12V standard, Coffret 19 forets HSS métal 1-10 mm, Coffret 7 forets béton SDS+ 5-12 mm, des lunettes de protection | règle de vente croisée de `TBX-ELP-PV-001` |
| Panier, deux produits | ajouter la perceuse et la perceuse à percussion `TBX-ELP-PV-010` | 8 : les 6 de la perceuse, puis Coffret 25 forets HSS métal 1-13 mm et Foret étagé HSS 4-32 mm | les deux règles de vente croisée, fusionnées et coupées à 8 : les 2 derniers de la perceuse à percussion tombent |

- **Aucune recommandation :** [Mètre ruban 5 m](https://demo.gally.dev/example/toolbox_fr/product/TBX-OAM-ME-001) (`TBX-OAM-ME-001`) n'a aucune règle, donc ni sa fiche ni un panier qui le contient
  n'affichent de bandeau. C'est le "avant" de l'étape 2.11 de la démo.
- **Montée en gamme :** affichée nulle part - la boutique ne la demande jamais. Les 67 règles
  existent (la perceuse `TBX-ELP-PV-001` en a 2 : ses versions en kit avec batteries) mais ne se
  voient que dans le back-office. Cinq produits n'ont qu'une règle de montée en gamme et n'affichent
  rien, comme la prise connectée `TBX-ELE-DM-001`.

## Merchandising configuré

- **Boosts**
  - "Sans fil d'abord" - actif, +100, les trois vitrines. Remonte les produits Sans fil = oui sur
    les recherches contenant `perceuse` ou `drill`, et dans la catégorie `cat_tbx_85`.
  - "Brushless en tête" - inactif, +80, type de moteur = brushless, sur toute recherche. Livré
    désactivé pour être activé depuis l'admin.
- **Thésaurus**
  - synonymes, un thésaurus par vitrine : `disqueuse` = `meuleuse` (fr), `spanner` = `wrench` (en), `flex` = `winkelschleifer` (de)
  - expansion `visseuse` -> `perceuse`, `tournevis` (`toolbox_fr` uniquement, dans un seul sens)
- **Catégorie construite par une règle (virtuelle)** - "Univers 18V sans fil" `cat_tbx_85`, 45
  produits : outils sans fil et batteries 18V.
- **Recommandations** - 154 produits associés, 190 ventes croisées, 67 montées en gamme, toutes des
  règles posées à la main. Le storefront affiche les produits associés ("You May Also Like" sur la
  fiche produit) et la vente croisée (panier), pas la montée en gamme.
  - `TBX-ELP-PV-001` : associés = trois autres perceuses ; vente croisée = deux batteries ForceMax,
    un chargeur, deux coffrets de forets, des lunettes de sécurité ; montée en gamme = la même
    perceuse en kit avec deux batteries 4Ah, et le kit brushless 82 Nm.
- **Attributs en autocomplétion** - `tbx_brand`, `tbx_tool_material`, `tbx_paint_color`.
- **Recherche vectorielle** - la page de recherche vectorielle propose des requêtes mesurées sur
  cette boutique : les premières renvoient 0 depuis la barre de recherche, la dernière est un
  témoin que la recherche par mots gère bien.

## Lacunes connues

- "Univers 18V sans fil" n'apparaît pas dans le filtre de catégorie de "Toolbox Bricolage".
- Aucun produit n'a de variantes, donc pas de sélecteur de taille ou de couleur.
- L'électroportatif n'a aucune valeur de puissance ; le trier par puissance n'a pas d'effet.
- Le modèle vectoriel est pensé d'abord pour l'anglais. En français, les phrases courtes marchent :
  `gants jardinage` ramène d'abord des gants, `lunettes soudure` des lunettes de protection (mesuré
  le 2026-11-27). Les phrases longues en français ou en allemand n'ont pas été mesurées : restez sur
  des phrases courtes.
- Certains SKU portent un nom de produit différent selon la langue, avec le même prix, le même stock
  et la même catégorie : `TBX-ELP-SE-008` est "Scie à onglet 216 mm 1500W" en français et "Cordless
  reciprocating saw 18V body only ForceMax" en anglais ; `TBX-OAM-TV-005` est un jeu de 7 tournevis
  isolés en français et un seul tournevis court en anglais.
- Les recommandations sont des règles, pas un apprentissage sur les données de tracking. Un produit
  sans règle n'affiche aucun bandeau. Les 67 règles de montée en gamme ne sont affichées nulle part.

## Sources et reproduction

Chiffres repris de l'ancien script de démo (date de mesure non notée). Nombre de produits par
catégorie, boosts, thésaurus et nombre de recommandations recomptés dans les fixtures
(`src/DataFixtures/00_toolbox/`) le 2026-11-02.

**Mesuré en direct le 2026-11-27**, sur un chargement neuf de cette branche :

- synonymes : `disqueuse` et `meuleuse` 12 chacun dans `toolbox_fr`, `spanner` et `wrench` 10 dans
  `toolbox_en`, `flex` et `winkelschleifer` 17 dans `toolbox_de`
- recherche vectorielle dans `toolbox_fr` : `gants jardinage`, `lunettes bricolage`, `lunettes
  soudure` renvoient 0, puis des gants ou des lunettes de protection en tête une fois "Utiliser
  si aucun résultat" activé (étape 2.3 de la démo)

**Reproduire**

- Chargez-le avec `make fixtures_load catalogs=00_toolbox`. La commande efface la base et demande
  confirmation. Ne lui envoyez pas `y` par un pipe sans `catalogs=` : le chargement est sauté sans
  message. Boosts, thésaurus, recommandations et recherche vectorielle demandent les bundles
  premium.
- Un chiffre est **attendu** (lu dans les fixtures de `src/DataFixtures/00_toolbox/`) sauf si cette
  section le dit **mesuré** en direct, avec sa date.
- Mesurez sur un chargement neuf, ou après la section Remise à zéro du guide de démo. Ce que la démo
  crée en direct (thésaurus, boosts et réglages nommés dans ses étapes) n'est pas dans les données
  commitées, et change les résultats de recherche.
