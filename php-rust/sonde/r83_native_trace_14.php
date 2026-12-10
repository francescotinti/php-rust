<?php
echo json_encode(array_map(fn($x) => count(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)), [1])), "\n";
