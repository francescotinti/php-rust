<?php
class C { public $q = 2; function __debugInfo() { return null; } } print_r(new C); echo "|"; var_dump(new C);
