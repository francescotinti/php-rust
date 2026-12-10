<?php
echo implode(",", array_map("strtoupper", ["a"])), call_user_func(function () { return (new Exception)->getTraceAsString(); }), "\n";
