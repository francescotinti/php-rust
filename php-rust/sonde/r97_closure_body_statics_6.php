<?php
$y = [1]; $c = function () use (&$y) {}; var_dump($c);
