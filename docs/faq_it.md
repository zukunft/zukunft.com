# domande frequenti

## Che cos'è zukunft.com?

Un programma per calcolare con le parole. Ogni numero è descritto da un insieme di parole, ad es.
"Svizzera, popolazione, 2020" per 8,7 milioni, e ogni formula è scritta con parole
invece che con riferimenti a celle, ad es. "densità di popolazione = popolazione / superficie". Il risultato di
una formula è di nuovo un numero con le sue parole, quindi chiunque può capire da dove viene.
L'introduzione in parole semplici è [L'idea alla base di zukunft.com](idea_and_intro_it.md).

## Non può farlo un chatbot di IA basato su un LLM?

Non con la stessa garanzia. Un chatbot LLM crea la sua risposta da miliardi di pesi e da
un passo di campionamento che sceglie la parola successiva in base alla probabilità. Per una domanda semplice la risposta è
spesso giusta, ma per una domanda complessa, che dipende da molti numeri e molte ipotesi, il
chatbot per come è concepito non può mai assicurare di dare di nuovo al 100% lo stesso risultato: una
formulazione diversa della domanda, una nuova versione del modello o semplicemente l'esecuzione successiva possono cambiare la risposta, e
nessuno può mostrare passo per passo perché la risposta è quella che è.

zukunft.com funziona al contrario. Inserire i dati necessari può richiedere più tempo, perché ogni
valore, ogni parola e ogni formula devono essere inseriti o importati una volta. Ma quando tutti i dati ci sono, il
risultato è sempre lo stesso. Un risultato cambia solo se qualcuno cambia di proposito un valore o una
formula, e ogni modifica di questo tipo viene scritta nel registro delle modifiche con l'utente e l'ora, in modo che
il vecchio e il nuovo risultato possano essere confrontati e ogni passo del calcolo possa essere letto da una
persona.

Le due cose possono funzionare insieme: un chatbot può aiutare a trovare o inserire i dati, e zukunft.com conserva i
dati e calcola il risultato in modo riproducibile.

## Perché si usano le parole e non solo i numeri?

Un numero da solo non ha significato: "8,7" non dice nulla finché non si aggiungono le parole "Svizzera, popolazione,
2020, milioni". In zukunft.com sono le parole a portare il significato e il numero è solo
il valore, quindi un valore può essere trovato, combinato e calcolato tramite le sue parole. L'ordine delle
parole non conta; un insieme di parole indica esattamente un valore.

## Qual è la differenza rispetto a un foglio di calcolo?

Una formula di un foglio di calcolo rimanda a celle, ad es. `=B2/C2`, e perde il suo significato quando la tabella
viene ristrutturata. Una formula di zukunft.com indica parole, ad es. "popolazione / superficie", quindi può essere usata
per ogni paese e ogni anno che ha i valori necessari, senza copiare la formula.
Anche le relazioni tra le parole, ad es. "Zurigo (è un) cantone" e "cantone (fa parte di)
Svizzera", sono dati, quindi una somma sui cantoni non richiede altro codice di programma.

## Posso vedere da dove viene un risultato?

Sì. Ogni risultato indica la sua formula, i valori usati e le loro fonti, e ogni valore indica
le sue parole e la sua fonte. Il sistema non mostra nulla di cui non possa rendere conto.

## Che cosa succede se non sono d'accordo con un numero?

Ogni utente può cambiare un valore, una parola o una formula per sé, senza cambiarli per gli
altri. Così un disaccordo diventa concreto: non "secondo me" contro "secondo me", ma "questo valore
a mio parere è sbagliato, ed ecco perché".

## I dati vengono scambiati con altri sistemi?

Sì, i dati possono essere importati ed esportati in formato JSON ([JSON di scambio](exchange_json.md)) e una
parola può essere collegata a un sistema esterno come [Wikidata](https://www.wikidata.org/).

## Perché il sistema è così lento?

Questa versione alfa gira su un solo server. Esiste un concetto per una configurazione con più
server ([struttura dei server](server_structure.md)), ma non è ancora stato realizzato. Può dare una mano
contribuendo al [repository su GitHub](https://github.com/zukunft/zukunft.com) oppure
sostenendo il progetto con una donazione a zukunft.com AG, IBAN CH20 0900 0000 8927 4297 2.

## I miei dati sono al sicuro?

Se non è indicato diversamente, tutto ciò che inserisce nel sistema è per definizione pubblico secondo la
[licenza CC0](https://creativecommons.org/publicdomain/zero/1.0/). I Suoi dati personali, come
l'indirizzo e-mail e la password, restano privati, ma questa è una versione alfa, quindi non si possono
escludere del tutto errori del programma. La password viene memorizzata solo come hash, quindi almeno la
password stessa dovrebbe essere al sicuro. Poiché zukunft.com è un software open source, può controllare
il codice di persona, e ogni segnalazione di un problema è benvenuta come
[issue su GitHub](https://github.com/zukunft/zukunft.com/issues).

## Perché non vedo un messaggio "accetta tutti i cookie"?

Questo programma usa soltanto l'unico cookie tecnico di sessione e non effettua alcun tracciamento nascosto né alcuna
comunicazione esterna. Naturalmente tutte le Sue modifiche sono incluse nel registro pubblico delle modifiche, in modo
che gli altri utenti possano vedere il motivo di una modifica.

## Come posso creare un nuovo calcolatore?

Un modo è scegliere un calcolatore simile al caso che vuole creare, esportarne i
parametri in formato JSON nell'editor del calcolatore, ad es.
nell'[editor del calcolatore dell'esempio fotovoltaico](https://www.zukunft.com/http/view.php?m=calculator_editor&p=example%20PV%20installation),
e chiedere a un qualsiasi chatbot LLM di creare un JSON simile per
il calcolatore desiderato. Il formato di questo JSON è descritto nella [struttura del JSON](json_structure.md).
Importi il nuovo JSON nell'editor del calcolatore e perfezioni lì il calcolatore a mano, oppure chieda
al chatbot di adattare il JSON.

## Come posso provarlo?

L'installazione su un sistema Debian o con Docker è descritta nel
[README](../README.md) e nella [guida all'installazione](install.md).

## Come posso aiutare?

Domande, critiche e soprattutto esempi concreti che non si possono descrivere bene con
parole, valori e formule sono benvenuti, perché questi casi mettono alla prova se il formato dei dati è
abbastanza generale. Per sapere da dove cominciare, vedi [L'idea alla base di zukunft.com](idea_and_intro_it.md).
