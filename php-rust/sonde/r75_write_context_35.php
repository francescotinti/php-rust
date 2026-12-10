<?php
function f() {} unset(f()[0]);
echo "Done\n";
