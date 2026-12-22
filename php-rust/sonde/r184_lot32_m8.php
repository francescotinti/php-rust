<?php
abstract class A { abstract function m(): mixed; } interface I { function n(): mixed; } class B extends A implements I { function m(): mixed { return 1; } function n(): mixed { return 2; } } var_dump((new B)->m(), (new B)->n());
