# Revisione pre-pin S-195, ventisettesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

21 sonde in `/private/tmp/claude-501/rev195ac/` (`r27c_*`, 1327 righe sorgente, 21039 di uscita; due sono una matrice di proprietà tipizzate) più 1 minimo in `min/`. Nessun panico, timeout, rc anomalo; fuga `phpr:` = 0.
Cancello vs s192: `sonde-gate: 21 probes, 21039 lines · equal to oracle: previous 15805, candidate 16394 · bites 2`. `min/`: `sonde-gate: 1 probes, 7 lines · equal to oracle: previous 6, candidate 1 · bites 6` (uguale contro s191).
Fuori cartella: fuzz nuovo `rev195ac/fuzzgen6.py` (gerarchie di classi, override con parametri rinominati, `parent::`, visibilità, `__call`, 13 vie interne; semi 270000–270059, 271000–271299, 272000–272499; giudice `fzcmp2.py`): solo la radice sotto.
0 morsi su (d1): sottoclassi, unserialize/clone/reflection, nomi e spread, 80 oggetti come `$array`, 1577 stringhe `is_numeric`; generatori corti, buchi con osservatori, `#[\Deprecated]`, serialize, callback, marche.

## Morsi (1 radice)

1. **Spread con nomi su una closure `static::m(...)`: errore nuovo** — `r27c_lsb.php:2,10` («new error»), `min/m1_lsb_fcc_named_spread.php:1-6`.
   - `class B{static function w($a=1){…} static function viaW($args){$f=static::w(...);return $f(...$args);}}`, `class D extends B{static function w($x=1,$y=2){…}}`, `D::viaW(['y'=>5])`: oracle `ok ["D","w",[1,5]]`; s192 `ok ["B","w",[5]]`; candidato `Error: Unknown named parameter $y`. Con corpo costante: «was right». Uguale via `call_user_func_array(static::m(...),…)`, da metodo d'istanza, e con pack tipizzato (TypeError falso).
   Radice: `vm/named_call.rs` `invoke_value_named`, braccio `Zval::Closure` con nome → `enter_authorized_named` lega i nomi sul metodo della closure; ma `static::m(...)` (`vm/calls.rs` `make_method_closure`) nasce sulla classe lessicale (debito LSB dichiarato). s192 passava lo spread per posizione: valore sbagliato in silenzio; il candidato ne fa un errore falso — la forma per cui il cancello è nato.

## Azioni

1. Far nascere la closure di `static::m(...)` sulla classe chiamata (cura del debito LSB).
2. In alternativa minima: su closure nate da `static::` tenere il passaggio per posizione di s192.
3. Dente dal minimo; matrice `static::/self::/$this->` FCC × override rinominato × spread con nomi, cufa, `#[\Deprecated]`.

## Residui (non passi indietro)

- Stessa radice: `static::dp(...)` notifica il Deprecated di `B::dp` (riga in più, il cancello non la conta).
- Buco con nomi via `parent::`/`self::`: la traccia dice `HK->m` invece di `HH->m` (s192 non aveva il frame).
- `call_user_func_array('B::m',…)` da istanza di D: `static::class` = B (s192 errava altrimenti).
- Metodo non statico chiamato staticamente mai rifiutato (113 casi fuzz, ogni pin).
- ArrayObject: `resource (stream) given`; NAN/INF/risorsa come `$flags` ed enum come `$array` accettati; `exchangeArray`, `ARRAY_AS_PROPS` mancanti; `ArrayIterator::__construct("x")` non rifiutato (uguali su s192).
