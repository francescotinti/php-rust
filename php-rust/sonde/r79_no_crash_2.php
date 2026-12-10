<?php
class T { function __destruct() { global $b; var_dump($b, $GLOBALS["a"]); } } $a = 1; $b = 2; $t = new T; exit(0);
