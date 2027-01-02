# Concepto

Una idea es tener un concepto "todo en uno" para los cálculos y las decisiones.
Para calcular se necesitan números, pero para las personas los números sin palabras son casi inútiles,
por eso todos los números están vinculados a una lista de palabras. Las palabras pueden tener más de un significado y
para indicar cuál es el relevante se usan triples con sujeto, predicado y objeto.

## ¿Por qué no usar RDF puro?

El [RDF del W3C](https://www.w3.org/RDF/) parece tener la desventaja de que los números se asignan mediante una propiedad, lo que implica que
el número de propiedades puede ser alto y eso puede requerir mucho espacio de almacenamiento (p. ej. https://www.wikidata.org/wiki/Wikidata:Property_proposal/number_of_comments_per_day)

## Los documentos del proyecto

Los documentos siguientes están ordenados desde la idea general hasta los detalles del código, para que quien quiera
saber cómo funciona zukunft.com, y quizá empezar a programar, pueda leerlos de arriba abajo.
La instalación de un sistema de desarrollo se describe en el [README](../README.md) del proyecto.

### La idea

#### La idea detrás de zukunft.com

La introducción en lenguaje sencillo: por qué zukunft.com calcula con palabras, qué es una palabra, un triple, un valor y
una fórmula, y dónde seguir leyendo. Véase [idea e introducción](idea_and_intro_es.md).

#### Preguntas frecuentes

Respuestas breves a las primeras preguntas, p. ej. por qué un chatbot LLM no puede hacer lo mismo y cómo se pueden
importar y exportar los datos. Véanse las [preguntas frecuentes](faq_es.md).

### Los documentos de fondo

#### Delphi en tiempo real basado en el Giant Global Graph

El documento que combina el velo de la ignorancia de John Rawls, el método Delphi en tiempo real y la web semántica
en un método para tomar decisiones justas y basadas en la evidencia, que es el objetivo a largo plazo de zukunft.com.
Véase el [documento conceptual](concept_paper_es.md).

#### Aplicar el imperativo categórico en la práctica

Un documento de trabajo que aplica el imperativo categórico y la regla de oro a diez ámbitos políticos, desde la
desinformación hasta la protección del clima, como ejemplos de las decisiones que zukunft.com debería apoyar.
Véase el [documento conceptual largo](concept_paper_long_en.md).

### El modelo de datos

#### Frases

Una frase es una palabra o un triple; este breve documento enumera los cuatro niveles en los que se puede asignar
una función a una frase. Véase [frases](phrases.md).

#### El JSON de intercambio

El formato JSON que usan los pods para intercambiar datos y que se usa para la importación y la exportación, con un
ejemplo completo de todas las secciones principales. Véase [JSON de intercambio](exchange_json.md).

#### El JSON del editor de calculadoras

El JSON de una página de calculadora, que el frontend obtiene con la petición phraseData y que el editor de
calculadoras exporta e importa. Véase [estructura del JSON](json_structure.md).

#### El entorno de pruebas del usuario para la importación

Cómo se combina la importación del mismo objeto por parte de muchos usuarios, para que cada usuario vea el valor
"mejor conocido", y qué funciones del código detectan un objeto similar o igual. Véase [importación en el entorno de pruebas del usuario](user_sandbox_import.md).

#### Las funciones matemáticas

Las funciones que puede usar una fórmula y los lugares donde se calcula un resultado, incluidos los casos límite
en los que estos cálculos difieren; generado por la ejecución de las pruebas. Véase [matemáticas](math.md).

#### De términos a SPARQL

El concepto para traducir las palabras de una petición, p. ej. "montaña por país", a una consulta SPARQL, de modo que el
frontend de zukunft.com se pueda usar para un servidor RDF. Véase [de términos a SPARQL](terms_to_sparql.md).

### El frontend

#### Usabilidad y diseño

Las reglas de diseño que siguen todas las vistas y todos los flujos de trabajo, p. ej. que un clic en un enlace muestra más información.
Véase [usabilidad y diseño](usability_and_design.md).

#### Vistas del sistema

Las páginas que el sistema usa para las funciones de añadir, cambiar y eliminar, que un usuario no puede cambiar, y
la lista de las vistas del sistema. Véase [vistas del sistema](system%20views.md).

#### Cambiar una vista del sistema

Los pasos para cambiar una vista del sistema, desde el archivo JSON hasta la base de datos y los recursos de prueba actualizados.
Véase [cambiar vistas del sistema](change_system_views.md).

#### Crear una tabla

Una guía paso a paso para usuarios que crea la tabla de las soluciones para el calentamiento global con su
ganancia potencial, su esfuerzo inicial y su relación de recompensa. Véase [creación de una tabla](table_creation.md).

#### Seguridad

Un tutorial previsto sobre la seguridad de zukunft.com. Véase [seguridad](tutorial/security.md).

### El código

#### Directrices de programación

El proceso para una función nueva, desde la prueba unitaria hasta el commit, y las reglas para el código de este proyecto.
Véase [directrices del código](code_guidelines.md).

#### Funciones principales

Las funciones principales que tiene cada objeto del backend, p. ej. para guardar y asignar la fila de la base de datos,
el JSON de la API y el JSON de importación. Véase [funciones principales](main_functions.md).

#### Objetos

Las secciones que la mayoría de los objetos tienen en el mismo orden, para que una función se encuentre en el mismo lugar en
cada clase. Véase [objetos del código](code_objects.md).

#### Todos los objetos

El árbol generado de todas las clases con una breve descripción de cada una. Véase [todos los objetos del código](code_objects_all.md).

#### Todas las funciones

La lista generada de todas las funciones por clase y las secciones que se esperan pero faltan.
Véase [todas las funciones del código](code_functions_all.md).

#### Excepciones de nombres de objetos

La lista generada de las variables globales y de los nombres permitidos como excepción a las reglas de nomenclatura.
Véase [excepciones de nombres de objetos del código](code_object_name_exceptions.md).

#### Excepciones de mensajes al usuario

La lista generada de los lugares que crean su propio mensaje al usuario y por qué cada uno de ellos lo necesita.
Véase [excepciones de mensajes al usuario en el código](code_user_message_exceptions.md).

#### Cobertura de las pruebas unitarias

El recuento generado de las pruebas unitarias por función y las funciones a las que ningún código llama.
Véase [cobertura de las pruebas del código](code_test_coverage.md).

### Instalación, pruebas y despliegue

#### Instalación

Cómo reparar una instalación de desarrollo, p. ej. volviendo a crear la base de datos. Véase [instalación](install.md).

#### Despliegue

Los pasos desde una incidencia hasta la fusión en la rama de desarrollo, incluido el orden recomendado de las
pruebas. Véase [despliegue](deployment.md).

#### Proceso de compilación

El proceso automático previsto desde la prueba completa de la rama de desarrollo hasta los pods de producción.
Véase [proceso de compilación](build_process.md).

#### Estructura de servidores

Las cinco capas de servidores del pod zukunft.com, desde el balanceador de carga hasta los servidores de base de datos, para que cada
capa pueda crecer añadiendo servidores. Véase [estructura de servidores](server_structure.md).

### Hallazgos y tareas pendientes

#### Hallazgos en los JSON

La lista generada de los hallazgos de la validación de los JSON por archivo de importación. Véase [hallazgos en los JSON](json_findings.md).

#### Hallazgos de los id fijados

La comparación generada de los id de prueba fijados con la base de datos después del restablecimiento.
Véase [hallazgos de los id fijados](pinned_id_findings.md).

#### Notas de tareas pendientes

Las notas de las tareas pendientes para las que todavía hay que crear una incidencia. Véase [tareas pendientes](todo.md).
