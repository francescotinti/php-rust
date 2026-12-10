<?php
$f = new Fiber(function () { return 1; }); try { $f->resume(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $f->getReturn(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } $f->start(); var_dump($f->getReturn()); try { $f->resume(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
echo "Done\n";
