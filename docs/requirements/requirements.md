# Requerimientos del Proyecto SYSELL

## Requerimientos de Usuario (RU)

- **RU-01:** Como personal de la tienda necesito iniciar sesion con mi usuario y clave segun mi rol para cuidar la informacion del negocio.
- **RU-02:** Como encargado necesito controlar el stock de prendas por local y ver alertas de stock minimo para no quedarme sin mercaderia.
- **RU-03:** Como vendedor necesito registrar ventas calculando total, descuento y vuelto, descontando el stock automaticamente.

## Requerimientos Funcionales (RF)

- **RF-01 (RU-01):** Validar usuario y clave al iniciar sesion.
- **RF-02 (RU-01):** Bloquear la cuenta luego de 3 intentos fallidos seguidos.
- **RF-03 (RU-01):** Restringir modulos segun el rol (Administrador o Vendedor).
- **RF-04 (RU-02):** Registrar prendas con SKU, precio, stock inicial y minimo por local.
- **RF-05 (RU-02):** Consultar el stock disponible de una prenda por local.
- **RF-06 (RU-02):** Activar alerta de stock bajo cuando el stock sea menor o igual al minimo.
- **RF-07 (RU-03):** Calcular subtotal, descuento y total de una venta.
- **RF-08 (RU-03):** Registrar medio de pago (Efectivo, Yape, Plin o Tarjeta) y calcular vuelto en efectivo.
- **RF-09 (RU-03):** Descontar el stock al confirmar la venta y rechazar si no alcanza.

## Requerimientos No Funcionales (RNF)

- **RNF-01:** Guardar las claves cifradas con Bcrypt (`password_hash`).
- **RNF-02:** Validar permisos por rol en el backend PHP.
- **RNF-03:** Impedir que el stock quede en negativo.
- **RNF-04:** Mostrar un mensaje generico ante credenciales incorrectas.
- **RNF-05:** Responder en menos de 2 segundos en operaciones de login, stock y ventas.
