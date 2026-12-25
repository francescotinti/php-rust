<?php
interface I {} class C implements I { static function mk() { return new self; } static function mk2() { return new C; } const K = 3; } var_dump(C::mk(), C::mk2(), C::K);
