<?php

define('DB_HOST', getenv('AGRONET_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('AGRONET_DB_PORT') ?: '3306');
define('DB_NAME', getenv('AGRONET_DB_NAME') ?: 'agronet');
define('DB_USER', getenv('AGRONET_DB_USER') ?: 'root');
define('DB_PASS', getenv('AGRONET_DB_PASS') ?: '');
define('JWT_SECRET', getenv('AGRONET_JWT_SECRET') ?: 'changez-ce-secret-avant-deployer-au-moins-32-caracteres');
define('JWT_ACCESS_TTL', 3600);
define('JWT_REFRESH_TTL', 2592000);
