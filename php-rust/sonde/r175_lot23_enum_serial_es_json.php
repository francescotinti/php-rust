<?php
enum F: string { case A = "a"; } var_dump(json_encode(F::A), var_export(F::A, true));
