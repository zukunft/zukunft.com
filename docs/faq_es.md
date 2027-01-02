# preguntas frecuentes

## ¿Qué es zukunft.com?

Un programa para calcular con palabras. Cada número se describe con un conjunto de palabras, p. ej.
"Suiza, población, 2020" para 8,7 millones, y cada fórmula se escribe con palabras en lugar de
referencias a celdas, p. ej. "densidad de población = población / superficie". El resultado de
una fórmula es, de nuevo, un número con sus palabras, así que cualquiera puede seguir de dónde sale.
La introducción en lenguaje sencillo es [La idea detrás de zukunft.com](idea_and_intro_es.md).

## ¿No puede hacer esto un chatbot de IA basado en un LLM?

No con la misma garantía. Un chatbot LLM crea su respuesta a partir de miles de millones de pesos y
de un paso de muestreo que elige la siguiente palabra según su probabilidad. Para una pregunta
sencilla, la respuesta suele ser correcta, pero para una pregunta compleja que depende de muchos
números y supuestos, el chatbot, por su propio concepto, nunca puede asegurar que volverá a dar
el mismo resultado al 100 %: otra formulación de la pregunta, una versión nueva del modelo o
simplemente la siguiente ejecución pueden cambiar la respuesta, y nadie puede mostrar paso a paso
por qué la respuesta es la que es.

zukunft.com funciona al revés. Introducir los datos necesarios puede ser más lento, porque cada
valor, cada palabra y cada fórmula se tiene que introducir o importar una vez. Pero cuando todos los
datos están dentro, el resultado es siempre el mismo. Un resultado solo cambia si alguien cambia un
valor o una fórmula a propósito, y cada uno de esos cambios se anota en el registro de cambios con el
usuario y la hora, de modo que se pueden comparar el resultado antiguo y el nuevo, y una persona
puede leer cada paso del cálculo.

Ambos pueden trabajar juntos: un chatbot puede ayudar a encontrar o introducir datos, y zukunft.com
guarda los datos y calcula el resultado de forma reproducible.

## ¿Por qué se usan palabras y no solo números?

Un número solo no tiene significado: "8,7" no dice nada hasta que se añaden las palabras "Suiza,
población, 2020, millones". En zukunft.com las palabras llevan el significado y el número es solo
el valor, así que un valor se puede encontrar, combinar y calcular por sus palabras. El orden de las
palabras no importa; un conjunto de palabras nombra exactamente un valor.

## ¿Cuál es la diferencia con una hoja de cálculo?

Una fórmula de una hoja de cálculo apunta a celdas, p. ej. `=B2/C2`, y pierde su significado cuando
se reorganiza la tabla. Una fórmula de zukunft.com nombra palabras, p. ej. "población / superficie",
así que se puede usar para cada país y cada año que tenga los valores necesarios, sin copiar la fórmula.
Las relaciones entre palabras, p. ej. "Zúrich (es un) cantón" y "cantón (es parte de)
Suiza", también son datos, así que una suma de los cantones no necesita código de programa adicional.

## ¿Puedo ver de dónde sale un resultado?

Sí. Cada resultado nombra su fórmula, los valores usados y sus fuentes, y cada valor nombra
sus palabras y su fuente. El sistema no muestra nada que no pueda explicar.

## ¿Qué pasa si no estoy de acuerdo con un número?

Cada usuario puede cambiar un valor, una palabra o una fórmula para sí mismo sin cambiarlos para los
demás. Así un desacuerdo se vuelve concreto: no "a mí me parece" contra "a mí me parece", sino "este
valor es incorrecto en mi opinión, y este es el motivo".

## ¿Se intercambian los datos con otros sistemas?

Sí, los datos se pueden importar y exportar como JSON ([JSON de intercambio](exchange_json.md)) y una
palabra se puede vincular a un sistema externo como [Wikidata](https://www.wikidata.org/).

## ¿Por qué el sistema es tan lento?

Esta versión alfa funciona en un solo servidor. Existe un concepto para una instalación con varios
servidores ([estructura de servidores](server_structure.md)), pero todavía no se ha construido. Usted puede ayudar
contribuyendo al [repositorio en GitHub](https://github.com/zukunft/zukunft.com) o
apoyando el proyecto con una donación a zukunft.com AG, IBAN CH20 0900 0000 8927 4297 2.

## ¿Están seguros mis datos?

Si no se indica lo contrario, todo lo que introduce en el sistema es público por definición bajo la
[licencia CC0](https://creativecommons.org/publicdomain/zero/1.0/). Sus datos personales, como
su dirección de correo electrónico y su contraseña, se mantienen privados, pero esta es una versión
alfa, así que no se pueden excluir por completo errores del programa. La contraseña se guarda solo como
hash, así que al menos la contraseña en sí debería estar segura. Como zukunft.com es software de código
abierto, usted mismo puede comprobar el código, y cualquier aviso de un problema es bienvenido como
[incidencia en GitHub](https://github.com/zukunft/zukunft.com/issues).

## ¿Por qué no veo ningún mensaje de "aceptar todas las cookies"?

Este programa usa únicamente la cookie técnica de sesión y no hace ningún seguimiento oculto ni
ninguna comunicación externa. Por supuesto, todos sus cambios figuran en el registro de cambios
público, para que otros usuarios puedan ver el motivo de un cambio.

## ¿Cómo puedo crear una calculadora nueva?

Una forma es elegir una calculadora parecida al caso que quiere crear, exportar sus
parámetros como JSON en el editor de calculadoras, p. ej. en el
[editor de calculadoras del ejemplo fotovoltaico](https://www.zukunft.com/http/view.php?m=calculator_editor&p=example%20PV%20installation),
y pedir a cualquier chatbot LLM que cree un JSON parecido para
la calculadora que desea. El formato de este JSON se describe en [estructura del JSON](json_structure.md).
Importe el JSON nuevo en el editor de calculadoras y ajuste allí la calculadora a mano, o pida
al chatbot que adapte el JSON.

## ¿Cómo puedo probarlo?

La instalación en un sistema Debian o con Docker se describe en el
[README](../README.md) y en la [guía de instalación](install.md).

## ¿Cómo puedo ayudar?

Las preguntas, las críticas y, sobre todo, los ejemplos concretos que no se puedan describir bien con
palabras, valores y fórmulas son bienvenidos, porque esos casos ponen a prueba si el formato de datos es
lo bastante general. En [La idea detrás de zukunft.com](idea_and_intro_es.md) se explica por dónde empezar.
