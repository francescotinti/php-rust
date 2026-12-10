<?php
class D { function __destruct() { echo "d\n"; } } register_shutdown_function(function () { try { throw new Exception("q"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } }); $d = new D; echo "a\n";
echo "Done\n";
