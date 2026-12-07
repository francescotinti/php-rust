# Revisione pre-pin S-195, quarantottesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

13 sonde in `/private/tmp/claude-501/rev195ax/` (473 righe, 400 etichette); fuzz nuovo `fuzzgen48.py` (semi 480000–486299): 1.650 file, 69.300 etichette. Nessun panic o blocco.
Cancello vs s192: `sonde-gate: 13 probes, 500 lines · equal to oracle: previous 229, candidate 406 · bites 16`. Per etichetta: 15 (p07:91 è solo allineamento).
w1 (catena): 0 morsi su 31.500 etichette di fuzz senza distruttori e su p01/p12. Resto di S-195 (p04–p11): 0.

## Morsi (due radici)

1. **Valore di un `return` parcheggiato e poi sostituito: distrutto DOPO i locali** — `min/superseded_return_dtor_late.php` #2,#12; p02 #1,3,4,7–13,15,16; fuzz `fb`/`fc` (17).
   `$l=new D('L'); try { return new D('R'); } finally { return 'x'; }`: oracle/s192 `~R~L`, candidato `~L~R` (metodi, generatori, `array_map`).
   Causa: W64 giusto, W65 sbagliato = z2: `gc_note_parked` (vm/exceptions.rs), chiamata da `gc_note_frame` (vm/mod.rs) dopo gli slot, annota il `Transfer::Return` rimasto in `Parked.transfers` e lo manda dietro i locali. PHP lo libera al `return` che lo sostituisce.
2. **`break` in try + `return` nel finally, dentro foreach: oggetto iterato dopo i locali** — `min/break_then_return_in_finally_dtor_order.php` #1–4,#9; p02 #21–23; `fe/fz_484015` #28.
   `foreach([new D('c2')] as $q){ try { $p=new D('e4'); break; } finally { return 'g6'; } }`: oracle/s192 `~c2~e4`, candidato `~e4~c2`.
   Causa: da W51 (v2/x1, compile/mod.rs `loop_jump`/`iter_pop`) l'iteratore è rilasciato e resta l'ordine che phpr dà su ogni pin per `foreach { $p=…; return; }`. s192 giusto per l'iteratore perso: decide l'utente.

## Residui (s192 uguale o peggiore)

- w1 `chain_parked`: `inside()` prende il PRIMO `EndFinally { start == tag }`; un try che inizia con un altro try ha lo stesso `start` → catena persa (`min/return_voided_inner_finally_not_chained.php` #6: oracle `c>a`, entrambi `c`).
- Variabile di foreach sovrascritta dopo un atterraggio: l'oggetto muore dopo il ritorno al chiamante (s192: all'uscita della funzione) — `min/overwritten_loop_var_dtor_delayed.php`.
- Locale di un generatore abbandonato: distrutto solo allo spegnimento (famiglia n).
- `function &r(){ try { return $s; } finally {…} }`: finally non eseguito (p07 #10).

## Azioni

1. Radice 1: liberare il `return` parcheggiato quando un altro lo sostituisce, o annotare `parked` prima degli slot.
2. Dente da `min/superseded_return_dtor_late.php` #2,#12.
3. Radice 2: delibera (natura del residuo w).
4. `inside()`: distinguere i try con lo stesso `start`.
5. Rilanciare `fuzzgen48.py` modi d/g dopo la cura.
