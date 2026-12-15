<?php
function t() { $n = "x"; $m = "y"; $x = 1; var_dump(isset($$n), isset($$m), empty($$n), empty($$m)); } t();
