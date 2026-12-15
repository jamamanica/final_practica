# Plan de Pruebas

## Herramientas
- **PHPUnit:** pruebas unitarias en `tests/php/`.
- **Behat:** pruebas BDD con Gherkin en `tests/features/`.
- **GitHub Actions:** ejecucion automatica en `.github/workflows/`.

## Casos de Prueba

| ID | HU | Caso | Resultado esperado |
|---|---|---|---|
| CP-01 | HU-001 | Login correcto | Acceso concedido con su rol |
| CP-02 | HU-001 | 3 claves incorrectas | Cuenta bloqueada |
| CP-03 | HU-001 | Vendedor intenta entrar a gestion de usuarios | Permiso denegado |
| CP-04 | HU-002 | Registro de prenda en Local 1 | Stock registrado correctamente |
| CP-05 | HU-002 | Stock baja al minimo | Alerta de stock bajo activa |
| CP-06 | HU-002 | Descontar mas del stock actual | Error de stock insuficiente |
| CP-07 | HU-003 | Venta en efectivo con 10% descuento | Total y vuelto correctos, stock descontado |
| CP-08 | HU-003 | Pago menor al total | Venta rechazada, stock igual |
| CP-09 | HU-003 | Venta mayor al stock disponible | Venta rechazada por falta de stock |
