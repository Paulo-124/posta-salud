# Guía 03 – Pruebas del módulo de pacientes

## 1. Objetivo

Verificar el correcto funcionamiento del módulo de pacientes de la Posta de Salud Comunitaria, incluyendo listado, búsqueda, paginación, registro, edición, validaciones y eliminación segura.

## 2. Resultados de las pruebas

| Código | Descripción de la prueba | Resultado |
|---|---|---|
| CP01 | Visualizar el listado de pacientes y la paginación. | OK |
| CP02 | Buscar paciente por DNI existente. | OK |
| CP03 | Buscar pacientes por parte del apellido. | OK |
| CP04 | Verificar que la búsqueda se conserve al cambiar de página. | OK |
| CP05 | Validar el formulario de registro vacío. | OK |
| CP06 | Rechazar DNI con menos de 8 dígitos. | OK |
| CP07 | Rechazar DNI duplicado. | OK |
| CP08 | Rechazar fecha de nacimiento futura. | OK |
| CP09 | Validar que el celular empiece con 9. | OK |
| CP10 | Registrar correctamente un paciente nuevo. | OK |
| CP11 | Actualizar los datos del paciente. | OK |
| CP12 | Rechazar la actualización con un DNI perteneciente a otro paciente. | OK |
| CP13 | Bloquear la eliminación de un paciente que tiene citas. | OK |
| CP14 | Permitir la eliminación de un paciente sin citas. | OK |
| CP15 | Mostrar error 404 al consultar un paciente inexistente. | OK |

## 3. Observaciones

- Las 15 pruebas fueron ejecutadas satisfactoriamente.
- Se verificó la protección de pacientes que tienen citas registradas.
- Se verificó la eliminación de pacientes sin citas asociadas.
- Se agregó el archivo `lang/es/validation.php` para mostrar mensajes de validación personalizados en español.

## 4. Conclusión

El módulo de pacientes cumple satisfactoriamente con los casos de prueba CP01 al CP15. Se verificaron sus principales funcionalidades y las reglas de validación e integridad de datos.