<?php
$n = "nope"; var_dump(strlen((string) $$n), is_null($$n)); var_dump(array_key_exists("nope", get_defined_vars()));
