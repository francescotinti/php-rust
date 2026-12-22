<?php
try { eval("abstract final class A {}"); } catch (Throwable $e) { echo get_class($e), "|", $e->getMessage(); }
echo " after";
