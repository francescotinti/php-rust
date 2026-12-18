<?php
class P { private $a = 1; } $o = new class extends P { private $a = 2; private $b = 3; }; var_dump($o); print_r($o); echo json_encode($o), "\n"; foreach ((array)$o as $k => $v) echo strlen($k), ":", $v, "\n";
