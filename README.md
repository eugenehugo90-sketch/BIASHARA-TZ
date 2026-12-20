# BIASHARA PRO TZ

Mwanzo wa project ya PHP kwa mfumo wa kusimamia biashara mbalimbali Tanzania.

## Mahitaji
- PHP 8.1+
- PostgreSQL (database itaunganishwa katika hatua inayofuata)
- Web server inayotumikisha `public/` kama document root

## Kuendesha kwenye kompyuta
```bash
php -S localhost:8000 -t public
```
Kisha fungua http://localhost:8000

## Muundo
- `public/` — mafaili yanayoonekana kwa mtumiaji
- `app/` — PHP helpers na logic
- `database/schema.sql` — mwanzo wa database
- `.env.example` — mfano wa environment variables

## Muhimu
Toleo hili ni ukurasa wa mwanzo wa project (UI scaffold) tu. Halina login halisi, database connection, mauzo au malipo. Takwimu zinazoonekana kwenye dashboard ni za mfano. Usitumie data za wateja halisi mpaka authentication, database, validation, backups na ruhusa za watumiaji zikamilike.
