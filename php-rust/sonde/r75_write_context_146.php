<?php
$x = fn(): never => throw new Exception("Here"); try { $x(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } $y = fn(): never => 42; echo "ok\n";
echo "Done\n";
