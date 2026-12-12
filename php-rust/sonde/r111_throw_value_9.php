<?php
$f = fn() => throw new stdClass; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
