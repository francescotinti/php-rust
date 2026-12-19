<?php
$a = [1,2]; foreach ([[], new stdClass, function(){}] as $k) { try { var_dump($a[$k]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } try { var_dump($a[[]][1]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
