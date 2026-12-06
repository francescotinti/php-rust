# Revisione pre-pin S-195, ventinovesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195ae/` (`r29e_*`, 680 righe sorgente, 4171 di uscita) più 3 minimi in `min/`. Nessun panico, timeout, rc anomalo; fuga `phpr:` = 0.
Cancello vs s192: `sonde-gate: 14 probes, 4171 lines · equal to oracle: previous 1876, candidate 2913 · bites 46` (s191: stessi 46). `min/`: `sonde-gate: 3 probes, 38 lines · equal to oracle: previous 26, candidate 3 · bites 35`.
0 morsi su: callback (usort, array_map, shutdown, autoload), confronti/clone/serialize, closure di closure, riflessione, trait, astratte, enum, readonly, visibilità a tre livelli, `fromCallable` con 0/2/3 argomenti, ArrayObject, buchi, generatori corti, Deprecated.

## Morsi (3 radici, tutte in f3/f4/f5)

1. **Trampolino statico da contesto d'istanza** («was right», 41) — `min/m1`, `r29e_isstatic.php:2…`. In un metodo d'istanza `static::nope(...)`, `self::nope(...)`, `S::nope(...)`, `fromCallable(['S','nope'])` con `__call`+`__callStatic`: `isStatic()` oracle/s192 `false`, candidato `true`; `->bindTo(new S2)(6)` oracle/s192 `["call",2,"nope",[6]]`, candidato Warning «Cannot bind an instance to a static closure» + null. Radice: `vm/calls.rs` `make_method_closure`, `is_static = bound.is_none()` resta vero nel braccio trampolino; `reject_static_bind` poi rifiuta.
2. **Scope del trampolino = classe dell'oggetto** («was right»/«new error») — `min/m2`, `r29e_bindmx.php:1454,1456,1474,1484,1486`. `S2 extends S`, `__call` in S: `Closure::bind($o->nope(...), new S2, S::class)(2)` e `->call(new S)`: oracle/s192 valore, candidato Warning «Cannot rebind scope of closure created from method» + null. Radice: `make_method_closure`, braccio trampolino: `scope = cid` invece di `mc` (classe che dichiara il magico); `reject_static_bind` confronta con `cl.scope`.
3. **Closure di metodo legata a oggetto estraneo** («lost error», 12) — `min/m3`. `(new K)->pm(...)->bindTo(new X)()` (anche privato, `$this->sm(...)` statico, `bind` con scope): oracle Warning «Cannot bind method K::pm() to object of class X» + null, s192 `Error: Call to undefined method X::pm()`, candidato esegue `K::pm` con `$this`=X. Radice: `enter_method_as`/`invoke_value` (f4) risolvono su `scope` senza guardare la classe dell'oggetto; `reject_static_bind` non ha il controllo instanceof di Zend.

## Azioni

1. Trampolino da nome di classe: `is_static` solo se manca un `$this` compatibile nel frame creatore.
2. `scope` del trampolino = classe dichiarante del magico (`mc`), `lsb = cid`.
3. `reject_static_bind`: rifiutare un oggetto non istanza di `cl.scope` («Cannot bind method C::m() to object of class X»); closure di metodo statico creata su oggetto → statica.
4. Estendere la matrice r28m con: contesto creatore istanza/statico × classe figlia × `bind`/`bindTo`/`call` verso figlia, madre, estranea.
5. Denti dai tre minimi.

## Residui (non passi indietro)

- `ArrayObject::getFlags()` mancante; `self::m(...)` nei trait: parse error (ogni pin).
- Testi «Failed to create closure from callable» (dichiarato).
