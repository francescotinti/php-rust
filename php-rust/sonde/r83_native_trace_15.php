<?php
try { array_map(function ($x) { throw new Exception("e"); }, [1, 2]); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } echo (new Exception)->getTraceAsString(), "\n";
