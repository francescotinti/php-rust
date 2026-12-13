<?php
class C { public float $p = 0; } var_dump((new C)->p === 0.0); var_export(new C); echo json_encode(new C), serialize(new C);
