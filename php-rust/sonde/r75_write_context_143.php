<?php
function h() { throw new Exception("h"); } register_shutdown_function("h"); register_shutdown_function(function () { echo "second\n"; });
echo "Done\n";
