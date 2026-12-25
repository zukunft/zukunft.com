# questions fréquentes

## Qu'est-ce que zukunft.com ?

Un programme pour calculer avec des mots. Chaque nombre est décrit par un ensemble de mots, p. ex.
« Suisse, population, 2020 » pour 8,7 millions, et chaque formule est écrite avec des mots au lieu
de références de cellules, p. ex. « densité de population = population / superficie ». Le résultat
d'une formule est à nouveau un nombre avec ses mots, si bien que chacun peut voir d'où il vient.
L'introduction en langage simple est [L'idée de zukunft.com](idea_and_intro_fr.md).

## Un chatbot d'IA de type LLM ne peut-il pas faire cela ?

Pas avec la même garantie. Un chatbot LLM crée sa réponse à partir de milliards de poids et d'un
tirage qui choisit le mot suivant selon sa probabilité. Pour une question simple, la réponse est
souvent juste. Mais pour une question complexe, qui dépend de nombreux nombres et hypothèses, le
chatbot ne peut par principe jamais garantir qu'il redonnera à 100 % le même résultat : une autre
formulation de la question, une nouvelle version du modèle ou simplement l'exécution suivante peut
changer la réponse, et personne ne peut montrer pas à pas pourquoi la réponse est ce qu'elle est.

zukunft.com fonctionne à l'inverse. Saisir les données nécessaires peut être plus lent, car chaque
valeur, chaque mot et chaque formule doit être saisi ou importé une fois. Mais une fois que toutes
les données sont là, le résultat est toujours le même. Un résultat ne change que si quelqu'un
modifie volontairement une valeur ou une formule, et chaque modification de ce type est inscrite
dans le journal des modifications avec l'utilisateur et l'heure, afin que l'ancien et le nouveau
résultat puissent être comparés et que chaque étape du calcul puisse être lue par un être humain.

Les deux peuvent travailler ensemble : un chatbot peut aider à trouver ou à saisir des données, et
zukunft.com conserve les données et calcule le résultat de manière reproductible.

## Pourquoi utiliser des mots et pas seulement des nombres ?

Un nombre seul n'a pas de sens : « 8,7 » ne dit rien tant que les mots « Suisse, population,
2020, million » ne sont pas ajoutés. Dans zukunft.com, les mots portent le sens et le nombre n'est
que la valeur ; une valeur peut donc être trouvée, combinée et calculée à l'aide de ses mots.
L'ordre des mots n'a pas d'importance ; un ensemble de mots désigne exactement une valeur.

## Quelle est la différence avec un tableur ?

Une formule de tableur renvoie à des cellules, p. ex. `=B2/C2`, et perd son sens quand le tableau
est réorganisé. Une formule de zukunft.com cite des mots, p. ex. « population / superficie », et
peut donc être utilisée pour chaque pays et chaque année qui a les valeurs nécessaires, sans copier
la formule. Les relations entre les mots, p. ex. « Zurich (est un) canton » et « canton (fait
partie de) Suisse », sont aussi des données ; une somme sur les cantons ne demande donc aucun code
de programme supplémentaire.

## Puis-je voir d'où vient un résultat ?

Oui. Chaque résultat cite sa formule, les valeurs utilisées et leurs sources, et chaque valeur cite
ses mots et sa source. Le système n'affiche rien qu'il ne pourrait pas justifier.

## Que se passe-t-il si je ne suis pas d'accord avec un nombre ?

Chaque utilisateur peut modifier une valeur, un mot ou une formule pour lui-même sans les modifier
pour les autres. Un désaccord devient ainsi concret : non pas « mon sentiment » contre « mon
sentiment », mais « cette valeur est fausse à mon avis, et voici pourquoi ».

## Les données sont-elles échangées avec d'autres systèmes ?

Oui, les données peuvent être importées et exportées en JSON ([format d'échange JSON](exchange_json.md))
et un mot peut être relié à un système externe comme [Wikidata](https://www.wikidata.org/).

## Pourquoi le système est-il si lent ?

Cette version alpha fonctionne sur un seul serveur. Il existe un concept pour une installation avec
plusieurs serveurs ([structure des serveurs](server_structure.md)), mais elle n'est pas encore
réalisée. Vous pouvez aider en contribuant au [dépôt sur GitHub](https://github.com/zukunft/zukunft.com)
ou en soutenant le projet par un don à zukunft.com AG, IBAN CH20 0900 0000 8927 4297 2.

## Mes données sont-elles en sécurité ?

Sauf indication contraire, tout ce que vous saisissez dans le système est par définition public sous
la [licence CC0](https://creativecommons.org/publicdomain/zero/1.0/). Vos données personnelles, comme
votre adresse e-mail et votre mot de passe, restent privées, mais il s'agit d'une version alpha ; des
erreurs de programme ne peuvent donc pas être totalement exclues. Le mot de passe est enregistré
uniquement sous forme de hash ; au moins le mot de passe lui-même devrait donc être en sécurité. Comme
zukunft.com est un logiciel open source, vous pouvez vérifier le code vous-même, et tout signalement
d'un problème est bienvenu sous forme
d'[issue GitHub](https://github.com/zukunft/zukunft.com/issues).

## Pourquoi est-ce que je ne vois pas de message « accepter tous les cookies » ?

Ce programme n'utilise que l'unique cookie de session technique et ne fait ni suivi caché ni
communication externe. Bien sûr, toutes vos modifications figurent dans le journal public des
modifications, afin que les autres utilisateurs puissent voir la raison d'une modification.

## Comment puis-je créer un nouveau calculateur ?

Une possibilité est de choisir un calculateur proche du cas que vous voulez créer, d'exporter ses
paramètres en JSON dans l'éditeur de calculateur, p. ex. dans
[l'éditeur de calculateur de l'exemple PV](https://www.zukunft.com/http/view.php?m=calculator_editor&p=example%20PV%20installation),
et de demander à n'importe quel chatbot LLM de créer un JSON semblable pour
le calculateur que vous voulez. Le format de ce JSON est décrit dans [la structure du JSON](json_structure.md).
Importez le nouveau JSON dans l'éditeur de calculateur, puis affinez-y le calculateur à la main ou
demandez au chatbot d'adapter le JSON.

## Comment puis-je l'essayer ?

L'installation sur un système Debian ou avec Docker est décrite dans le
[README](../README.md) et dans [le guide d'installation](install.md).

## Comment puis-je aider ?

Les questions, les critiques et surtout les exemples concrets qui se laissent mal décrire avec des
mots, des valeurs et des formules sont bienvenus, car de tels cas permettent de vérifier si le format
de données est assez général. Pour savoir par où commencer, voir [L'idée de zukunft.com](idea_and_intro_fr.md).
