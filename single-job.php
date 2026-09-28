<?php
/**
 * Single job template selected by the native WordPress hierarchy.
 */

use LedMofan\Theme\Controllers\JobController;

$controller = new JobController();
$controller->detail();
