# L'idée de zukunft.com :
# calculer avec des mots

## Comment tout a commencé

En 1994, je me suis écrit un programme d'« IA » et je lui ai demandé comment je pouvais gagner de l'argent. La réponse a été : « Exploite les peurs des gens. » Cette réponse m'a effrayé. J'ai donc arrêté de développer ce programme et je me suis consacré à l'écriture d'un programme dont les réponses peuvent être suivies pas à pas par des êtres humains.

Voilà l'idée de zukunft.com : **calculer avec des mots.**

Pour penser consciemment, les êtres humains utilisent des mots. Et sans mots pour les décrire, les nombres et les formules n'ont en général aucun sens pour un être humain. Il en découle un format de données « simple » qui devrait, en principe, convenir à tous les calculs.

L'un des buts de ce projet est de montrer que tous les calculs qui ont un sens peuvent être décrits sans ambiguïté avec ce format de données. Ou, à l'inverse, de découvrir s'il existe quelque chose qui *ne peut pas* être décrit ainsi sans ambiguïté.

Au fil des ans, j'ai vérifié cela encore et encore, en ajustant chaque fois un peu le format de données. Depuis quelques années, il est assez stable.

## Le problème des nombres seuls

Un nombre seul ne veut rien dire. Si quelqu'un écrit

    8,7

personne ne sait de quoi il s'agit. 8,7 quoi ? De quelle chose ? Quand ?

Seuls les mots rendent le nombre compréhensible :

    En 2020, la population de la Suisse était de 8,7 millions.

Ici, ce sont les mots qui portent tout le sens. Le nombre n'est que le résultat. C'est exactement l'idée centrale du format de données : **chaque valeur est décrite sans ambiguïté par une liste de mots.**

## Le format de données dans un exemple simple

Prenons la phrase ci-dessus. Dans le format de zukunft.com, elle se compose d'un ensemble de mots et d'une valeur :

| Mots (décrivent la valeur)                     | Valeur     |
|------------------------------------------------|------------|
| Suisse, population, 2020                       | 8 700 000  |

L'ordre des mots n'a pas d'importance : « 2020, Suisse, population » décrit la même valeur. La seule chose qui compte est que l'ensemble de mots soit sans ambiguïté : il existe exactement une valeur qui correspond à *cette* combinaison de mots.

Pour enregistrer un deuxième nombre, on ajoute des mots ou on les remplace :

| Mots                                           | Valeur      |
|------------------------------------------------|-------------|
| Suisse, population, 2020                       | 8 700 000   |
| Suisse, population, 2021                       | 8 770 000   |
| Allemagne, population, 2020                    | 83 200 000  |

Pour commencer, il n'en faut pas plus pour enregistrer autant de faits que l'on veut. Pas de schéma de base de données à définir à l'avance, pas de colonnes de tableau qui finissent par ne plus convenir. Juste des mots et des valeurs.

## Du mot à la relation : le triplet

Certains mots sont plus étroitement liés que d'autres. La « Suisse » *est un* « pays ». Une telle relation s'écrit sous la forme d'un **triplet** : deux mots reliés par un troisième qui indique le type de relation (un prédicat) :

    Zurich   (est un)   canton
    canton   (fait partie de)   Suisse

Le système sait ainsi qu'un nombre concernant « Zurich » est aussi un nombre concernant un « canton » et une partie de la « Suisse ». On peut donc demander « Combien de personnes vivent en Suisse ? » et le système peut additionner les valeurs des différents cantons sans que cela ait été programmé à l'avance. La relation se trouve dans les mots, pas dans le code du programme.

## De la valeur au calcul : la formule

Une **formule** est, elle aussi, décrite avec des mots. Au lieu d'utiliser des références de cellules comme dans un tableur, on calcule avec des mots :

    densité de population = population / superficie

Appliqué aux mots « Suisse » et « 2020 », le système cherche les valeurs correspondantes (la population et la superficie de la Suisse en 2020) et calcule. Le résultat est à nouveau une valeur avec un ensemble de mots :

| Mots                                           | Valeur |
|------------------------------------------------|--------|
| Suisse, densité de population, 2020            | 211    |

Et surtout : chacun peut vérifier *d'où* vient ce 211 – quelle formule, quelles valeurs de départ, quelles sources. Le calcul peut être suivi pas à pas. C'était déjà le but en 1994.

## Pourquoi c'est important pour les décisions

Si chaque nombre porte ses mots et son origine, alors une *décision* fondée sur de tels nombres devient elle aussi entièrement transparente. On peut montrer quelles valeurs, quelles hypothèses et quelles formules ont mené à une conclusion – et chacun peut modifier une seule hypothèse et voir comment le résultat change.

C'est le lien avec l'idée de décision du projet (voir la page wiki « Decisions ») : une décision peut alors être discutée comme un calcul – non pas « mon sentiment » contre « mon sentiment », mais « cette valeur est fausse à mon avis, et voici pourquoi ».

## La différence avec « c'est l'IA qui le dit »

Un chatbot actuel donne une réponse, mais on ne peut pas vérifier comment elle a été obtenue. Ici, c'est l'inverse : le système n'affiche rien qu'il ne pourrait pas justifier. Chaque valeur peut être ramenée à ses mots, à ses sources et à sa formule. La machine doit faciliter la pensée humaine, pas la remplacer.

Pourquoi un chatbot ne peut pas, par principe, garantir le même résultat pour une question complexe : la réponse à cette question et à d'autres questions courantes se trouve dans la [FAQ](faq_fr.md).

## Par où commencer

**Vue d'ensemble des idées :**

- **L'idée complète :** l'[article de présentation](concept_paper_fr.md) relie le voile d'ignorance de Rawls, la méthode Delphi en temps réel et le Giant Global Graph en une procédure pour des décisions équitables et fondées sur des faits.
- **L'article publié :** [Implementing the Categorical Imperative in Practice](https://zenodo.org/records/21315000) sur Zenodo – la version longue de l'article de présentation, avec un DOI pour la citer.
- **L'idée en bref :** [le concept](concept_fr.md) – pourquoi les nombres sans mots sont inutiles et pourquoi le RDF pur n'est pas utilisé.
- **Questions courantes :** la [FAQ](faq_fr.md), p. ex. pourquoi un chatbot d'IA ne peut pas simplement faire la même chose.

**Le format de données en détail :**

- **Les éléments de base :** [les phrases](phrases.md) explique la notion centrale de *phrase* (un mot ou un triplet).
- **Le format d'échange :** [le JSON d'échange](exchange_json.md) montre comment les mots, les triplets, les formules et les valeurs sont enregistrés en JSON – utile si vous voulez essayer vos propres exemples.
- **Installation :** [le guide d'installation](install.md), si vous voulez installer le système sur votre propre ordinateur.

**La logique de décision :**

- La page wiki [Decisions](https://github.com/zukunft/zukunft.com/wiki/Decisions) explique comment des nombres vérifiables deviennent des décisions vérifiables (mot-clé « happy time points »).

**Participer :** les questions, les critiques et les exemples concrets qui *ne peuvent pas* être bien représentés sont particulièrement bienvenus, car ce sont justement ces cas qui permettent de vérifier si le format de données est vraiment assez général.

---

*Si quelque chose reste peu clair dans cette description, c'est plus probablement un défaut de la description qu'un défaut du lecteur. Ce qui aide le plus le projet, c'est de signaler les endroits où l'on perd le fil.*
