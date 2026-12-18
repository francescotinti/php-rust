<?php
try { throw new ParseError("caught"); } catch (ParseError $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } throw new ParseError("with prev", 0, new Exception("p"));
