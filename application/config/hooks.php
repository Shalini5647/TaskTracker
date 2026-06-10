<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['post_controller'][] = [
    'class'    => 'LoginHook',
    'function' => 'generateRandomTask',
    'filename' => 'LoginHook.php',
    'filepath' => 'hooks',
    'params'   => []
];
