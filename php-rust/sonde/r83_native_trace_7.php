<?php
try { call_user_func(function () { throw new Exception("x"); }); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
