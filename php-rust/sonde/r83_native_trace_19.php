<?php
function g(){yield 1;} var_dump(json_encode(g()), json_encode([g(), function(){}, fn() => 1]), json_last_error_msg(), json_encode(function(){}, JSON_PRETTY_PRINT));
