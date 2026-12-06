# Revisione pre-pin S-195, trentesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

12 sonde in `/private/tmp/claude-501/rev195af/` (`r30f_*`, 280 righe sorgente, 1357 di uscita), 7 minimi in `min/`, più una matrice generata in `gen/` (125 file, 139640 casi). Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 12 probes, 1357 lines · equal to oracle: previous 269, candidate 927 · bites 47` (s191: uguale). `min/`: `sonde-gate: 7 probes, 51 lines · equal to oracle: previous 13, candidate 12 · bites 26`. Matrice `gen/` giudicata PER ETICHETTA (il cancello riga per riga lì si disallinea): 203 morsi (11 was right, 44 new error, 148 lost error).
0 morsi su: is_callable/call_user_func/array_map, getClosure, closure di closure, namespace/anonime, `call()` su privati, trait, enum, buchi, generatori corti.

## Morsi (5 radici)

1. **`self::m(...)` in closure rilegata ad altro scope** («was right»/«new error») — `min/m1` #1-3,#7. Oracle/s192 valore; candidato Warning «Cannot bind method C::om() to object of class K» + null. Radice: `lower/expr.rs` `lower_partial_application` dà la classe LESSICALE; `calls.rs` `reject_static_bind` (g2) ora la confronta.
2. **Frame statico raggiunto da un'istanza** («lost error», 45) — `min/m6`, `r30f_static_on_inst.php:1…`. `$this->stat()` con dentro `static::um(...)`/`P::um(...)`: oracle «Non-static method P::um() cannot be called statically», s192 Error, candidato esegue su `$this`. Radice: `make_method_closure`, `ctx = frames.last().this` senza verificare che la funzione del frame non sia statica.
3. **Protetto di classe sorella → `__callStatic`** («lost error») — `min/m2`. Radice: `make_method_closure`, `visible_from` ignora la visibilità protetta per antenato comune e cade nel braccio trampolino.
4. **Metodo d'istanza senza oggetto non rifiutato** («lost error») — `min/m4`, `min/m7`, `r30f_iface_abstract.php:81,83`. `static::am(...)` da statico / closure con scope X senza `$this`: candidato crea closure `[false,"B",null,"am"]`. Radice: braccio visibile di `make_method_closure`, `bound.or(ctx)` = None accettato.
5. **`static::pm(...)` privato ridichiarato, contesto d'istanza** («lost error») — `min/m3`. Oracle «Call to private method K::pm() from scope P», s192 Error, candidato `["P::pm","K",1]`. Radice: ripiego lessicale di `closure_static_method` + `$this` di g1 (residuo del giro 27, ora senza errore).

## Azioni

1. `self`/`static` risolti sullo scope del frame a run time, non lessicali.
2. `ctx` solo se la funzione del frame non è statica.
3. Metodo d'istanza visibile senza oggetto → Error «Non-static method … cannot be called statically».
4. `visible_from` con la regola del prototipo protetto; ripiego lessicale solo per metodi statici.
5. Aggiungere `gen/` alla matrice, giudicata per etichetta.

## Residui (non passi indietro)

- `min/m5`: `P::pm(...)` da K con `__call` proprio: scope del trampolino P invece di K (per etichetta «lost error», il cancello non morde).
- `parent::m(...)`, `static::m(...)` nei trait, `self::from(...)` negli enum: parse error (ogni pin).
