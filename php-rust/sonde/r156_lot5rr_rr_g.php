<?php
class A { private $d = ["k" => 1]; function &ref() { return $this->d; } } class B { function &pass(A $a) { return $a->ref(); } function &opt(?A $a) { return $a?->ref(); } } $a = new A; $b = new B; $x =& $b->pass($a); $x["k"] = 2; var_dump($a->ref()); var_dump($b->opt(null)); $y =& $b->opt($a); $y["k"] = 3; var_dump($a->ref());
