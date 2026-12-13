<?php
function inner(#[SensitiveParameter] $a) { throw new Exception("deep"); } function outer($x, #[SensitiveParameter] $y) { inner($x . $y); } try { outer("a", "b"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; foreach ($e->getTrace() as $f) { foreach ($f["args"] as $a) { echo is_object($a) ? get_class($a) : $a, " "; } echo "\n"; } }
