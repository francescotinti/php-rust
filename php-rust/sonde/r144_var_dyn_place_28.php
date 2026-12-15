<?php
function t() { $n = "x"; $m = "y"; $s = "_SERVER"; var_dump(isset($$s), isset($$s["argv"])); $$s["zz"] = 1; var_dump($_SERVER["zz"]); } t();
