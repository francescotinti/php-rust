<?php
$f = new Fiber(function () { try { try { Fiber::suspend(); } catch (Throwable $e) { echo "caught!\n"; } } catch (Exception $e) { echo "caught2!\n"; } finally { echo "inner\n"; } echo "unreached\n"; }); $f->start(); $f = null; echo "done\n";
