<?php
function h(#[SensitiveParameter] $p) { var_dump(debug_backtrace()[0]["args"]); debug_print_backtrace(); } h("pw");
