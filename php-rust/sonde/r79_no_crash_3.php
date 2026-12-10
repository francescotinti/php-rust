<?php
class T { function __destruct() { global $b; var_dump($b); } } $b = 2; $t = new T; throw new Exception("x");
