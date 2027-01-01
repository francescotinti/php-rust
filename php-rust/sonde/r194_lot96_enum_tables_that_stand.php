<?php
enum S:string{ case A="a"; case B=self::A->value."b"; const D=self::A; static function f(){ return self::from("ab"); } } var_dump(S::f(),S::B,S::D,S::tryFrom("zz"));
enum L:int{ case A=1<<1; case B=L2::X->value+1; } enum L2:int{ case X=5; } var_dump(L::from(6),L::cases());
interface HasC{ const Q=9; } enum W:int implements HasC{ case A=self::Q; case B=10; } var_dump(W::from(9)); var_dump(W::from("10"));
enum P{ case A; case B; } var_dump(P::A===P::A, P::cases()[1]);
enum E0:int{} var_dump(E0::cases(), E0::tryFrom(1));
enum R:int{ case A=S2::V; } class S2{ const V=3; } var_dump(R::A->value); foreach([1,2] as $i) var_dump(R::tryFrom($i)); echo json_encode([R::A,S::B]),"\n"; var_dump(unserialize(serialize(L::B))===L::B); var_dump(match(L::B){ L::A=>1, L::B=>2 });
