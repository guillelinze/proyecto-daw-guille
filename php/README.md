## Autenticación LDAP en la aplicación web

La aplicación PHP se conecta al servidor LDAP configurado en `dc=devwebpro,dc=local`.

El archivo `php/conexion.php` contiene una clase `LdapConnector` que:

1. Se conecta al servidor LDAP (`ldap://127.0.0.1`)
2. Construye el DN del usuario según su OU (por ejemplo: `uid=dev1,ou=developers,dc=devwebpro,dc=local`)
3. Intenta autenticar mediante `ldap_bind`
4. Devuelve `true` si las credenciales son correctas

El archivo `php/login.php` muestra un formulario simple que envía usuario y contraseña al servidor LDAP.
