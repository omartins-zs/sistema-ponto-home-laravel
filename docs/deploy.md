# Deploy

## Produção

1. Configure `.env` (APP_URL, DB_*, `GOOGLE_CHAT_WEBHOOK_URL` opcional)
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force`
4. `php artisan db:seed --force` (apenas ambiente de homologação)
5. `npm ci && npm run build`
6. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
7. Configure fila: `php artisan queue:work` (notificações Chat)
8. Agende backup do MySQL

## Nginx (exemplo)

```nginx
root /var/www/sistema-ponto-home-laravel/public;
index index.php;
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## Checklist pós-deploy

- [ ] HTTPS ativo
- [ ] `APP_DEBUG=false`
- [ ] Permissões storage/bootstrap/cache
- [ ] Usuários reais criados (sem seed de demo em produção)
- [ ] Testes CI: `php artisan test`
