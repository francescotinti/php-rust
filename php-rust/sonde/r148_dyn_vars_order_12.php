<?php
$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3; \$pre = &\$y;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { $pre = 0; include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);
