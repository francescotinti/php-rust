<?php
$o = new class { private $foo = 1; private $q = [1]; }; print_r($o); var_export($o); echo "\n"; echo count((array)$o), "\n";
