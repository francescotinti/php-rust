<?php
class N { public $d; } $o = new N; unset($o->d); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
