<?php
try { hash_file(filename: __FILE__); } catch (Throwable $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n#1L ", $e->getLine(), "\n#1F ", basename($e->getFile()), "\n"; }
try { $f = 'hash_init'; $f(...['flags' => 0]); } catch (Throwable $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n#2L ", $e->getLine(), "\n#2F ", basename($e->getFile()), "\n"; }
