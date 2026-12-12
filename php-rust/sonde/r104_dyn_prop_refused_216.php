<?php
class N { public $d; } $o = new N; unset($o->d); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
