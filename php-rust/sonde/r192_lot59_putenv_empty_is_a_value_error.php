<?php
function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(fn() => putenv("")); t(fn() => putenv("=x")); t(fn() => putenv("PHPR59_A=1")); echo getenv("PHPR59_A"), "\n";
