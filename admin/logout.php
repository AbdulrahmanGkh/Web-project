<?php
/* =========================================================================
 * Admin logout — destroys the session and returns to the login page.
 * ========================================================================= */

require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

logout_admin();
redirect('login.php');
