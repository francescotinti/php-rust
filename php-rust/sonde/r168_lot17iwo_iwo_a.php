<?php
class T { public $prop { set { echo "set\n"; } } } $t = new T; try { var_dump(isset($t->prop)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
