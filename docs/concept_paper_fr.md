# Delphi en temps réel basé sur le Giant Global Graph : un cadre pour des décisions équitables et fondées sur des faits

**Auteur :** Timon Zielonka  
**Projet :** [zukunft.com](https://zukunft.com) — *calc with words*  
**Date :** mars 2026  
**Mots-clés :** Delphi en temps réel, voile d'ignorance, John Rawls, Giant Global Graph, web sémantique, prise de décision, prospective, intelligence collective

---

## Résumé

Cet article propose de réunir en une seule méthode applicable trois concepts qui ont jusqu'ici été traités séparément : (1) le *voile d'ignorance* de John Rawls comme principe normatif pour des décisions impartiales, (2) la *méthode Delphi* dans sa variante en temps réel comme procédure de recherche anonyme et itérative d'un consensus, et (3) le *Giant Global Graph* de Tim Berners-Lee comme base de données reliées sémantiquement. Il en résulte un système qui permet des décisions à la fois équitables (car anonymisées), rationnelles (car fondées sur des données empiriques) et transparentes (car basées sur des données ouvertes et reliées). Le prototype zukunft.com vise la réalisation technique de cette approche.

---

## 1. Le problème : trois déficits dans la prise de décision

Les décisions de société — qu'il s'agisse de politique fiscale, de protection du climat ou d'infrastructures — souffrent de trois déficits systématiques :

**Partialité due à l'intérêt personnel.** Les personnes qui décident connaissent leur position dans la société et décident en conséquence. Rawls a identifié ce problème en 1971 dans *A Theory of Justice* et a proposé le voile d'ignorance comme expérience de pensée — une expérience qui est restée théorique.

**Manque de savoir d'experts structuré.** La méthode Delphi, développée depuis les années 1950 par la RAND Corporation, répond à ce problème par une consultation anonyme et itérative d'experts. Dans sa forme classique, elle est toutefois lente, coûteuse et limitée à de petits groupes d'experts.

**Manque de base empirique.** Même de bonnes procédures échouent lorsque les données sur lesquelles elles reposent sont incomplètes, dépassées ou non reliées entre elles. En 2007, Tim Berners-Lee a formulé le concept du *Giant Global Graph*, la vision de données reliées sémantiquement qui répond à ce problème.

Chacun de ces trois concepts répond à l'un des trois déficits. Aucun ne répond aux trois à la fois. La synthèse proposée ici le fait.

---

## 2. Les trois éléments de base

### 2.1 Le voile d'ignorance de Rawls

Selon John Rawls, les règles justes sont celles sur lesquelles des individus rationnels se mettraient d'accord s'ils ne savaient pas quelle position ils occuperaient dans la société. Derrière ce *voile d'ignorance*, personne ne connaît son sexe, son origine ethnique, sa fortune ni ses capacités. Des études empiriques (Huang, Greene & Bazerman, 2019, PNAS) ont confirmé que des personnes placées derrière un tel voile dans un cadre expérimental prennent effectivement des décisions plus équitables et plus utiles à la société.

Le voile d'ignorance reste cependant une expérience de pensée — il n'a pas été mis en œuvre comme procédure de décision applicable.

### 2.2 La méthode Delphi (variante en temps réel)

La méthode Delphi rassemble les jugements d'experts au cours de plusieurs tours anonymes ; après chaque tour, les résultats agrégés sont communiqués aux participants afin qu'ils puissent ajuster leurs estimations. L'anonymat empêche les différences de statut et la pensée de groupe de fausser les résultats.

La variante en temps réel (Gordon & Pease, 2006) supprime les tours séparés et permet une participation continue par le web. La procédure peut ainsi s'étendre à plus de participants et devient plus rapide.

La méthode Delphi réalise donc techniquement une part importante de ce que Rawls demande sur le plan normatif : l'anonymat des participants agit comme un voile d'ignorance applicable, puisque l'identité — et donc l'intérêt personnel — des personnes qui décident devient invisible.

### 2.3 Le Giant Global Graph

En 2007, Tim Berners-Lee a décrit le Giant Global Graph (GGG) comme la troisième couche de l'architecture d'Internet : après le Net (qui relie des ordinateurs) et le Web (qui relie des documents) vient le Graph (qui relie des entités et leurs relations). Techniquement, le GGG repose sur les standards du web sémantique — RDF, OWL, Linked Data — qui permettent de rendre les faits, les relations et les liens lisibles par des machines et de les relier entre eux.

Pour la prise de décision, le GGG signifie qu'un processus Delphi n'a pas à se limiter aux estimations subjectives des participants, mais peut être alimenté en temps réel par des données empiriques issues du réseau de connaissances reliées.

---

## 3. La synthèse : Delphi en temps réel basé sur le GGG

La méthode proposée relie les trois éléments de base de la manière suivante :

**Couche normative (Rawls) :** les participants à un processus de décision sont anonymisés. Leurs caractéristiques personnelles — revenu, profession, origine, appartenance politique — sont inconnues des autres participants et du système. Le voile d'ignorance est ainsi mis en œuvre concrètement, et pas seulement comme expérience de pensée.

**Couche procédurale (Delphi) :** la décision se prend de façon itérative et en temps réel. Les participants donnent leurs évaluations, voient les résultats agrégés et peuvent ajuster leurs positions. Le processus converge vers un consensus ou fait apparaître un désaccord systématique.

**Couche empirique (GGG) :** les participants ont accès aux données reliées sémantiquement du Giant Global Graph. Les affirmations peuvent être vérifiées en temps réel à l'aide de données empiriques. Cela évite qu'un consensus repose sur des hypothèses fausses — un problème central aussi bien de la méthode Delphi classique que de l'expérience de pensée de Rawls, qui ne fournit aucune base empirique.

---

## 4. Exemple d'application : les votations fiscales en démocratie directe

L'initiative suisse dite des 99 % (votation du 26 septembre 2021) illustre le problème que cette méthode pourrait résoudre. Le texte constitutionnel contenait deux termes techniques — « parts du revenu du capital » (*Kapitaleinkommensteile*) et « imposables à hauteur de 150 pour cent » (*im Umfang von 150 Prozent steuerbar*) — qui ont été mal compris par une part importante des votants. Des tests informels ont montré que même des professionnels de la finance ne parvenaient souvent pas à interpréter correctement le mécanisme.

Dans ce contexte, un Delphi en temps réel basé sur le GGG aurait pu permettre :

- une évaluation anonyme de la compréhension réelle (tests de compréhension fonctionnelle avec des exemples de calcul concrets)
- la mise à disposition de données reliées sur la répartition de la fortune et des revenus en Suisse
- une convergence itérative vers une compréhension du projet fondée sur des faits, avant la tenue du vote

---

## 5. Réalisation technique : zukunft.com

Le prototype [zukunft.com](https://zukunft.com) — titre de travail *calc with words* — vise la réalisation technique de cette approche. Les données sont disponibles sous Creative Commons CC0, le code du programme sous GPL3. Le projet est au stade de prototype.

Code source : [github.com/zukunft](https://github.com/zukunft)

---

## 6. Limites et questions ouvertes

La méthode proposée ne remplace pas les votes démocratiques ; c'est un instrument préalable pour améliorer la qualité des bases de décision. Les questions ouvertes sont notamment :

- la possibilité pratique d'étendre la méthode à un grand nombre de participants
- l'assurance qualité des données du Giant Global Graph
- la mesure dans laquelle le voile d'ignorance peut réellement être établi dans un système numérique
- l'acceptation d'une telle procédure par les votants et les institutions

---

## Références

- Rawls, J. (1971). *A Theory of Justice.* Harvard University Press.
- Gordon, T. J., & Pease, A. (2006). RT Delphi: An efficient, "round-less" almost real time Delphi method. *Technological Forecasting and Social Change*, 73(4), 321–333.
- Berners-Lee, T. (2007). Giant Global Graph. *timbl's blog*, novembre 2007.
- Huang, K., Greene, J. D., & Bazerman, M. (2019). Veil-of-ignorance reasoning favors the greater good. *Proceedings of the National Academy of Sciences*, 116(48), 23989–23995.

---

*Contact : Timon Zielonka — zukunft.com*
