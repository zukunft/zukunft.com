# Delphi en tiempo real basado en el Giant Global Graph: un marco para tomar decisiones justas y basadas en la evidencia

**Autor:** Timon Zielonka  
**Proyecto:** [zukunft.com](https://zukunft.com) — *calc with words*  
**Fecha:** marzo de 2026  
**Palabras clave:** Delphi en tiempo real, velo de la ignorancia, John Rawls, Giant Global Graph, web semántica, toma de decisiones, estudios de futuro, inteligencia colectiva

---

## Resumen

Este documento propone combinar en un único método operativo tres conceptos que hasta ahora se han tratado por separado: (1) el *velo de la ignorancia* de John Rawls como principio normativo para tomar decisiones imparciales, (2) el *método Delphi* en su variante en tiempo real como procedimiento para formar un consenso de manera anónima e iterativa, y (3) el *Giant Global Graph* de Tim Berners-Lee como base de datos enlazados semánticamente. El resultado es un sistema que permite tomar decisiones que son a la vez justas (por ser anónimas), racionales (por tener una base empírica) y transparentes (por basarse en datos abiertos y enlazados). El prototipo zukunft.com persigue la implementación técnica de este enfoque.

---

## 1. El problema: tres carencias en la toma de decisiones

Las decisiones de la sociedad, ya sean sobre política fiscal, protección del clima o infraestructuras, sufren tres carencias sistemáticas:

**Sesgo por interés propio.** Quienes deciden conocen su posición en la sociedad y deciden en consecuencia. Rawls identificó este problema en 1971 en *A Theory of Justice* y propuso el velo de la ignorancia como experimento mental, que se ha quedado en la teoría.

**Falta de conocimiento experto estructurado.** El método Delphi, desarrollado desde la década de 1950 por la RAND Corporation, aborda este problema mediante la consulta anónima e iterativa a personas expertas. En su forma clásica, sin embargo, es lento, caro y se limita a grupos pequeños de expertos.

**Falta de base empírica.** Incluso los buenos procedimientos fracasan cuando los datos de partida están incompletos, anticuados o sin conectar. Tim Berners-Lee formuló en 2007 el concepto del *Giant Global Graph* como visión de unos datos enlazados semánticamente que aborda este problema.

Cada uno de estos tres conceptos aborda una de las tres carencias. Ninguno aborda las tres a la vez. La síntesis que aquí se propone sí lo hace.

---

## 2. Los tres componentes

### 2.1 El velo de la ignorancia de Rawls

John Rawls propuso que las reglas justas son aquellas que acordarían unas personas racionales si no supieran qué posición ocuparán en la sociedad. Detrás de este *velo de la ignorancia* nadie conoce su género, su origen étnico, su patrimonio ni sus capacidades. Estudios empíricos (Huang, Greene & Bazerman, 2019, PNAS) han confirmado que las personas situadas detrás de ese velo en experimentos toman, en efecto, decisiones más justas y más beneficiosas para la sociedad.

Sin embargo, el velo de la ignorancia sigue siendo un experimento mental: no se ha implementado como procedimiento operativo para tomar decisiones.

### 2.2 El método Delphi (variante en tiempo real)

El método Delphi reúne las valoraciones de personas expertas en varias rondas anónimas; después de cada ronda se comunican los resultados agregados para que los participantes puedan ajustar sus estimaciones. El anonimato evita que las diferencias de estatus y el pensamiento de grupo distorsionen los resultados.

La variante en tiempo real (Gordon & Pease, 2006) elimina las rondas separadas y permite una participación continua a través de la web. Esto hace que el procedimiento sea escalable y más rápido.

El método Delphi implementa así técnicamente una parte sustancial de lo que Rawls exige en el plano normativo: el anonimato de los participantes funciona como un velo de la ignorancia operativo, ya que la identidad de quienes deciden, y por tanto su interés propio, se vuelve invisible.

### 2.3 El Giant Global Graph

Tim Berners-Lee describió en 2007 el Giant Global Graph (GGG) como la tercera capa de la arquitectura de internet: después de la red (Net, que conecta ordenadores) y de la web (Web, que conecta documentos) viene el grafo (Graph, que conecta entidades y sus relaciones). Técnicamente, el GGG se basa en los estándares de la web semántica (RDF, OWL, Linked Data), que permiten que los hechos, las relaciones y las conexiones sean legibles por máquinas y se puedan enlazar.

Para la toma de decisiones, el GGG significa que un proceso Delphi no tiene que limitarse a las estimaciones subjetivas de los participantes, sino que se puede alimentar en tiempo real con datos empíricos de la red de conocimiento enlazada.

---

## 3. La síntesis: Delphi en tiempo real basado en el GGG

El método propuesto une los tres componentes de la siguiente manera:

**Capa normativa (Rawls):** Los participantes en un proceso de decisión son anónimos. Sus características personales (ingresos, profesión, origen, afiliación política) son desconocidas para los demás participantes y para el sistema. Esto implementa el velo de la ignorancia de forma operativa, no solo como experimento mental.

**Capa procedimental (Delphi):** La decisión se toma de forma iterativa y en tiempo real. Los participantes envían sus valoraciones, ven los resultados agregados y pueden ajustar sus posiciones. El proceso converge hacia un consenso o identifica un disenso sistemático.

**Capa empírica (GGG):** Los participantes tienen acceso a los datos enlazados semánticamente del Giant Global Graph. Las afirmaciones se pueden contrastar en tiempo real con datos empíricos. Esto evita que el consenso se base en premisas falsas, un problema central tanto del método Delphi clásico como del experimento mental de Rawls, que no ofrece ninguna base empírica.

---

## 4. Ejemplo de aplicación: votaciones fiscales en la democracia directa

La Iniciativa del 99 % en Suiza (votación del 26 de septiembre de 2021) ilustra el problema que este método podría resolver. El texto constitucional contenía dos términos técnicos, "partes de los ingresos del capital" (*Kapitaleinkommensteile*) y "imponible al 150 por ciento" (*im Umfang von 150 Prozent steuerbar*), que una parte considerable de los votantes entendió mal. Pruebas informales mostraron que incluso profesionales de las finanzas a menudo no sabían interpretar correctamente el mecanismo.

Un Delphi en tiempo real basado en el GGG podría haber permitido en este contexto:

- Evaluar de forma anónima la comprensión real (pruebas de comprensión funcional con ejemplos de cálculo concretos)
- Ofrecer datos enlazados sobre la distribución del patrimonio y de los ingresos en Suiza
- Converger de forma iterativa hacia una comprensión de la propuesta basada en la evidencia antes de que tuviera lugar la votación

---

## 5. Implementación técnica: zukunft.com

El prototipo [zukunft.com](https://zukunft.com), con el título provisional *calc with words*, persigue la realización técnica de este enfoque. Los datos están disponibles bajo Creative Commons CC0 y el código del programa bajo GPL3. El proyecto se encuentra en fase de prototipo.

Código fuente: [github.com/zukunft](https://github.com/zukunft)

---

## 6. Limitaciones y preguntas abiertas

El método propuesto no sustituye a las votaciones democráticas, sino que es un instrumento previo para mejorar la calidad de las bases de decisión. Entre las preguntas abiertas están:

- La escalabilidad práctica a un gran número de participantes
- El control de calidad de los datos en el Giant Global Graph
- Hasta qué punto se puede establecer realmente el velo de la ignorancia en un sistema digital
- La aceptación de un procedimiento así por parte de los votantes y las instituciones

---

## Referencias

- Rawls, J. (1971). *A Theory of Justice.* Harvard University Press.
- Gordon, T. J., & Pease, A. (2006). RT Delphi: An efficient, "round-less" almost real time Delphi method. *Technological Forecasting and Social Change*, 73(4), 321–333.
- Berners-Lee, T. (2007). Giant Global Graph. *timbl's blog*, noviembre de 2007.
- Huang, K., Greene, J. D., & Bazerman, M. (2019). Veil-of-ignorance reasoning favors the greater good. *Proceedings of the National Academy of Sciences*, 116(48), 23989–23995.

---

*Contacto: Timon Zielonka — zukunft.com*
