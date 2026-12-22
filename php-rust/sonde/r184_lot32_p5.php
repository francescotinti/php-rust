<?php
function t(){ $f="compact"; $a=1; try { return call_user_func($f, "a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
