<?php
/**
 * Logout Page
 */

require_once 'includes/Session.php';
require_once 'includes/Auth.php';
require_once 'includes/helpers.php';

Session::start();

$auth = new Auth();
$auth->logout();

redirect('index.php');
