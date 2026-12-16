<?php
class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; public $c = 1; function __sleep(): array { return ["c"]; } } $p = new PC; $p->em = [new class {}]; echo serialize([$p, $p]), "\n";
