<?php
function f() { return function () { return new stdClass; }; } var_dump(f()());
