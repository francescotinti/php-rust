<?php
try { throw new Exception("a"); } catch (Exception $e) { try { throw new Exception("b", 0, $e); } catch (Exception $e2) { throw new Exception("c", 0, $e2); } }
