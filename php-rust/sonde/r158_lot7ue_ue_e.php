<?php
function gen() { yield 1; trigger_error("in gen", E_USER_ERROR); yield 2; } foreach (gen() as $v) { echo $v, "\n"; } echo "end\n";
