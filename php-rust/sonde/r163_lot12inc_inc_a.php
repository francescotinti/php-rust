<?php
$f = sys_get_temp_dir() . "/lot12_inc_" . getmypid() . ".php"; file_put_contents($f, "<?php echo \"INC\\n\"; return 7;"); register_shutdown_function(function () use ($f) { @unlink($f); }); class T { public $p; function __toString(){ return $this->p; } } $a = new T; $a->p = $f; var_dump(require $a); var_dump(include $a); var_dump(require_once $a); var_dump(include_once $a);
