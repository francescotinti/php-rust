<?php
$F = sys_get_temp_dir() . "/c127_" . getmypid() . ".php"; file_put_contents($F, '<?php $k = "nope"; echo $$k ?? "d", "
";'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; } run($F);
