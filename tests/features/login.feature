Feature: Inicio de sesion seguro y control por roles
  Como usuario del sistema SYSELL
  Quiero iniciar sesion con mi cuenta y rol
  Para proteger la informacion de la tienda Machi's

  Scenario: Login exitoso con credenciales correctas
    Given existe un usuario activo "admin" con clave "123456" y rol "ADMINISTRADOR"
    When intenta iniciar sesion con usuario "admin" y clave "123456"
    Then el acceso es concedido con el rol "ADMINISTRADOR"

  Scenario: Bloqueo automatico al tercer intento fallido
    Given existe un usuario activo "vendedor1" con clave "abc123" y rol "VENDEDOR"
    When ingresa una clave incorrecta 3 veces seguidas para "vendedor1"
    Then la cuenta "vendedor1" queda bloqueada

  Scenario: Restriccion de permisos para el rol vendedor
    Given existe un usuario activo "vendedor2" con clave "clave1" y rol "VENDEDOR"
    When verifico si "vendedor2" tiene permiso para "gestion_usuarios"
    Then el permiso es denegado
