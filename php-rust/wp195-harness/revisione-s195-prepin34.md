# Revisione pre-pin S-195, trentaquattresimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

15 sonde in `/private/tmp/claude-501/rev195aj/` (`r34j_*`, 498 righe sorgente, 4583 di uscita), 3 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`; rc uguali.
Cancello vs s192: `sonde-gate: 15 probes, 4583 lines · equal to oracle: previous 1247, candidate 2953 · bites 75` (s191: 75). `min/`: `sonde-gate: 3 probes, 12 lines · equal to oracle: previous 9, candidate 3 · bites 9`.
0 morsi su: (k1) legami a oggetti interni, argomenti di scope, nomi/alias/autoload, semantiche di scope, idiomi; (k2) callable-valore e letterali in namespace; `get_class()` in frame piani; (i3); closure di metodi del prelude rilegate.

## Morsi (2 radici, entrambe in k3)

1. **`getClosure` risolve il metodo in modo VIRTUALE** («was right» 26) — `min/m1_getclosure_overridden_bind.php` #1-4, `min/m3_getclosure_internal_overridden_scope.php`; `r34j_k3_over_bind.php` #20-23,37-40,229-232…; `r34j_k3_getclosure2.php` #56,#59,#257. `(new ReflectionMethod('A','m'))->getClosure(new B)->bindTo(new A)()` con `B::m` che ridefinisce: oracle/s192 `"A.m/A"`, candidato `[E2:Cannot bind method B::m() to object of class A…]` null; `bindTo(new B,'A')` → «Cannot rebind scope…»; `ArrayObject::count` su `MyAO` con scope `'ArrayObject'` → «Cannot bind closure to scope of internal class ArrayObject». Radice: `vm/host_reflect.rs` `ho_reflect_method_closure` passa l'oggetto a `make_method_closure`, che cerca il metodo sulla classe dell'OGGETTO (solo i privati dello scope hanno precedenza): la closure è `B::m`, e `reject_static_bind` (g2, k1) rifiuta ciò che s192 lasciava passare.
2. **`getClosure` su metodo statico ignora `$object`** («lost error» 49) — `min/m2_getclosure_static_bad_object.php`; `r34j_k3_args.php` (prs/pvs × str,int,arr,bool,float), `r34j_k3_getclosure2.php` #134. `(new ReflectionMethod('P','pvs'))->getClosure('P')()` (statico privato/protetto): oracle `TypeError …must be of type ?object, string given`, s192 `Error …not callable`, candidato `"pvs"`. Radice: `lower/prelude/reflection.php` `ReflectionMethod::getClosure` sostituisce `$object` con `$this->class` senza controllarne il tipo.

## Azioni

1. `ho_reflect_method_closure`: creare la closure sul metodo DICHIARATO (classe di `$this->class`, indice del metodo), non per ricerca sulla classe dell'oggetto; nome e scope = classe dichiarante.
2. `getClosure`: `$object` non null e non oggetto → TypeError «Argument #1 ($object) must be of type ?object, X given», prima del ramo statico.
3. Aggiungere i tre minimi e `r34j_k3_over_bind`, `r34j_k3_args` a `sonde/`.

## Residui (non passi indietro per il cancello)

- `getClosure` su metodo ridefinito, chiamata diretta: `A::m` su B dà `"B.m"` (oracle `"A.m/B"`; come s192); su protetto ridefinito s192 dava Error, il candidato `"B.o"` (valore sbagliato in silenzio, oracle `"A.o"`).
- `bindTo($o,'Lazy')`: lo scope non caricato non passa dall'autoloader (come s192).
- Callable-valore con `__call` ridefinito nella figlia: «Non-static method G::nope()» (oracle `K::nope()`).
- L'oracle va in segfault su `ReflectionMethod('Countable','count')->getClosure($ao)()`: tenuto fuori.
