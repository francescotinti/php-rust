<?php
$f = function() use (&$f) {}; var_dump($f); print_r($f); echo "\n";
