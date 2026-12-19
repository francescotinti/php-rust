<?php
$s = "abc"; $r = fopen("php://memory","r"); try { var_dump($s[$r]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
