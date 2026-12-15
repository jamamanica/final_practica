# Matriz de Trazabilidad

| RU | RF / RNF | HU | Gherkin | Codigo | Pruebas | Sprint | CI |
|---|---|---|---|---|---|---|---|
| RU-01 | RF-01..03 / RNF-01,02,04 | HU-001 | `tests/features/login.feature` | `src/AuthService.php` | `tests/php/AuthServiceTest.php` | Sprint 1 | `ci.yml`, `gherkin-tests.yml` |
| RU-02 | RF-04..06 / RNF-03,05 | HU-002 | `tests/features/stock.feature` | `src/StockService.php` | `tests/php/StockServiceTest.php` | Sprint 1 | `ci.yml`, `gherkin-tests.yml` |
| RU-03 | RF-07..09 / RNF-03,05 | HU-003 | `tests/features/ventas.feature` | `src/VentaService.php` | `tests/php/VentaServiceTest.php` | Sprint 2 | `ci.yml`, `gherkin-tests.yml` |
