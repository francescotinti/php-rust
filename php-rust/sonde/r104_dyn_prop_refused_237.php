<?php
class N { public $p; private $h; function f() { $n = "h"; $this->$n = 1; $m = "p"; $this->$m = 2; $k = "new"; $this->$k = 3; } } (new N)->f(); echo "ok\n";
