<?php
class Ax {} class Bx {} class Sx { function __toString(){ return "name"; } } enum En { case C; } function g1($p = En::C->{new Sx}) { return $p; } var_dump(g1()); function g2($p = (new Ax)->{new Sx}) { return $p; } try { var_dump(g2()); } catch (Error $e) { echo $e->getMessage(), "\n"; } const A_prop = (new Ax)->{new Bx};
