<?php
set_error_handler(function ($n, $s) { throw new ErrorException($s); }); $f = function () { foreach ([1, 2] as $v) { try { return $u; } catch (ErrorException $e) { echo "C"; } } return "end"; }; try { echo $f(); } catch (ErrorException $e) { echo "out"; }
