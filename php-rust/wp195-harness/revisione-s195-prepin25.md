# Revisione pre-pin S-195, venticinquesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

15 sonde in `/private/tmp/claude-501/rev195aa/` (732 righe sorgente, 1538 di uscita) più 1 minimo in `min/`. Nessun panico, timeout, rc anomalo o uscita con `phpr:` (controllo di fuga: 0).
Cancello vs s192: `sonde-gate: 15 probes, 1538 lines · equal to oracle: previous 810, candidate 1361 · bites 33`. `min/`: `1 probes, 4 lines · equal to oracle: previous 4, candidate 1 · bites 3`. Contro s191: stessa riga (33).
Fuori cartella, 0 morsi: matrice generata di 700 casi (metodi/costruttori del prelude × 8 forme nome+posizionale) e 250 file dei cinque fuzz con semi nuovi (da 81000 a 85049).
0 morsi su: (b1) `from`/`tryFrom` × 22 forme × 15 vie; (b2) classi utente che estendono interne, omonimi in namespace, chiusure legate, prelude variadici, buchi; (a2); buchi e generatori corti; metodi del motore; marche; allargamento stretto e `#[\Deprecated]`.

## Morsi (1 radice, 33 righe, «was right»)

1. **`ArrayObject::__construct` rifiuta un `$iteratorClass` Stringable** — `min/m1_ao_stringable_iterclass.php:1-3`; `a01`/`a02` (13+13), `a03` (7).
   - `new ArrayObject([1,2],0,new S)` con `S::__toString()` = `'ArrayIterator'`: oracle `ok 2`; s192 `ok 2`; candidato `TypeError: … must be a class name derived from ArrayIterator, S given`.
   - Uguale in modo stretto, per sottoclassi (con e senza costruttore, via trait), `new $c`, `newInstance[Args]`, `__construct` richiamato, spread posizionale.
   Radice: `lower/prelude/spl.php`, `ArrayObject::__construct` (b3): il controllo `!is_string($iteratorClass) || !is_a(…)` scarta ogni non-stringa; Zend (`Z_PARAM_CLASS`) converte prima in stringa, anche sotto `strict_types`. s192 ignorava il terzo argomento.

## Azioni

1. Nel controllo: un oggetto con `__toString` (e gli scalari) si converte in stringa prima di `is_a`; un oggetto non convertibile alza `Error: Object of class X could not be converted to string`.
2. Nel messaggio usare il valore convertito (`NotIt given`, stringa vuota per `null`).
3. Dente dal minimo; matrice `iteratorClass` × tipi prima del prossimo giro.

## Residui (non passi indietro)

- Buco più eccedenza su un chiamato del prelude (`new ReflectionProperty(...['property'=>'p'],...['U'])`, `setDate(...['day'=>2],...[3])`, `offsetSet(...['value'=>'k'],...[5])`): oracle «Argument #1 not passed», candidato «expects exactly N arguments» (s192 riusciva o diceva altro).
- Firme corte dichiarate: `hash_init`/`hash_file` (`$options`), `setTime` (`$microsecond`), `SplFixedArray::fromArray` (`$preserveKeys`), `IteratorIterator::__construct` (`$class`): rifiuto dove Zend accetta (s192 rifiutava).
- `$f(...['bogus'=>…],...['bogus'=>…])` verso una funzione del prelude: «overwrites» invece di «Unknown named parameter».
- `ArrayObject`: `getIteratorClass()` assente, `getIterator()` ignora la classe, `ArrayIterator` con tre argomenti non rifiutato (uguali su s192).
- `$f=HC::s(...); $f(...['b'=>1],...[2])`: oracle in «zend_mm_heap corrupted», tolto dalle sonde.
