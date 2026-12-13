<?php
class C { function __debugInfo() { return 1; } } try { var_dump(new C); } catch (Throwable $e) { echo get_class($e); } echo "after";
