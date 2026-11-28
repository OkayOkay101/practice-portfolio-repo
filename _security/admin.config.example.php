<?php
// Copy this file to admin.config.php (same folder) to turn on editing.
// admin.config.php is ignored by git and blocked from the web by .htaccess.
// Without it, every add/edit/delete page answers 403 (read-only site).
//
// Make the hash with:  php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"
return [
    'user' => 'admin',
    'pass_hash' => '', // paste the password_hash() output here
];
