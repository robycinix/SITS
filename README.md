# S.I.T.S. - Sistema Informativo Territoriale Sociale

## Installazione

1. **Prerequisiti**: Assicurati di avere PHP 8.2+, Composer e Node.js installati.
2. **Installazione Dipendenze PHP**:
   ```bash
   composer install
   ```
3. **Installazione Dipendenze JS**:
   ```bash
   npm install
   ```
4. **Configurazione Ambiente**:
   - Copia `.env.example` in `.env`
   - Configura il database nel file `.env`
   - Genera la key: `php artisan key:generate`
5. **Database**:
   ```bash
   php artisan migrate --seed
   ```
6. **Avvio**:
   - Backend: `php artisan serve`
   - Frontend: `npm run dev`

## Struttura
Il progetto segue un'architettura DDD Lite in `app/Domain`.
