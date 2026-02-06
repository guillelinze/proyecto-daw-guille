<?php

/**
 * Clase para gestionar la conexión y autenticación con un servidor LDAP.
 */
class LdapConnector {

    private $ldapServer = "ldap://127.0.0.1";
    private $baseDN = "dc=devwebpro,dc=local";

    /**
     * Autentica un usuario contra el servidor LDAP.
     *
     * @param string $username Nombre de usuario (uid)
     * @param string $password Contraseña del usuario
     * @return bool True si la autenticación es correcta, False si falla
     */
    public function authenticate($username, $password) {

        // Construimos el DN del usuario
        $userDN = "uid=$username,ou=developers," . $this->baseDN;

        // Conexión al servidor LDAP
        $connection = ldap_connect($this->ldapServer);

        if (!$connection) {
            return false;
        }

        ldap_set_option($connection, LDAP_OPT_PROTOCOL_VERSION, 3);

        // Intento de autenticación
        $bind = @ldap_bind($connection, $userDN, $password);

        return $bind ? true : false;
    }
}
