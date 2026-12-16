<?php
$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php function g() { unset($GLOBALS["q"]); $GLOBALS["w"] = 9; unset($GLOBALS["v"]); $GLOBALS["v"] = 4; } g();'); register_shutdown_function(function () use ($F) { @unlink($F); }); $q = 2; $w = 1; $v = 1; include $F; var_dump(isset($q), $w, $v);
