# SYSELL - Sistema de Gestion Comercial (Machi's)

Sistema web en PHP para la gestion de inventario y ventas de la tienda de ropa para varon Machi's.

## Modulos implementados

1. **Inicio de sesion y roles (RU-01 / HU-001):** validacion de credenciales, bloqueo al tercer intento fallido y permisos por rol.
2. **Control de stock por local (RU-02 / HU-002):** registro de prendas por tienda, consulta de existencias y alerta de stock minimo.
3. **Registro de ventas POS (RU-03 / HU-003):** calculo de subtotal, descuento, vuelto y descuento de stock al confirmar la venta.

## Estructura del proyecto

- `.github/`: plantillas de issues, plantilla de pull request y workflows de GitHub Actions.
- `docs/`: requisitos, actores, epicas, historias de usuario, product backlog, sprints, calidad (INVEST, DoR, DoD) y pruebas.
- `src/`: clases PHP (`AuthService`, `StockService`, `VentaService`).
- `tests/`: escenarios Gherkin (`.feature`) y pruebas en PHPUnit / Behat.

## Equipo y roles en GitHub

| Integrante | Usuario | Rol en el equipo | Rol en GitHub | Tareas principales |
|---|---|---|---|---|
| Johan Mamani | @jamamanica | Product Owner | Admin | Administracion del repo, proteccion de `main` y priorizacion del backlog |
| Aron Cachicatari | @aron-quito | Desarrollador PHP | Maintain | Desarrollo en `src/`, revision de Pull Requests y configuracion de Actions |
| Giorgini Disalvatore | @gpaccip | QA / Scrum Master | Write | Pruebas PHPUnit y Behat, reporte de bugs y verificacion del DoD |
| Luis Condori | @lfcondoric | Analista Funcional | Write | Documentacion de requisitos, historias de usuario, sprints y trazabilidad |

## Como correr las pruebas

```bash
composer install
vendor/bin/phpunit
vendor/bin/behat
```
