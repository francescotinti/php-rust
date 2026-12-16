<?php
$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php function g() { $GLOBALS["q"] = &$GLOBALS["w"]; } g(); $w = 7;'); register_shutdown_function(function () use ($F) { @unlink($F); }); $q = 2; $w = 1; include $F; var_dump($q, $w);
