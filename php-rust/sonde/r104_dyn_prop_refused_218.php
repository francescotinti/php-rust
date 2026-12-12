<?php
class N { public $d; } $o = new N; unset($o->d); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
