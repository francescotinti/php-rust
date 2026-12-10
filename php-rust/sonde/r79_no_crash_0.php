<?php
class T { function __destruct() { var_dump($GLOBALS["a"]); global $b; var_dump($b); $GLOBALS["c"] = 1; var_dump($GLOBALS["c"]); } } $a = 1; $b = 2; $t = new T;
