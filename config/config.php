<?php
define('MYSQL_HOST', 'localhost');
define('MYSQL_DATABASE', 'isep-ginasio');
define('MYSQL_USERNAME', 'root');
define('MYSQL_PASSWORD', 'root');
define('BASE_URL', '/isep-ginasio');
define('APP_NAME', 'ISEP Ginásio');
define('APP_VERSION', '1.0.0');
define('APP_COPYRIGHT', '© 2025 ISEP');

// --------------------------------------------------------------------
// Segurança – Encriptação com OpenSSL
// --------------------------------------------------------------------
define('OPENSSL_METHOD', 'AES-256-CBC');
define('OPENSSL_KEY',    'H0SDRQzIGqclX2kbYBk9xspdn9U5f3Wa'); // 32 caracteres
define('OPENSSL_IV',     'BzKAbjuREsHgnw56');                  // 16 caracteres