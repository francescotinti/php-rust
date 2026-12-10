<?php
try { assert(0 && function() { throw new E; unset($a[1], $b->c); isset($a, $b); empty($a); include "x.php"; require_once $f; echo __LINE__, __CLASS__; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
