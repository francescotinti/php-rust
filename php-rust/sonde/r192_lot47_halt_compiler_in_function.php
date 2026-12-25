<?php
try { eval('function hf() { __halt_compiler(); }'); } catch (CompileError $e) { echo get_class($e), ":", $e->getMessage(); } echo "|"; eval('echo "top"; __halt_compiler(); junk {{{');
