# Delphi in tempo reale basato sul Giant Global Graph: un quadro per decisioni eque e basate sui fatti

**Autore:** Timon Zielonka  
**Progetto:** [zukunft.com](https://zukunft.com) — *calc with words*  
**Data:** marzo 2026  
**Parole chiave:** Delphi in tempo reale, velo di ignoranza, John Rawls, Giant Global Graph, web semantico, processi decisionali, ricerca sul futuro, intelligenza collettiva

---

## Sintesi

Questo documento propone di unire in un unico metodo operativo tre concetti finora trattati separatamente: (1) il *velo di ignoranza* di John Rawls come principio normativo per decisioni imparziali, (2) il *metodo Delphi* nella sua variante in tempo reale come procedura per la formazione anonima e iterativa del consenso e (3) il *Giant Global Graph* di Tim Berners-Lee come base di dati collegati semanticamente. Il risultato è un sistema che permette decisioni allo stesso tempo eque (perché anonimizzate), razionali (perché fondate su dati empirici) e trasparenti (perché basate su dati aperti e collegati). Il prototipo zukunft.com persegue la realizzazione tecnica di questo approccio.

---

## 1. Il problema: tre carenze nei processi decisionali

Le decisioni della società, che si tratti di politica fiscale, protezione del clima o infrastrutture, soffrono di tre carenze sistematiche:

**Parzialità dovuta all'interesse personale.** Chi decide conosce la propria posizione nella società e decide di conseguenza. Rawls ha individuato questo problema nel 1971 in *A Theory of Justice* e ha proposto il velo di ignoranza come esperimento mentale, rimasto però teorico.

**Mancanza di conoscenze specialistiche strutturate.** Il metodo Delphi, sviluppato a partire dagli anni 1950 dalla RAND Corporation, affronta questo problema con una consultazione anonima e iterativa di esperti. Nella sua forma classica è però lento, costoso e limitato a piccoli gruppi di esperti.

**Mancanza di basi empiriche.** Anche le buone procedure falliscono quando i dati su cui si basano sono incompleti, superati o non collegati tra loro. Nel 2007 Tim Berners-Lee ha formulato il concetto di *Giant Global Graph* come visione di dati collegati semanticamente che affronta questo problema.

Ognuno di questi tre concetti affronta una delle tre carenze. Nessuno le affronta tutte e tre insieme. La sintesi qui proposta lo fa.

---

## 2. I tre elementi di base

### 2.1 Il velo di ignoranza di Rawls

Secondo la proposta di John Rawls, sono giuste le regole sulle quali individui razionali si accorderebbero se non sapessero quale posizione occuperebbero nella società. Dietro questo *velo di ignoranza* nessuno conosce il proprio genere, la propria etnia, il proprio patrimonio o le proprie capacità. Studi empirici (Huang, Greene & Bazerman, 2019, PNAS) hanno confermato che le persone poste dietro un velo di questo tipo in condizioni sperimentali prendono effettivamente decisioni più eque e più utili alla società.

Il velo di ignoranza resta però un esperimento mentale: non è stato realizzato come procedura decisionale operativa.

### 2.2 Il metodo Delphi (variante in tempo reale)

Il metodo Delphi aggrega le valutazioni di esperti in più turni anonimi; dopo ogni turno i risultati aggregati vengono restituiti ai partecipanti, che possono così adattare le proprie stime. L'anonimato impedisce che differenze di status e pensiero di gruppo falsino i risultati.

La variante in tempo reale (Gordon & Pease, 2006) elimina i turni separati e permette una partecipazione continua via web. Questo rende la procedura scalabile e più veloce.

Il metodo Delphi realizza quindi sul piano tecnico una parte sostanziale di ciò che Rawls chiede sul piano normativo: l'anonimato dei partecipanti funziona come un velo di ignoranza operativo, perché l'identità di chi decide, e quindi il suo interesse personale, diventa invisibile.

### 2.3 Il Giant Global Graph

Nel 2007 Tim Berners-Lee ha descritto il Giant Global Graph (GGG) come il terzo livello dell'architettura di internet: dopo la rete (Net, che collega i computer) e il web (Web, che collega i documenti) viene il grafo (Graph, che collega le entità e le loro relazioni). Sul piano tecnico il GGG si basa sugli standard del web semantico (RDF, OWL, Linked Data), che permettono di rendere fatti, relazioni e connessioni leggibili dalle macchine e collegabili tra loro.

Per i processi decisionali il GGG significa che un processo Delphi non deve restare limitato alle stime soggettive dei partecipanti, ma può essere alimentato in tempo reale con dati empirici provenienti dalla rete di conoscenze collegate.

---

## 3. La sintesi: Delphi in tempo reale basato sul GGG

Il metodo proposto collega i tre elementi di base nel modo seguente:

**Livello normativo (Rawls):** i partecipanti a un processo decisionale vengono anonimizzati. Le loro caratteristiche personali, come reddito, professione, origine e orientamento politico, non sono note né agli altri partecipanti né al sistema. In questo modo il velo di ignoranza viene realizzato in modo operativo e non solo come esperimento mentale.

**Livello procedurale (Delphi):** la decisione si forma in modo iterativo e in tempo reale. I partecipanti inviano le loro valutazioni, vedono i risultati aggregati e possono adattare le proprie posizioni. Il processo converge verso il consenso oppure individua un dissenso sistematico.

**Livello empirico (GGG):** i partecipanti hanno accesso ai dati collegati semanticamente del Giant Global Graph. Le affermazioni possono essere verificate in tempo reale confrontandole con dati empirici. Questo impedisce che il consenso si basi su premesse false, un problema centrale sia del metodo Delphi classico sia dell'esperimento mentale di Rawls, che non fornisce alcuna base empirica.

---

## 4. Esempio di applicazione: votazioni fiscali nella democrazia diretta

L'iniziativa svizzera 99% (votazione del 26 settembre 2021) illustra il problema che questo metodo potrebbe risolvere. Il testo costituzionale conteneva due termini tecnici, "parti del reddito da capitale" (*Kapitaleinkommensteile*) e "imponibili nella misura del 150 per cento" (*im Umfang von 150 Prozent steuerbar*), che una parte considerevole dei votanti ha frainteso. Test informali hanno mostrato che spesso nemmeno i professionisti della finanza riuscivano a interpretare correttamente il meccanismo.

In questo contesto un Delphi in tempo reale basato sul GGG avrebbe potuto permettere:

- La verifica anonima della comprensione effettiva (test di comprensione funzionale con esempi di calcolo concreti)
- La messa a disposizione di dati collegati sulla distribuzione del patrimonio e del reddito in Svizzera
- La convergenza iterativa verso una comprensione della proposta basata sui fatti, prima dello svolgimento della votazione

---

## 5. Realizzazione tecnica: zukunft.com

Il prototipo [zukunft.com](https://zukunft.com), con il titolo provvisorio *calc with words*, persegue la realizzazione tecnica di questo approccio. I dati sono disponibili con licenza Creative Commons CC0, il codice del programma con licenza GPL3. Il progetto è in fase di prototipo.

Codice sorgente: [github.com/zukunft](https://github.com/zukunft)

---

## 6. Limiti e questioni aperte

Il metodo proposto non sostituisce le votazioni democratiche, ma è uno strumento preliminare per migliorare la qualità delle basi decisionali. Tra le questioni aperte vi sono:

- La scalabilità pratica a un gran numero di partecipanti
- La garanzia della qualità dei dati nel Giant Global Graph
- Quanto completamente il velo di ignoranza possa essere realizzato davvero in un sistema digitale
- L'accettazione di una simile procedura da parte di votanti e istituzioni

---

## Bibliografia

- Rawls, J. (1971). *A Theory of Justice.* Harvard University Press.
- Gordon, T. J., & Pease, A. (2006). RT Delphi: An efficient, "round-less" almost real time Delphi method. *Technological Forecasting and Social Change*, 73(4), 321–333.
- Berners-Lee, T. (2007). Giant Global Graph. *timbl's blog*, novembre 2007.
- Huang, K., Greene, J. D., & Bazerman, M. (2019). Veil-of-ignorance reasoning favors the greater good. *Proceedings of the National Academy of Sciences*, 116(48), 23989–23995.

---

*Contatto: Timon Zielonka — zukunft.com*
