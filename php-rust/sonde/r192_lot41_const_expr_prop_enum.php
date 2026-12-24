<?php
enum E: string { case A = 'a'; const N = self::A->name; const V = self::A->value; } class A { const P = E::A->value; public $d = E::A->name; } const OK1 = E::A->value; const OK2 = E::A?->name; var_dump(OK1, OK2, E::N, E::V, A::P, (new A)->d); function f1($p = E::A->value) { static $s = E::A->name; return $p.$s; } var_dump(f1());
