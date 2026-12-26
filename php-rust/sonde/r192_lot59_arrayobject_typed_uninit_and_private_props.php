<?php
class My extends ArrayObject { public int $u; private $pv = 3; protected ?My $n = null; } $m = new My([1]); var_dump($m); class It extends ArrayIterator { protected $z = "z"; } print_r(new It(["k" => "v"]));
