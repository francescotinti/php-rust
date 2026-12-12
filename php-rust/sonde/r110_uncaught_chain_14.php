<?php
$e = new Exception("multi\nline", 0, new Exception("prev\nline")); throw $e;
