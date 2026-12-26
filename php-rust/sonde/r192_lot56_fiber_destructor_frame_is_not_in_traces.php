<?php
$f = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("boom"); } }); $f->start(); try { $f = null; } catch (Exception $e) { echo $e->getMessage(), "
", $e->getTraceAsString(); }
