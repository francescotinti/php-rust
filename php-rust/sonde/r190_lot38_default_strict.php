<?php
declare(strict_types=1); const Z=0; const S="s"; function a(float $f = Z){ return $f; } function b(string $s = Z){ return $s; } function c(int $i = S){ return $i; } foreach(["a","b","c"] as $fn){ try { var_dump($fn()); } catch (Error $e) { echo get_class($e),": ",preg_replace("/, called.*/","",$e->getMessage()),"\n"; } }
