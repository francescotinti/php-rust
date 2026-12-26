<?php
class T { function __destruct() { global $a; $a = null; } } function f() { global $a; $tmp = new T; var_dump($a = &$tmp); } $a = new T; f(); f(); echo "end";
