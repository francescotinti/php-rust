<?php
declare(strict_types=1); class C { public static ?float $f = null; } C::$f = 2; var_dump(C::$f); try { C::$f = "2"; } catch (TypeError $e) { echo $e->getMessage(); }
