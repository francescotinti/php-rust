<?php
try { eval("function z(): void { return 1; }"); } catch (Throwable $e) { echo get_class($e); }
echo "Done\n";
