<?php
// Opening the project folder (e.g. http://localhost/new/) goes to the app,
// which sends visitors to login.php or to the right page for their role.
header('Location: app/index.php');
exit;
