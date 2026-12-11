<?php
try { (function () { return intdiv(1, 0); })(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { new DateTime("garbage"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
