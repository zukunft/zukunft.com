# Concetto

Un'idea è avere un concetto "tutto in uno" per i calcoli e le decisioni.
Per calcolare servono i numeri, ma per le persone i numeri senza parole sono piuttosto inutili,
quindi tutti i numeri sono collegati a un elenco di parole. Le parole possono avere più di un significato e
per precisare quale significato è quello giusto si usano triple con soggetto, predicato e oggetto.

## Perché non usare RDF puro?

[W3C RDF](https://www.w3.org/RDF/) sembra avere lo svantaggio che i numeri vengono assegnati con una proprietà, il che implica che
il numero di proprietà può essere elevato e questo può portare a un grande consumo di memoria (ad es. https://www.wikidata.org/wiki/Wikidata:Property_proposal/number_of_comments_per_day)

## I documenti del progetto

I documenti che seguono sono ordinati dall'idea generale ai dettagli del codice, in modo che chi vuole
sapere come funziona zukunft.com, e magari vuole iniziare a programmare, possa leggerli dall'alto in basso.
L'installazione di un sistema di sviluppo è descritta nel [README](../README.md) del progetto.

### L'idea

#### L'idea alla base di zukunft.com

L'introduzione in parole semplici: perché zukunft.com calcola con le parole, che cosa sono una parola, una tripla, un valore e una
formula e dove continuare a leggere. Vedi [idea e introduzione](idea_and_intro_it.md).

#### Domande frequenti

Risposte brevi alle prime domande, ad es. perché un chatbot LLM non può fare lo stesso e come si possono
importare ed esportare i dati. Vedi [domande frequenti](faq_it.md).

### I documenti di approfondimento

#### Delphi in tempo reale basato sul Giant Global Graph

Il documento che unisce il velo di ignoranza di John Rawls, il metodo Delphi in tempo reale e il web semantico
in un metodo per decisioni eque e basate sui fatti, che è l'obiettivo a lungo termine di zukunft.com.
Vedi [documento concettuale](concept_paper_it.md).

#### Implementing the Categorical Imperative in Practice

Un documento di lavoro che applica l'imperativo categorico e la regola d'oro a dieci ambiti politici, dalla
disinformazione alla protezione del clima, come esempi delle decisioni che zukunft.com dovrebbe sostenere.
Vedi [versione lunga del documento concettuale](concept_paper_long_en.md).

### Il modello dei dati

#### Frasi

Una frase è una parola oppure una tripla; questo breve documento elenca i quattro livelli ai quali una funzionalità può
essere assegnata a una frase. Vedi [frasi](phrases.md).

#### Il JSON di scambio

Il formato JSON che i pod usano per scambiarsi i dati e che serve per l'importazione e l'esportazione, con un esempio
completo di tutte le sezioni principali. Vedi [JSON di scambio](exchange_json.md).

#### Il JSON dell'editor del calcolatore

Il JSON di una pagina del calcolatore, che il frontend riceve con la richiesta phraseData e che l'editor del calcolatore
esporta e importa. Vedi [struttura del JSON](json_structure.md).

#### La sandbox dell'utente per l'importazione

Come viene unita l'importazione dello stesso oggetto da parte di molti utenti, in modo che ogni utente veda il valore "più attendibile",
e quali funzioni del codice riconoscono un oggetto simile o uguale. Vedi [importazione nella sandbox dell'utente](user_sandbox_import.md).

#### Le funzioni matematiche

Le funzioni che una formula può usare e i punti in cui viene calcolato un risultato, compresi i casi limite
in cui questi calcoli differiscono; generato dall'esecuzione dei test. Vedi [matematica](math.md).

#### Dai termini a SPARQL

Il concetto per tradurre le parole di una richiesta, ad es. "montagna per paese", in una query SPARQL, in modo che il
frontend di zukunft.com possa essere usato per un server RDF. Vedi [dai termini a SPARQL](terms_to_sparql.md).

### Il frontend

#### Usabilità e design

Le regole di design che tutte le viste e tutti i flussi di lavoro seguono, ad es. che un clic su un link mostra più informazioni.
Vedi [usabilità e design](usability_and_design.md).

#### Viste di sistema

Le pagine che il sistema usa per le funzioni di aggiunta, modifica ed eliminazione, che un utente non può cambiare, e
l'elenco delle viste di sistema. Vedi [viste di sistema](system%20views.md).

#### Modificare una vista di sistema

I passi per modificare una vista di sistema, dal file JSON al database e alle risorse di test aggiornati.
Vedi [modificare le viste di sistema](change_system_views.md).

#### Creare una tabella

Una guida passo per passo per gli utenti che crea la tabella delle soluzioni al riscaldamento globale con il loro
guadagno potenziale, lo sforzo iniziale e il rapporto di rendimento. Vedi [creazione di una tabella](table_creation.md).

#### Sicurezza

Un tutorial previsto sulla sicurezza di zukunft.com. Vedi [sicurezza](tutorial/security.md).

### Il codice

#### Linee guida per il codice

Il processo per una nuova funzionalità, dal test unitario al commit, e le regole per il codice di questo progetto.
Vedi [linee guida per il codice](code_guidelines.md).

#### Funzioni principali

Le funzioni principali di ogni oggetto del backend, ad es. per la memorizzazione e la mappatura della riga del database,
il JSON dell'API e il JSON di importazione. Vedi [funzioni principali](main_functions.md).

#### Oggetti

Le sezioni che la maggior parte degli oggetti ha nello stesso ordine, in modo che una funzione si trovi nello stesso punto in
ogni classe. Vedi [oggetti del codice](code_objects.md).

#### Tutti gli oggetti

L'albero generato di tutte le classi con una breve descrizione di ciascuna. Vedi [tutti gli oggetti del codice](code_objects_all.md).

#### Tutte le funzioni

L'elenco generato di tutte le funzioni per classe e delle sezioni che sono previste ma mancano.
Vedi [tutte le funzioni del codice](code_functions_all.md).

#### Eccezioni per i nomi degli oggetti

L'elenco generato delle variabili globali e dei nomi ammessi come eccezione alle regole di denominazione.
Vedi [eccezioni per i nomi degli oggetti del codice](code_object_name_exceptions.md).

#### Eccezioni per i messaggi all'utente

L'elenco generato dei punti che creano un proprio messaggio all'utente e del perché ciascuno ne ha bisogno.
Vedi [eccezioni per i messaggi all'utente nel codice](code_user_message_exceptions.md).

#### Copertura dei test unitari

Il conteggio generato dei test unitari per funzione e delle funzioni che nessun codice chiama.
Vedi [copertura dei test del codice](code_test_coverage.md).

### Installazione, test e distribuzione

#### Installazione

Come riparare un'installazione di sviluppo, ad es. ricreando il database. Vedi [installazione](install.md).

#### Distribuzione

I passi da una segnalazione (issue) al merge nel ramo di sviluppo, compreso l'ordine consigliato dei
test. Vedi [distribuzione](deployment.md).

#### Processo di build

Il processo automatico previsto, dal test completo del ramo di sviluppo ai pod di produzione.
Vedi [processo di build](build_process.md).

#### Struttura dei server

I cinque livelli di server del pod zukunft.com, dal bilanciatore di carico ai server del database, in modo che ogni
livello possa crescere aggiungendo server. Vedi [struttura dei server](server_structure.md).

### Riscontri e attività aperte

#### Riscontri sui JSON

L'elenco generato dei riscontri della validazione dei JSON per file di importazione. Vedi [riscontri sui JSON](json_findings.md).

#### Riscontri sugli ID fissati

Il confronto generato tra gli ID di test fissati e il database dopo il ripristino.
Vedi [riscontri sugli ID fissati](pinned_id_findings.md).

#### Note TODO

Le note sulle attività aperte per le quali deve ancora essere creata una segnalazione (issue). Vedi [note TODO](todo.md).
