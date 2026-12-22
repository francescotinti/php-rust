<?php
function t(){ try { return call_user_func("extract", ["a"=>1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
