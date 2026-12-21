# Concept

L'une des idées est d'avoir un concept « tout-en-un » pour les calculs et les décisions.
Pour calculer, il faut des nombres, mais pour les êtres humains, des nombres sans mots sont à peu près inutiles ;
chaque nombre est donc relié à une liste de mots. Un mot peut avoir plusieurs sens et,
pour préciser quel sens est le bon, on utilise des triplets composés d'un sujet, d'un prédicat et d'un objet.

## Pourquoi ne pas utiliser le RDF pur ?

Le [RDF du W3C](https://www.w3.org/RDF/) semble avoir l'inconvénient que les nombres sont attribués au moyen d'une propriété. Le nombre
de propriétés peut donc devenir élevé, ce qui peut demander beaucoup d'espace de stockage (p. ex. https://www.wikidata.org/wiki/Wikidata:Property_proposal/number_of_comments_per_day)

## Les documents du projet

Les documents ci-dessous sont classés de l'idée générale jusqu'aux détails du code, afin que toute personne qui veut
savoir comment zukunft.com fonctionne, et qui veut peut-être commencer à programmer, puisse les lire de haut en bas.
L'installation d'un système de développement est décrite dans le [README](../README.md) du projet.

### L'idée

#### L'idée de zukunft.com

L'introduction en langage simple : pourquoi zukunft.com calcule avec des mots, ce que sont un mot, un triplet, une
valeur et une formule, et où continuer la lecture. Voir [l'idée et l'introduction](idea_and_intro_fr.md).

#### Questions fréquentes

De courtes réponses aux premières questions, p. ex. pourquoi un chatbot LLM ne peut pas faire la même chose et comment
les données peuvent être importées et exportées. Voir la [FAQ](faq_fr.md).

### Les articles de fond

#### Delphi en temps réel basé sur le Giant Global Graph

L'article qui réunit le voile d'ignorance de John Rawls, la méthode Delphi en temps réel et le web sémantique
en une méthode pour des décisions équitables et fondées sur des faits, ce qui est le but à long terme de zukunft.com.
Voir [l'article de présentation](concept_paper_fr.md).

#### Implementing the Categorical Imperative in Practice

Un document de travail qui applique l'impératif catégorique et la règle d'or à dix domaines politiques, de la
désinformation à la protection du climat, comme exemples des décisions que zukunft.com doit aider à prendre.
Voir [la version longue de l'article](concept_paper_long_en.md).

### Le modèle de données

#### Phrases

Une phrase est soit un mot, soit un triplet ; ce court document énumère les quatre niveaux auxquels une fonctionnalité
peut être attribuée à une phrase. Voir [les phrases](phrases.md).

#### Le JSON d'échange

Le format JSON que les pods utilisent pour échanger des données et qui sert à l'import et à l'export, avec un exemple
complet de toutes les sections principales. Voir [le JSON d'échange](exchange_json.md).

#### Le JSON de l'éditeur de calculateur

Le JSON d'une page de calculateur, que l'interface reçoit par la requête phraseData et que l'éditeur de
calculateur exporte et importe. Voir [la structure du JSON](json_structure.md).

#### Le bac à sable de l'utilisateur pour l'import

Comment les imports du même objet par de nombreux utilisateurs sont fusionnés, afin que chaque utilisateur voie la
« meilleure valeur connue », et quelles fonctions du code détectent un objet semblable ou identique.
Voir [le bac à sable de l'utilisateur pour l'import](user_sandbox_import.md).

#### Les fonctions mathématiques

Les fonctions qu'une formule peut utiliser et les endroits où un résultat est calculé, y compris les cas limites
dans lesquels ces calculs diffèrent ; généré par l'exécution des tests. Voir [les fonctions mathématiques](math.md).

#### Des termes à SPARQL

Le concept pour traduire les mots d'une demande, p. ex. « montagne par pays », en une requête SPARQL, afin que
l'interface de zukunft.com puisse être utilisée avec un serveur RDF. Voir [des termes à SPARQL](terms_to_sparql.md).

### L'interface

#### Facilité d'utilisation et design

Les règles de design que suivent toutes les vues et tous les processus, p. ex. qu'un clic sur un lien affiche plus
d'informations. Voir [facilité d'utilisation et design](usability_and_design.md).

#### Vues système

Les pages que le système utilise pour les fonctions d'ajout, de modification et de suppression, qu'un utilisateur ne
peut pas modifier, et la liste des vues système. Voir [les vues système](system%20views.md).

#### Modifier une vue système

Les étapes pour modifier une vue système, du fichier JSON jusqu'à la base de données et aux ressources de test mises à
jour. Voir [modifier les vues système](change_system_views.md).

#### Créer un tableau

Un guide pas à pas pour les utilisateurs, qui crée le tableau des solutions au réchauffement climatique avec leur
gain potentiel, leur effort initial et leur rapport gain-effort. Voir [la création d'un tableau](table_creation.md).

#### Sécurité

Un tutoriel prévu sur la sécurité de zukunft.com. Voir [la sécurité](tutorial/security.md).

### Le code

#### Règles de programmation

Le processus pour une nouvelle fonctionnalité, du test unitaire au commit, et les règles pour le code de ce projet.
Voir [les règles de programmation](code_guidelines.md).

#### Fonctions principales

Les fonctions principales que possède chaque objet du backend, p. ex. pour l'enregistrement et la mise en
correspondance de la ligne de la base de données, du JSON de l'API et du JSON d'import. Voir [les fonctions principales](main_functions.md).

#### Objets

Les sections que la plupart des objets ont dans le même ordre, afin qu'une fonction se trouve au même endroit dans
chaque classe. Voir [les objets du code](code_objects.md).

#### Tous les objets

L'arborescence générée de toutes les classes avec une courte description de chacune. Voir [tous les objets du code](code_objects_all.md).

#### Toutes les fonctions

La liste générée de toutes les fonctions par classe et des sections qui sont attendues mais manquent.
Voir [toutes les fonctions du code](code_functions_all.md).

#### Exceptions pour les noms d'objets

La liste générée des variables globales et des noms autorisés comme exception aux règles de nommage.
Voir [les exceptions pour les noms d'objets](code_object_name_exceptions.md).

#### Exceptions pour les messages à l'utilisateur

La liste générée des endroits qui créent leur propre message à l'utilisateur, avec la raison pour laquelle chacun
d'eux en a besoin. Voir [les exceptions pour les messages à l'utilisateur](code_user_message_exceptions.md).

#### Couverture des tests unitaires

Le nombre généré des tests unitaires par fonction et les fonctions qu'aucun code n'appelle.
Voir [la couverture des tests](code_test_coverage.md).

### Installation, tests et déploiement

#### Installation

Comment réparer une installation de développement, p. ex. en recréant la base de données. Voir [l'installation](install.md).

#### Déploiement

Les étapes d'une issue jusqu'à la fusion dans la branche de développement, y compris l'ordre recommandé des
tests. Voir [le déploiement](deployment.md).

#### Processus de build

Le processus automatique prévu, du test complet de la branche de développement jusqu'aux pods de production.
Voir [le processus de build](build_process.md).

#### Structure des serveurs

Les cinq couches de serveurs du pod zukunft.com, du répartiteur de charge aux serveurs de base de données, afin que
chaque couche puisse grandir par l'ajout de serveurs. Voir [la structure des serveurs](server_structure.md).

### Constats et tâches ouvertes

#### Constats sur les JSON

La liste générée des constats de la validation des JSON par fichier d'import. Voir [les constats sur les JSON](json_findings.md).

#### Constats sur les ID fixes

La comparaison générée des ID de test fixes avec la base de données après la réinitialisation.
Voir [les constats sur les ID fixes](pinned_id_findings.md).

#### Notes TODO

Les notes pour les tâches ouvertes, pour lesquelles une issue doit encore être créée. Voir [les notes TODO](todo.md).
