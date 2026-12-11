<?php
$y = [1]; $c = function () use (&$y) {}; $y[] = 2; print_r($c); unset($y); var_dump($c);
