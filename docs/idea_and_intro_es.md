# La idea de zukunft.com:
# Calcular con palabras

## Cómo empezó

En 1994 me escribí un programa de "IA" y le pregunté cómo podía ganar dinero. La respuesta fue: "Aprovéchate de los miedos de la gente." La respuesta me asustó, así que dejé de desarrollar el programa y me dediqué a escribir otro cuyas respuestas las personas pudieran seguir paso a paso.

Esa es la idea que hay detrás de zukunft.com: **calcular con palabras.**

Para pensar de forma consciente, las personas usan palabras. Y los números y las fórmulas, sin palabras que los describan, normalmente no significan nada para una persona. De ahí se deduce un formato de datos "sencillo" que, en principio, debería servir para todos los cálculos.

Uno de los objetivos de este proyecto es mostrar que todos los cálculos con sentido se pueden describir de forma inequívoca con este formato de datos. O, al revés: averiguar si hay algo que *no* se pueda describir así de forma inequívoca.

A lo largo de los años lo he probado una y otra vez, y cada vez he ajustado un poco el formato de datos. Desde hace unos años es bastante estable.

## El problema de los números solos

Un número por sí solo no significa nada. Si alguien escribe

    8,7

nadie sabe a qué se refiere. ¿8,7 de qué? ¿De qué cosa? ¿Cuándo?

Solo las palabras hacen comprensible el número:

    La población de Suiza en 2020 era de 8,7 millones.

Aquí las palabras llevan todo el significado. El número es solo el resultado. Esta es exactamente la idea central del formato de datos: **cada valor se describe de forma inequívoca mediante una lista de palabras.**

## El formato de datos en un ejemplo sencillo

Tomemos la afirmación anterior. En el formato de zukunft.com consta de un conjunto de palabras y un valor:

| Palabras (describen el valor)                  | Valor      |
|------------------------------------------------|------------|
| Suiza, población, 2020                         | 8.700.000  |

El orden de las palabras no importa: "2020, Suiza, población" describe el mismo valor. Lo único que importa es que el conjunto de palabras sea inequívoco: hay exactamente un valor que corresponde a *esta* combinación de palabras.

Para guardar un segundo número, se añaden palabras o se cambian por otras:

| Palabras                                       | Valor       |
|------------------------------------------------|-------------|
| Suiza, población, 2020                         | 8.700.000   |
| Suiza, población, 2021                         | 8.770.000   |
| Alemania, población, 2020                      | 83.200.000  |

De momento no hace falta nada más para guardar cualquier cantidad de datos. Ningún esquema de base de datos que haya que definir de antemano, ninguna columna de tabla que en algún momento deje de encajar. Solo palabras y valores.

## De la palabra a la relación: el triple

Algunas palabras están más unidas entre sí que otras. "Suiza" *es un* "país". Estas relaciones se escriben como un **triple**: dos palabras unidas por una tercera que indica el tipo de relación (un predicado):

    Zúrich   (es un)   cantón
    cantón   (es parte de)   Suiza

Así el sistema sabe que un número sobre "Zúrich" es también un número sobre un "cantón" y sobre una parte de "Suiza". Por eso se puede preguntar "¿Cuántas personas viven en Suiza?" y el sistema puede sumar los valores de cada cantón sin que eso esté programado de antemano. La relación está en las palabras, no en el código del programa.

## Del valor al cálculo: la fórmula

Una **fórmula** se describe, de nuevo, con palabras. En lugar de usar referencias a celdas como en una hoja de cálculo, se calcula con palabras:

    densidad de población = población / superficie

Aplicada a las palabras "Suiza" y "2020", el sistema busca los valores correspondientes (la población y la superficie de Suiza en 2020) y calcula. El resultado es, de nuevo, un valor con un conjunto de palabras:

| Palabras                                       | Valor  |
|------------------------------------------------|--------|
| Suiza, densidad de población, 2020             | 211    |

Y lo decisivo: cualquiera puede comprobar *de dónde* sale ese 211, es decir, qué fórmula, qué valores de entrada y qué fuentes. El cálculo se puede seguir paso a paso. Ese era el objetivo ya en 1994.

## Por qué esto importa para las decisiones

Si cada número lleva consigo sus palabras y su origen, también una *decisión* basada en esos números se vuelve totalmente transparente. Se puede mostrar qué valores, qué supuestos y qué fórmulas han llevado a una conclusión, y cualquiera puede cambiar un solo supuesto y ver cómo varía el resultado.

Este es el puente hacia la idea de decisión del proyecto (véase la página "Decisiones" de la wiki): una decisión se puede discutir entonces como un cálculo; no "a mí me parece" contra "a mí me parece", sino "este valor es incorrecto en mi opinión, y este es el motivo".

## La diferencia con "lo dice la IA"

Un chatbot actual da una respuesta, pero no se puede comprobar cómo ha llegado a ella. Aquí es al revés: el sistema no muestra nada que no pueda explicar. Cada valor se puede rastrear hasta sus palabras, sus fuentes y su fórmula. La máquina debe facilitar el pensamiento humano, no sustituirlo.

En las [preguntas frecuentes](faq_es.md) se explica por qué un chatbot, por su propio concepto, no puede garantizar el mismo resultado para una pregunta compleja, y se responden otras preguntas habituales.

## Por dónde empezar

**Visión general del concepto:**

- **La idea completa:** El [documento conceptual](concept_paper_es.md) une el velo de la ignorancia de Rawls, el método Delphi en tiempo real y el Giant Global Graph en un procedimiento para tomar decisiones justas y basadas en la evidencia.
- **El artículo publicado:** [Implementing the Categorical Imperative in Practice](https://zenodo.org/records/21315000) en Zenodo: la versión larga del documento conceptual, con un DOI para citarla.
- **La idea en pocas palabras:** el [concepto](concept_es.md): por qué los números sin palabras no sirven de nada y por qué no se usa RDF puro.
- **Preguntas habituales:** las [preguntas frecuentes](faq_es.md), p. ej. por qué esto no lo puede hacer sin más un chatbot de IA.

**El formato de datos en detalle:**

- **Los elementos básicos:** el documento sobre las [frases](phrases.md) explica la noción central de *frase* (una palabra o un triple).
- **El formato de intercambio:** el documento sobre el [JSON de intercambio](exchange_json.md) muestra cómo se guardan las palabras, los triples, las fórmulas y los valores en JSON; es útil si quiere probar sus propios ejemplos.
- **Instalación:** la [guía de instalación](install.md), si quiere instalar el sistema en su propio equipo.

**La lógica de decisión:**

- La página [Decisiones](https://github.com/zukunft/zukunft.com/wiki/Decisions) de la wiki explica cómo unos números que se pueden seguir se convierten en decisiones que se pueden seguir (palabra clave "happy time points").

**Participar:** Las preguntas, las críticas y los ejemplos concretos que *no* se puedan representar bien son especialmente bienvenidos, porque son precisamente esos casos los que ponen a prueba si el formato de datos es de verdad lo bastante general.

---

*Si algo de esta descripción no queda claro, lo más probable es que sea un defecto de la descripción y no del lector. Lo que más ayuda al proyecto es que nos indiquen en qué punto se pierde el hilo.*
