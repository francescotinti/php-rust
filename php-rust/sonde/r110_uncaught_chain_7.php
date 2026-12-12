<?php
try { throw new Exception("a"); } finally { throw new Exception("b"); }
