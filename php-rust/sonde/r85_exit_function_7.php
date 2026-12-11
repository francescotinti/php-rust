<?php
function f() { try { call_user_func("exit", "x"); } finally { echo "fin"; } } register_shutdown_function(function () { echo "sd"; }); f();
