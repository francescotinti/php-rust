<?php
class T { public $prop { set { echo "set\n"; } } public $both { get => 1; set { } } } $t = new T; $n = "prop"; try { var_dump(isset($t->$n)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(isset($t->both));
