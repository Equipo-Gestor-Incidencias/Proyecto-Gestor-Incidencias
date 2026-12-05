# TicketDesk - Sistema Web de Gestión de Incidencias Informáticas

Proyecto Intermodular del Ciclo Formativo de Grado Superior en Desarrollo de Aplicaciones Web (DAW) - Modalidad Virtual (FPEuroformac).

* **Autores:** Rafael José González Sánchez y Alicia García Fernández
* **Tutora:** Simona Lonescu
* **Curso:** 2026-2027

---

## Descripción del Proyecto

Aplicación web centralizada diseñada para registrar y resolver incidencias informáticas. Permite a los usuarios abrir tickets detallando la avería (Hardware, Software o Redes) y facilita al personal técnico su asignación, seguimiento, respuesta y actualización de estado en tiempo real.

---

## Funcionalidades Principales

* **Gestión de Usuarios:** Registro e inicio de sesión con roles diferenciados (*Usuario*, *Técnico*, *Administrador*).
* **Creación de Tickets:** Formulario para reportar averías con título, descripción, categoría y prioridad.
* **Panel Técnico:** Asignación y autoasignación de incidencias, sistema de comentarios y cambio de estado (*Abierto*, *En Proceso*, *Pendiente*, *Resuelto*, *Cerrado*).
* **Registro de Solución:** Documentación de la resolución técnica al cerrar el ticket para mantener un historial de soluciones.

---

## Tecnologías y Herramientas

* **Frontend:** HTML5 y CSS3 (prototipado previo en Figma).
* **Backend:** PHP.
* **Base de Datos:** MySQL (gestionada con HeidiSQL / phpMyAdmin).
* **Entorno Local y Control de Versiones:** Laragon, Visual Studio Code y GitHub.

## Diseño de la base de datos

El gestor usa las tablas `usuarios` e `incidencias`. El archivo [schema.sql](app_prueba/database/schema.sql) crea ambas tablas en una base MySQL vacía. El [diagrama y esquema de la primera versión](doc/base-de-datos/base-de-datos.md) incluyen la ubicación y el registro de la resolución.

```mermaid
erDiagram
    usuarios |o..o{ incidencias : "profesor de la incidencia"
    usuarios |o..o{ incidencias : "técnico asignado"

    usuarios {
        int id PK
        varchar nombre
        varchar email UK
        varchar password "hash de la contraseña"
        enum rol "profesor, tecnico o admin"
    }
    incidencias {
        int id PK
        varchar asunto
        text descripcion
        enum prioridad
        enum estado
        datetime fecha_creacion
        int id_profesor FK "puede quedar vacío"
        int id_tecnico FK "puede quedar vacío"
    }
}
```

- **Profesor.** `incidencias.id_profesor` apunta a `usuarios.id`. Un profesor puede tener varias incidencias asociadas.
- **Técnico.** `incidencias.id_tecnico` también apunta a `usuarios.id`. Un técnico puede tener asignadas varias incidencias, y una incidencia puede estar pendiente de asignación.

Cada incidencia puede guardar como máximo un profesor y un técnico. Los roles se guardan en la columna `usuarios.rol`.

## Documentación técnica

Consulta el [índice de documentación](doc/README.md) para ver la instalación, los roles, la base de datos y las pruebas.
