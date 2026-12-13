<?php
class C { public $p = 1; function __debugInfo() { return []; } } var_dump(new C); print_r(new C); echo "
";
