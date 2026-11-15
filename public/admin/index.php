<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();
render('admin/index.html.twig');