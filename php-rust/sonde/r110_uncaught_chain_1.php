<?php
try { throw new Exception("a"); } catch (Exception $e) { throw new RuntimeException("b", 0, $e); }
