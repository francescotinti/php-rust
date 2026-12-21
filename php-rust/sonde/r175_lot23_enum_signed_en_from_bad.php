<?php
enum E: int { case A = -1; } try { E::from(-2); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } var_dump(E::tryFrom(-2));
