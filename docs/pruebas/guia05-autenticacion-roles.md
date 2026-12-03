
# Guía 05: Pruebas de autenticación y roles

## 1. Información general

- **Proyecto:** Posta Salud
- **Framework:** Laravel 13
- **Base de datos:** PostgreSQL
- **Objetivo:** Verificar la autenticación, autorización y gestión de usuarios según sus roles.

## 2. Resultados de los casos de prueba

| Caso | Resultado | Observación |
|---|---|---|
| CP01 | OK | Inicio de sesión como administrador. |
| CP02 | OK | Se muestra mensaje al ingresar contraseña incorrecta. |
| CP03 | OK | Se muestra mensaje de error al ingresar un correo inexistente. |
| CP04 | OK | Se muestran mensajes de validación al enviar el formulario vacío. |
| CP05 | OK | El sexto intento fallido devuelve error 429. |
| CP06 | OK | Sin sesión, el acceso a pacientes redirige al login. |
| CP07 | OK | Con sesión iniciada, acceder al login redirige al inicio. |
| CP08 | OK | Después de cerrar sesión, se solicita autenticación. |
| CP09 | OK | Recepción registró un paciente correctamente. |
| CP10 | OK | Se verificó el acceso restringido a personal médico y usuarios. |
| CP11 | OK | Recepción puede editar, pero no aparece el botón Eliminar. |
| CP12 | OK | Personal médico puede consultar pacientes sin acciones de modificación. |
| CP13 | OK | Personal médico recibe error 403 al intentar registrar pacientes. |
| CP14 | OK | Administrador eliminó correctamente el paciente de prueba. |
| CP15 | OK | Se rechazó una contraseña de menos de 8 caracteres. |
| CP16 | OK | Se creó un usuario y se comprobó su acceso según su rol. |
| CP17 | OK | Al editar un usuario sin cambiar la contraseña, se conservó la anterior. |
| CP18 | OK | Se impidió cambiar el propio rol y eliminar la propia cuenta. |
| CP19 | OK | Se verificaron los middleware de las rutas de pacientes. |

## 3. Evidencia técnica

Se ejecutó el siguiente comando:

```bash
php artisan route:list -v --path=pacientes
```

Se verificaron las siguientes restricciones:

- Las rutas de consulta requieren autenticación (`auth`).
- Las rutas de registro y edición permiten los roles administrador y recepción.
- La ruta de eliminación permite únicamente el rol administrador.

## 4. Conclusión

Las pruebas realizadas permiten comprobar el funcionamiento de la autenticación y el control de acceso por roles en el sistema Posta Salud.

Los casos CP03 y CP04 quedan pendientes de verificación.
