# Revisione pre-pin S-195, quarantaseiesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

49 sonde in `/private/tmp/claude-501/rev195av/` (2.442 righe, 1.631 etichette); fuzz `gen/fz46.py` (temporanei nell'istruzione che lancia; semi 490000–494339): 1.500 file, 39.000 etichette, **1 morso** (radice 3), nessun panic o blocco. Minimi in `min/`.
Cancello vs s192: `sonde-gate: 49 probes, 2126 lines · equal to oracle: previous 594, candidate 1070 · bites 19` (p4t1:22 e p4t2:22 «new error» sono solo allineamento: stesso Error su s192). Per etichetta: 22.
y2 (`flush_refused`, 9 sonde) e il resto di S-195 (buchi nominati, consegne, chiusure, cufa, unioni): zero morsi.

## Morsi (tre radici)

1. **Spazzata dell'atterraggio dentro una callback di builtin: distruttore perso fino allo shutdown** — `min/landing_sweep_in_callback_loses_dtor.php` = `p54` #1,#10,#12; `p50`–`p53` #41.
   `array_map(fn($o)=>land(), [new D('t'), 5]); echo "a";` (`land()` = try/foreach/throw/catch): oracle e s192 `CC~ta`, candidato `CCa` e `~t` a fine script.
   Causa: `Vm::unwind` → `sweep_at_landing` → `gc_sweep_impl(None, true)` (vm/exceptions.rs): la spazzata sincrona gira sotto il builtin che tiene l'array degli argomenti; la nota della prima callback è spesa, poi il builtin rilascia senza nota.
2. **Argomento temporaneo di un builtin distrutto prima del `catch`** — `p20` #1–5,#18; `p22` #1–5,#18; `p1t` #33; `min/trace_holds_builtin_arg.php` #1–3,#6.
   `try { foreach([1,2] as $b){ str_repeat(new S('s'),2); } } catch(LogicException $x){ echo 'C'; $x=null; }`: oracle/s192 `C~s`, candidato `~sC`. PHP lo tiene vivo nella traccia; s192 coincide solo se `$x` è rilasciata subito (p24: s192 sbagliato). Causa: stessa spazzata sincrona.
3. **Eccezione parcheggiata e sostituita: il suo distruttore gira annidato in quello di un locale** — `p30` #1,#10; `fe/fz_494100_206.php` #17; `min/parked_exc_dtor_nested.php`.
   `$r1=new D('5'); try { throw new XE('11'); } finally { try { throw new RuntimeException('x'); } catch(LogicException $e){} }` con distruttori che chiamano una funzione: oracle/s192 `!5^11`, candidato `^11!5`. Senza `foreach`: non è x3; ipotesi (non letta nel codice): `Parked.throws` rilasciato dopo i locali del frame (x2/v4). Coi soli `echo` il candidato è giusto, s192 no.

## Residui (s192 uguale o peggiore)

- `getIterator()` che lancia dentro `foreach`+`try` in un ciclo: Error; `current()` che lancia: ciclo infinito (`min/getiter_throw_in_loop.php` #1,#2,#4).
- Bind rifiutato su chiusura temporanea: l'oggetto catturato distrutto dopo l'istruzione (p06 #1–7).
- Gestore che lancia con un temporaneo sulla pila: distruttore mai eseguito (p35 #1).

## Azioni

1. `sweep_at_landing`: non consumare le note di valori ancora vivi (rimetterle) o spazzata leggera quando l'atterraggio è sotto una chiamata host.
2. Radice 2: delibera o dichiarazione.
3. Radice 3: annotare le eccezioni parcheggiate dopo i locali, senza annidamento.
4. Denti dai tre minimi.
