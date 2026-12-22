<?php
function t(){ $f="compact"; try { return $f("a"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
