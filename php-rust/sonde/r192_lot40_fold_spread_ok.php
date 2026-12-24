<?php
const A=[1,2]; var_dump([...A, ...[3]]); function f(){ return [...[1], ...new ArrayIterator([2])]; } var_dump(f());
