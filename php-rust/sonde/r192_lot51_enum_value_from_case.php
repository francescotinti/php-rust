<?php
enum A: string { case B = 'C'; } enum D: string { case E = A::B->name; case F = A::B->value; } var_dump(D::E->value, D::F, D::from('C'), D::tryFrom('B'));
