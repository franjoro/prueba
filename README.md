# Prueba técnica – Agenda con Laravel

## Contexto

El objetivo de esta prueba técnica es evaluar tu capacidad para desarrollar una **agenda con Laravel**, diseñando una base de datos con entidades relacionadas, integrando una API externa y creando una interfaz funcional.

La prueba debe abordarse como si fuera una **feature real dentro de un proyecto existente**.

---

## Entorno de desarrollo

El proyecto incluye Docker, Xdebug y una base de datos MySQL. Consulta [README-LARAVEL.md](README-LARAVEL.md) para las instrucciones de puesta en marcha.

### Depuración con Xdebug

Xdebug está incluido y configurado en la imagen de desarrollo. Para utilizarlo en VS Code:

1. Abre la raíz del repositorio e instala la extensión **PHP Debug** (`xdebug.php-debug`).
2. Selecciona **Listen for Xdebug** en la sección Ejecutar y depurar.
3. Inicia la depuración, añade puntos de ruptura y abre la aplicación.

La configuración compartida escucha en el puerto **9003**. Comprueba que otra aplicación no esté utilizando ese puerto.

### Acceso con MySQL Workbench

Con los contenedores en marcha, ya está configurada la conexión a la base de datos.

---

## Requisitos generales

- El desarrollo debe realizarse en una **rama independiente**.
- Se valorará la **limpieza del código**, la **organización**, las **buenas prácticas de Git** y la claridad de la solución.
- El código debe ser mantenible, legible y tener una estructura coherente.
- No es obligatorio completar todos los puntos, pero sí justificar las decisiones técnicas si fuese necesario.

---

## 1. Gestión de Git

### Rama de trabajo

Crea una **rama nueva** para la prueba técnica, tratándola como una funcionalidad independiente.

- El nombre de la rama queda a tu criterio.
- Debe seguir una nomenclatura clara y profesional.

### Commits

Se valorará especialmente:

- Commits pequeños y coherentes.
- Mensajes descriptivos y claros.
- Separación lógica de cambios.

---

## 2. Modelado de dominio

### Registro de agenda

Cada registro debe incluir, al menos:

- Nombre.
- Apellido.
- DNI.
- Email.
- Los teléfonos disponibles.

Puedes añadir otros campos que consideres relevantes. No es necesario almacenar todos los datos devueltos por la API.

El DNI y el email no deben repetirse entre los registros de la agenda. Debe controlarse tanto al crear registros como al importarlos.

Se valorará un diseño de base de datos coherente.

---

## 3. Agenda

### 3.1 Listado

La página de inicio debe mostrar los registros guardados en la agenda.

La vista inicial está creada en [src/resources/views/agenda.blade.php](src/resources/views/agenda.blade.php).

- Deben verse los datos principales de cada registro, incluidos sus teléfonos.
- Debe existir acceso a la página de creación.
- La página debe mostrar un mensaje adecuado cuando no haya registros.

### 3.2 Crear un registro

La página **Nuevo registro** debe incluir un formulario que permita crear un registro en la agenda.

La vista inicial está creada en [src/resources/views/crear.blade.php](src/resources/views/crear.blade.php).

- El formulario debe permitir introducir y modificar los datos antes de guardarlos.
- Debe incluir una opción para obtener los datos de una persona desde [Random User](https://randomuser.me/api/?nat=es) y rellenar el formulario.
- Los datos obtenidos deben poder editarse antes de guardar el registro.
- Añade las validaciones que consideres necesarias y muestra los errores al usuario.

### 3.3 Importación de registros

La agenda debe ofrecer una opción para **importar 20 registros** desde Random User y guardarlos directamente en la base de datos.

- Los registros importados deben aparecer en el listado.
- Los teléfonos disponibles deben guardarse junto con cada registro.
- No deben guardarse registros con DNI o email repetidos, incluidos los duplicados dentro de un mismo lote.
- La interfaz debe informar del resultado de la importación y de los registros que no se hayan podido guardar.

### 3.4 Integración con la API

Utiliza la API de [Random User](https://randomuser.me/api/?nat=es) para obtener personas de nacionalidad española.

- Para obtener varios resultados en una misma llamada, puedes consultar [este ejemplo de 10 personas](https://randomuser.me/api/?nat=es&results=10).
- Selecciona los datos necesarios para la agenda.
- Gestiona los errores de comunicación con la API e informa al usuario.
- Se valorará que la integración sea clara y mantenible.

---

## 4. Bonus (opcional)

### Exportación a Excel

Si el tiempo lo permite, añade una opción para descargar un archivo Excel con **todos los registros de la agenda**, incluidos sus teléfonos.

El proyecto incluye la librería [FastExcel](https://github.com/rap2hpoutre/fast-excel#readme), cuya documentación puedes consultar para implementar la exportación.

---

## 5. Calidad del código

Se valorará especialmente:

- Limpieza y legibilidad del código.
- Nombres claros de clases, métodos y variables.
- Diseño de la base de datos y de las relaciones.
- Uso adecuado de migraciones y validaciones.
- Integración con la API y gestión de errores.
- Organización general del proyecto.
- Pruebas que consideres relevantes.
- Comentarios que aporten valor.

Trata el código como si fuera a producción.

---

## 6. Tiempos

La duración prevista es de **dos horas**:

- **Primera hora:** sin herramientas de inteligencia artificial.
- **Segunda hora:** puedes utilizar herramientas de inteligencia artificial.

No es obligatorio completar todos los requisitos ni el bonus. Se prioriza la **calidad** sobre la **cantidad**.

---

## Entrega

- Comparte el repositorio o acceso a la rama creada.
- Asegúrate de que el proyecto se pueda levantar siguiendo los pasos habituales con Docker.
- Incluye instrucciones para aplicar las migraciones y ejecutar las pruebas que hayas añadido.
- Puedes añadir notas sobre decisiones técnicas, limitaciones o funcionalidades pendientes.
