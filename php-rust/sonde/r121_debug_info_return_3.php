<?php
class C { function __debugInfo() { return new stdClass; } } var_dump(new C);
