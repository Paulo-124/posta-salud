# Pruebas del módulo Personal médico (Guía 04)

**Fecha:** 29/11/2026  
**Responsable:** Estudiante

| Caso | Resultado | Observación |
|---|---|---|
| CP01 | OK | Se verificó el listado de profesionales, sus estados y el conteo de citas. La base de datos conserva 6 profesionales activos y 1 inactivo. |
| CP02 | OK | Los filtros por estado muestran 6 activos y 1 inactivo. |
| CP03 | OK | Se comprobó la combinación del filtro por especialidad y búsqueda por texto. |
| CP04 | OK | El formulario vacío muestra mensajes de validación en español para los campos obligatorios. |
| CP05 | OK | Se rechazó una colegiatura de 3 dígitos. Mensaje: «La colegiatura debe tener de 4 a 6 dígitos». |
| CP06 | OK | Se rechazaron un DNI duplicado y una colegiatura duplicada con sus respectivos mensajes. |
| CP07 | OK | Se rechazó la especialidad no permitida «Cardiología». |
| CP08 | No ejecutado | La cuenta medico2@posta.test ya existía y estaba vinculada a otro profesional. No se creó otro registro para evitar modificar innecesariamente los datos existentes. |
| CP09 | OK | La cuenta medico2@posta.test no aparece en el selector porque ya está asignada. |
| CP10 | OK | Se actualizó la especialidad de un profesional sin generar falsos errores de duplicidad. |
| CP11 | OK | Se rechazó una colegiatura perteneciente a otro profesional. |
| CP12 | OK | Se desactivó a Juan Cabán Jurado y apareció la advertencia por sus 9 citas futuras pendientes o confirmadas. |
| CP13 | OK | Se reactivó al profesional correctamente. |
| CP14 | OK | Se verificaron las 7 rutas del módulo y se confirmó que no existe ninguna ruta DELETE. |

**Observación general:** Las pruebas se realizaron conservando los datos existentes de PostgreSQL, sin ejecutar `migrate:fresh --seed` ni eliminar registros.