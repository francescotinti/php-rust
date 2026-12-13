<?php
class C { public readonly float $p; function __construct() { $this->p = 1; } } var_dump((new C)->p);
