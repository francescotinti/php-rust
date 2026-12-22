<?php
function t(){ $f = extract(...); try { return $f(["a"=>1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
