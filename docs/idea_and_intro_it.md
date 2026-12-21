# L'idea di zukunft.com:
# Calcolare con le parole

## Com'è iniziato

Nel 1994 mi sono scritto un programma di "IA" e gli ho chiesto come potevo guadagnare soldi. La risposta è stata: "Sfrutta le paure della gente." Quella risposta mi ha spaventato, così ho smesso di sviluppare il programma e mi sono dedicato invece a scriverne uno le cui risposte possano essere seguite passo per passo dalle persone.

È questa l'idea alla base di zukunft.com: **calcolare con le parole.**

Per pensare in modo consapevole, le persone usano le parole. E i numeri e le formule, senza parole che li descrivano, di solito non hanno alcun significato per una persona. Da qui nasce un formato di dati "semplice" che, in linea di principio, dovrebbe andare bene per tutti i calcoli.

Uno degli obiettivi di questo progetto è mostrare che tutti i calcoli sensati possono essere descritti in modo univoco con questo formato di dati. O, al contrario, scoprire se esiste qualcosa che *non* può essere descritto in modo univoco così.

Nel corso degli anni l'ho verificato più e più volte, adattando ogni volta un po' il formato dei dati. Ormai da qualche anno è abbastanza stabile.

## Il problema dei numeri da soli

Un numero da solo non significa nulla. Se qualcuno scrive

    8,7

nessuno sa che cosa si intende. 8,7 di che cosa? Riferito a che cosa? Quando?

Solo le parole rendono comprensibile il numero:

    Nel 2020 la popolazione della Svizzera era di 8,7 milioni.

Qui sono le parole a portare tutto il significato. Il numero è soltanto il risultato. È proprio questa l'idea centrale del formato dei dati: **ogni valore è descritto in modo univoco da un elenco di parole.**

## Il formato dei dati in un esempio semplice

Prendiamo l'affermazione precedente. Nel formato di zukunft.com è composta da un insieme di parole e da un valore:

| Parole (descrivono il valore)                  | Valore     |
|------------------------------------------------|------------|
| Svizzera, popolazione, 2020                    | 8.700.000  |

L'ordine delle parole non conta: "2020, Svizzera, popolazione" descrive lo stesso valore. L'unica cosa che conta è che l'insieme di parole sia univoco: esiste esattamente un valore che appartiene a *questa* combinazione di parole.

Per memorizzare un secondo numero si aggiungono parole o si sostituiscono:

| Parole                                         | Valore      |
|------------------------------------------------|-------------|
| Svizzera, popolazione, 2020                    | 8.700.000   |
| Svizzera, popolazione, 2021                    | 8.770.000   |
| Germania, popolazione, 2020                    | 83.200.000  |

Per cominciare non serve altro per memorizzare un numero qualsiasi di fatti. Nessuno schema di database da definire in anticipo, nessuna colonna di tabella che prima o poi non va più bene. Solo parole e valori.

## Dalla parola alla relazione: la tripla

Alcune parole sono legate tra loro più strettamente di altre. La "Svizzera" *è un* "paese". Relazioni di questo tipo si scrivono come **tripla**: due parole collegate da una terza che indica il tipo di relazione (un predicato):

    Zurigo   (è un)   cantone
    cantone   (fa parte di)   Svizzera

In questo modo il sistema sa che un numero su "Zurigo" è anche un numero su un "cantone" e su una parte della "Svizzera". Così si può chiedere "Quante persone vivono in Svizzera?" e il sistema può sommare i valori dei singoli cantoni senza che questo sia stato programmato prima in modo fisso. La relazione sta nelle parole, non nel codice del programma.

## Dal valore al calcolo: la formula

Anche una **formula** è descritta con parole. Invece che con riferimenti a celle, come in un foglio di calcolo, si calcola con le parole:

    densità di popolazione = popolazione / superficie

Applicata alle parole "Svizzera" e "2020", il sistema cerca i valori corrispondenti (la popolazione e la superficie della Svizzera nel 2020) e calcola. Il risultato è di nuovo un valore con un insieme di parole:

| Parole                                         | Valore |
|------------------------------------------------|--------|
| Svizzera, densità di popolazione, 2020         | 211    |

E, cosa decisiva, chiunque può verificare *da dove* viene il 211: quale formula, quali valori di partenza, quali fonti. Il calcolo si può seguire passo per passo. Era questo l'obiettivo già nel 1994.

## Perché è importante per le decisioni

Se ogni numero porta con sé le proprie parole e la propria origine, anche una *decisione* basata su questi numeri diventa del tutto trasparente. Si può rendere noto quali valori, quali ipotesi e quali formule hanno portato a una conclusione, e chiunque può cambiare una singola ipotesi e vedere come si sposta il risultato.

È questo il ponte verso l'idea di decisione del progetto (vedi la pagina wiki "Decisions"): una decisione può allora essere discussa come un calcolo: non "secondo me" contro "secondo me", ma "questo valore qui a mio parere è sbagliato, ed ecco perché".

## La differenza rispetto a "lo dice l'IA"

Un chatbot di oggi dà una risposta, ma non si può verificare come ci è arrivato. Qui è il contrario: il sistema non fornisce nulla di cui non possa rendere conto. Ogni valore si può ricondurre alle sue parole, alle sue fonti e alla sua formula. La macchina deve facilitare il pensiero umano, non sostituirlo.

Perché un chatbot, per come è concepito, non può garantire lo stesso risultato per una domanda complessa, e le risposte ad altre domande comuni, si trovano nelle [domande frequenti](faq_it.md).

## Da dove cominciare

**Panoramica dei concetti:**

- **L'idea completa:** il [documento concettuale](concept_paper_it.md) unisce il velo di ignoranza di Rawls, il metodo Delphi in tempo reale e il Giant Global Graph in una procedura per decisioni eque e basate sui fatti.
- **L'articolo pubblicato:** [Implementing the Categorical Imperative in Practice](https://zenodo.org/records/21315000) su Zenodo, la versione lunga del documento concettuale con un DOI per le citazioni.
- **L'idea in breve:** il [concetto](concept_it.md): perché i numeri senza parole sono inutili e perché non si usa RDF puro.
- **Domande comuni:** le [domande frequenti](faq_it.md), ad es. perché tutto questo non può essere fatto semplicemente da un chatbot di IA.

**Il formato dei dati in dettaglio:**

- **Gli elementi di base:** il documento sulle [frasi](phrases.md) spiega il concetto centrale di *frase* (una parola o una tripla).
- **Il formato di scambio:** il documento sul [JSON di scambio](exchange_json.md) mostra come parole, triple, formule e valori vengono memorizzati in JSON, utile se vuole provare con esempi Suoi.
- **Installazione:** la [guida all'installazione](install.md), se vuole installare il sistema in locale.

**La logica delle decisioni:**

- La pagina wiki [Decisions](https://github.com/zukunft/zukunft.com/wiki/Decisions) spiega come numeri verificabili diventano decisioni verificabili (parola chiave "happy time points").

**Partecipare:** domande, critiche ed esempi concreti che *non* si possono rappresentare bene sono particolarmente benvenuti, perché sono proprio questi casi a mettere alla prova se il formato dei dati è davvero abbastanza generale.

---

*Se in questa descrizione qualcosa resta poco chiaro, è più probabile che sia un difetto della descrizione che di chi legge. Le indicazioni sul punto in cui si perde il filo sono l'aiuto più grande per il progetto.*
