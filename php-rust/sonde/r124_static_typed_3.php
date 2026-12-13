<?php
declare(strict_types=1); class C { public static int $s = 1; } try { C::$s = "42"; } catch (TypeError $e) { echo $e->getMessage(); }
