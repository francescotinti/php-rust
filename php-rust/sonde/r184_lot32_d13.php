<?php
function t(){ try { return usort($GLOBALS["x"], "compact"); } catch (Error $e) { return $e->getMessage(); } } $x=[2,1]; var_dump(t());
