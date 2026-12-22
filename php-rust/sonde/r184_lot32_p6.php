<?php
function t(){ $a=1; try { return array_map("compact", ["a"]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
