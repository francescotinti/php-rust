<?php
try { eval("class S1 extends S1 {}"); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(class_exists("S1"));
