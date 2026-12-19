<?php
class N { function __toString() { } } class R { function __toString() { return []; } } foreach ([new N, new R] as $o) { try { echo $o; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
