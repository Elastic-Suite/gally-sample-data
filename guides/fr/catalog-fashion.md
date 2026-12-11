# Mode - données du catalogue

> Fiche catalogue. Pour mener la démo, utilisez [`demo-fashion.md`](demo-fashion.md).

Une boutique de prêt-à-porter : 433 produits, presque tous vendus en plusieurs couleurs et tailles,
une seule liste de prix en euros, un seul catalogue derrière trois vitrines (`fashion_fr`,
`fashion_en`, `fashion_de`). Le français est la langue de référence et marche pour la recherche et
les suggestions. La recherche vectorielle marche mieux en anglais :
le modèle est d'abord anglais. En français, garder des phrases courtes, comme l'étape 2.3 de la démo.

Les démos sont listées dans [README.md](README.md).

## En un coup d'œil

| Élément | Dans cette boutique |
|---|---|
| Produits | 433, dont 409 vendus en plusieurs couleurs ou tailles |
| Rayons | 6 : Femme 201, Homme 55, Chaussures 50, Sacs & Maroquinerie 35, Accessoires & Bijoux 52, Sport & Performance 40 |
| Langues | français `fashion_fr`, anglais `fashion_en`, allemand `fashion_de` |
| Catégories | 63, quatre niveaux, le maximum, comme papershop et Luma |
| Prix | de 12,90 € à 349,90 € |
| Rupture de stock | 20 produits, répartis dans tous les rayons |
| En promotion | 72 produits, chacun avec son ancien prix barré |
| Articles | 15, trouvés par la même barre de recherche que les produits |
| Types de produits | produit le plus large : 27 combinaisons de couleur et de taille, sur chacune de 50 chaussures |
| Attributs en autocomplétion | marque seule |

## Catégories

Nombre de produits tiré des fixtures ; facettes mesurées en direct sur `fashion_en`.

| Catégorie | Id | Produits | Particularité |
|---|---|---|---|
| racine | `cat_fsh_1` | 433 | facettes : Category, Price, Availability, New, On sale, Colour, Brand |
| Robes & Combinaisons (Dresses & Jumpsuits) | `cat_fsh_16` | 40 | ajoute Clothing size, Dress length, Occasion, Dress fabric, Backless, Dress colour ; le boost promotions s'applique ici |
| Robes de soirée (Evening Dresses) | `cat_fsh_20` | 8 | correspond à l'article "Choisir sa robe de soirée" |
| Chaussures (Shoes) | `cat_fsh_44` | 50 | ajoute Shoe size, Heel height, Shoe material, Sole type, Vegan |
| Baskets & Sneakers (Trainers & Sneakers) | `cat_fsh_45` | 8 | contient la basket à 27 variantes |
| Accessoires & Bijoux (Accessories & Jewelry) | `cat_fsh_54` | 52 | pas de facette Colour, seulement Brand |

## Produits à connaître

| SKU | Nom | Pourquoi |
|---|---|---|
| `FSH-CHA-BA-001` | Basket minimaliste en cuir blanc Essential | 27 combinaisons de couleur et de taille sur une seule carte, comme 49 autres chaussures |
| `FSH-FRO-RC-001` | Robe courte en lin lavé Riviera | huit filtres, le maximum - 40 robes sont à égalité |
| `FSH-MAN-BC-001` | Perfecto en cuir d'agneau Rebel | 349,90 €, le haut de la fourchette |
| `FSH-LIN-CS-002` | String en microfibre Seconde Peau | 12,90 €, le bas de la fourchette |
| `FSH-FTP-BL-001` | Blouse en soie col lavallière Éléonore | associés : 6 autres hauts femme ; dans le panier : 8 bas ; pas de montée en gamme, à 89,90 € elle est au-dessus du palier haut des hauts femme |
| `FSH-FTP-BL-002` | Top fluide imprimé floral Printemps | en promotion, 39,90 € au lieu de 49,90 € barré |
| `FSH-FTP-BL-003` | Blouse à volants col montant Victoire | en rupture de stock, donc "ajouter au panier" est désactivé |
| `FSH-FTP-TS-001` | T-shirt col rond basique coton bio | règles de produits associés et de vente croisée, comme la blouse |

## Recherches à connaître

| Terme | Langue | Résultat mesuré | Ce que ça montre |
|---|---|---|---|
| `lin` | `fashion_fr` | six des sept sections de suggestions, toutes sauf les recherches populaires | le panneau de suggestions le plus riche |
| `robe` | `fashion_fr` | les 6 premiers tous en promotion | le boost promotions se déclenche ; 8 suggestions de recherches populaires |
| `jupe` | `fashion_fr` | ordre de pertinence simple | pas de boost sur ce terme |
| `chandail` | `fashion_fr` | les pulls | synonyme `chandail` = `pull` |
| `dress` | `fashion_en` | les 6 premiers tous en promotion ; 9 suggestions de recherches populaires | boost ; la popup propose Colour et Brand |
| `bracellet`, `dres`, `neckless`, `Ohringe` | fr, en, en, de | les bons produits | fautes d'orthographe corrigées |
| `robe de soirée` | `fashion_fr` | 10 produits et 2 articles | contenu éditorial et produits dans une même recherche |
| `leather` | `fashion_en` | 100, dont 22 LuxeLine | la requête où le boost LuxeLine inactif se voit quand on l'active |
| "something to wear to the beach" | `fashion_en` | 0 depuis la barre de recherche ; page vectorielle : un poncho de plage, un short de bain | recherche par sens |
| "tenue de soirée" | `fashion_fr` | 0 depuis la barre de recherche ; page vectorielle : deux robes du soir dans les quatre premiers | les phrases courtes en français marchent |

## Recommandations dans la boutique

État de départ, avant les étapes 2.11-2.12 de la démo, mesuré en direct sur `fashion_fr` le
2026-12-09. Les liens ouvrent la boutique française (`fashion_fr`) ; les mêmes SKU donnent les
mêmes produits, traduits, dans `fashion_en` et `fashion_de`. Les bandeaux s'appellent :

| Bandeau | Français | Anglais |
|---|---|---|
| Fiche produit, produits associés | Dans le même esprit | In the same spirit |
| Fiche produit, montée en gamme | Pièces d'exception | Statement pieces |
| Panier | Pour compléter la tenue | Complete the look |

La fiche produit demande les produits associés et se rabat sur la vente croisée, jusqu'à 6, puis
la montée en gamme, jusqu'à 6, dans un second bandeau. Le panier demande la vente croisée de
chaque produit qu'il contient et fusionne les listes, jusqu'à 8.

Les règles portent sur les catégories et le prix, pas sur des listes de produits : un produit
ajouté plus tard est couvert aussi. Elles portent sur les rayons (Femme > Hauts, Homme > Bas,
Chaussures...), qui séparent les vêtements femme et homme :

- **Produits associés :** la même famille d'abord, pour 8 familles de sacs et d'accessoires, là où
  un rayon mélange des produits qui ne se remplacent pas. Puis le même rayon.
- **Vente croisée :** 13 associations de tenue, comme les hauts femme vers les bas, les ceintures
  et les sacs, ou les robes vers les escarpins, les sandales, les sacs et les bijoux.
- **Montée en gamme :** le même rayon, en deux paliers de prix. Les produits les plus chers d'un
  rayon n'ont pas de montée en gamme.

Les cibles ne gardent que les produits en stock, dans un ordre fixe. Les 433 produits affichent un
bandeau sur leur fiche, 344 une montée en gamme, et 343 un bandeau dans le panier.

| Où | Ouvrir ou ajouter | Ce qui s'affiche | Pourquoi |
|---|---|---|---|
| Fiche produit | [Blouse en soie col lavallière Éléonore](https://demo.gally.dev/example/fashion_fr/product/FSH-FTP-BL-001) (`FSH-FTP-BL-001`) | produits associés, 6 hauts : Top fluide imprimé floral Printemps, Top cache-cœur en jersey Milano, Top à épaules dénudées Capri, Blouse satinée Lumière col V, Top péplum en crêpe Alma, Blouse en lin lavé Côte d'Azur. Pas de montée en gamme | règle du rayon Femme > Hauts. À 89,90 €, la blouse est au-dessus du palier haut du rayon (70 €) |
| Fiche produit, avec montée en gamme | [T-shirt col V coton pima](https://demo.gally.dev/example/fashion_fr/product/FSH-FTP-TS-002) (`FSH-FTP-TS-002`) | produits associés, 6 hauts, à commencer par la blouse Éléonore. Montée en gamme, 6 : la blouse Éléonore, Blouse satinée Lumière col V, Blouse en lin lavé Côte d'Azur, Top asymétrique drapé Soir, Chemisier en popeline blanche classique Hélène, Chemisier oversize en coton rayé Marin | règle du rayon ; montée en gamme des hauts femme à partir de 50 € |
| Fiche produit, repli sur le rayon | [Collant opaque 80 deniers Everyday](https://demo.gally.dev/example/fashion_fr/product/FSH-LIN-CC-001) (`FSH-LIN-CC-001`) | produits associés, 6 soutiens-gorge, de Soutien-gorge triangle en dentelle florale Poème à Soutien-gorge bustier en dentelle Couture. Montée en gamme, 6 : deux soutiens-gorge et quatre pièces de nuit | les collants n'ont pas de règle à eux, donc la règle Lingerie & Homewear remplit le bandeau. C'est le "avant" de l'étape 2.11 de la démo |
| Panier | ajouter la blouse `FSH-FTP-BL-001` | vente croisée, 8 bas : Pantalon cigarette 7/8 en crêpe Bureau, Pantalon palazzo fluide Liberté, Pantalon cargo large poches latérales Scout, Pantalon habillé à pinces Tailleur, Jogging en molleton premium Détente, Pantalon flare taille haute années 70 Retro, Pantalon en cuir vegan Rebel, Jean skinny taille haute Power Stretch | association des hauts femme. Les bas viennent en premier dans son ordre fixe et prennent les 8 places : ceintures et sacs ne s'affichent pas |

- **Pas de bandeau dans le panier :** les capes et ponchos n'ont pas de vente croisée active :
  leur règle de démo est livrée désactivée. Un panier qui
  ne contient que [Cape en laine mélangée Élégance](https://demo.gally.dev/example/fashion_fr/product/FSH-MAN-CP-001)
  (`FSH-MAN-CP-001`) n'affiche aucun bandeau. C'est le "avant" de l'étape 2.12 de la démo.
- **Le même produit dans deux bandeaux :** les produits associés et la montée en gamme du T-shirt
  ont la blouse Éléonore en commun. Une règle ne peut pas écarter ce qu'un autre bandeau affiche
  déjà.

## Merchandising configuré

- **Boosts**
  - "fsh: sale items first in Dresses & Jumpsuits" - actif, +100, les trois vitrines. Remonte les produits en promotion sur
    les recherches contenant `robe` ou `dress`, et dans `cat_fsh_16`. Désactivé, `dress` donne un
    ordre plat et mélangé.
  - "Demo fsh 2.4: leather first" - inactif, +80, Cuir (`fsh_is_leather`) = vrai (82 produits sur
    433), sur toute recherche. Activé : les cinq pochettes en cuir prennent le top 5 de `pochette` ;
    `sac` bouge à peine, car presque tous les sacs sont déjà en cuir.
  - "Demo fsh 2.5: new products first" - inactif, +100, Nouveauté = vrai,
    les trois vitrines, sur toute recherche. Livré désactivé pour l'étape 2.5 de la démo.
- **Thésaurus**
  - synonymes, un thésaurus par vitrine : `chandail` = `pull` (fr), `sweater` = `jumper` (en), `portemonnaie` = `geldbörse` (de)
  - expansion `veste` -> `manteau`, `trench` (`fashion_fr` uniquement, dans un seul sens)
  - désactivés, pour les étapes 2.1 et 2.2 de la démo (`fashion_fr` uniquement) : "Demo fsh 2.1 fr:
    stiletto = talon aiguille", et l'expansion "Demo fsh 2.2 fr: réveillon + soirée, sequins, ..." (aussi
    paillettes, fourreau, taffetas)
  - désactivés, pour les étapes 2.1 et 2.2 de la démo en anglais (`fashion_en` uniquement) : "Demo
    fsh 2.1 en: pantyhose = tights", et l'expansion "Demo fsh 2.2 en: nye + evening, sequin, ..."
    (aussi taffeta). Le guide de démo en anglais tourne sur `fashion_en`, avec des mots anglais.
- **Catégories construites par une règle (virtuelles)** - aucune.
- **Recommandations** - 56 règles actives sur les catégories et le prix, pour les trois vitrines. Le
  storefront affiche les trois sortes.
  - produits associés : 8 règles de famille, priorité 10, puis 12 règles de rayon, priorité 100
  - vente croisée : 13 associations de tenue
  - montée en gamme : 23 règles, deux paliers de prix par rayon (un seul pour Homme > Manteaux &
    Vestes, 8 produits)
  - désactivées, pour les étapes 2.11 et 2.12 de la démo (les trois vitrines, priorité 0) :
    produits associés de Collants & Chaussettes vers la même catégorie, vente croisée de Capes &
    Ponchos vers Chapeaux & Bonnets
- **Attributs en autocomplétion** - `fsh_brand` seul, pour que la section ajoutée à l'étape 2.9
  (Longueur robe) se voie. Les autres attributs restent des facettes.
- **Recherche vectorielle** - la page de recherche vectorielle propose des requêtes mesurées sur
  cette boutique : les premières renvoient 0 depuis la barre de recherche, la dernière est un
  témoin que la recherche par mots gère bien. En allemand seules les deux premières renvoient 0 :
  `Abendkleid` en trouve quatre.

## Lacunes connues

- Aucune spécification produit triable. La liste de tri propose pertinence, nom, prix,
  disponibilité et date de création, plus Accessory_brand et Date_of_manufacture, des libellés bruts
  venus d'une autre boutique.
- Aucune catégorie construite par une règle. Les catalogues Hardware et Stationery en ont
  chacun une.
- Les recommandations sont des règles sur les catégories et le prix, pas un apprentissage sur les
  données de tracking. Elles viennent dans un ordre fixe : les collants affichent des soutiens-gorge,
  et le panier d'une blouse n'affiche que des bas. Une règle ne peut pas dire "la même marque" ni
  "plus cher que ce produit".
- Certains SKU portent un nom de produit différent selon la langue, avec le même prix, le même stock
  et la même catégorie : `FSH-FTP-BL-002` est "Top fluide imprimé floral Printemps" en français et
  "Cold shoulder V-neck top Grace" en anglais ; `FSH-FTP-BL-003` est "Blouse à volants col montant
  Victoire" et "Sheer chiffon blouse with ribbon collar Cloud".
- Les pages d'articles ne renvoient pas vers les produits.
- Le modèle vectoriel est d'abord anglais : garder des phrases courtes en français et en allemand.

## Sources et reproduction

Chiffres repris de l'ancien script de démo (date de mesure non notée). Facettes, boosts,
suggestions et recommandations de `fashion_en` / `fashion_fr` vérifiés en direct le 2026-11-02.
Nombre de produits par catégorie et thésaurus recomptés dans les fixtures
(`src/DataFixtures/01_fashion/`) ; nombre de recommandations, couverture et exemples de
recommandations mesurés le 2026-12-09.

**Mesuré en direct le 2026-11-27**, sur un chargement neuf de cette branche :

- synonymes : `chandail` et `pull` 19 chacun dans `fashion_fr`, `sweater` et `jumper` 13 dans
  `fashion_en`, `portemonnaie` et `geldbörse` 6 dans `fashion_de`

**Reproduire**

- Chargez-le avec `make fixtures_load catalogs=01_fashion`. La commande efface la base et demande
  confirmation. Ne lui envoyez pas `y` par un pipe sans `catalogs=` : le chargement est sauté sans
  message. Boosts, thésaurus, recommandations et recherche vectorielle demandent les bundles
  premium.
- Un chiffre est **attendu** (lu dans les fixtures de `src/DataFixtures/01_fashion/`) sauf si cette
  section le dit **mesuré** en direct, avec sa date.
- Mesurez sur un chargement neuf, ou après la section Remise à zéro du guide de démo. Ce que la démo
  change en direct (les éléments "Demo fsh 2.x" qu'elle active, et les réglages nommés dans ses étapes)
  change les résultats de recherche. Les éléments "Demo fsh 2.x" sont livrés désactivés.
