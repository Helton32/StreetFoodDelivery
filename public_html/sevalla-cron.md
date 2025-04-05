# Configuration des tâches planifiées (CRON) sur Sevalla

Si votre application Laravel nécessite des tâches planifiées, vous devez configurer un cron job sur Sevalla pour exécuter le planificateur Laravel.

## Configuration via le panneau de contrôle de Sevalla

Dans votre panneau de contrôle Sevalla, recherchez la section "Tâches planifiées" ou "Cron jobs" et ajoutez la ligne suivante:

```
* * * * * cd /chemin/vers/votre/application && php artisan schedule:run >> /dev/null 2>&1
```

Remplacez `/chemin/vers/votre/application` par le chemin réel vers votre application sur le serveur Sevalla.

## Alternative : fichier crontab

Si vous avez accès à un terminal SSH, vous pouvez éditer le fichier crontab:

```bash
crontab -e
```

Puis ajoutez la ligne:

```
* * * * * cd /chemin/vers/votre/application && php artisan schedule:run >> /dev/null 2>&1
```

## Vérification

Pour vérifier que vos tâches planifiées fonctionnent correctement, vous pouvez ajouter une tâche de test:

1. Modifiez `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('log:cron-test')
             ->hourly();
}
```

2. Créez une commande de test:

```bash
php artisan make:command CronTest
```

3. Modifiez la commande (dans `app/Console/Commands/CronTest.php`):

```php
protected $signature = 'log:cron-test';
protected $description = 'Test cron jobs';

public function handle()
{
    \Log::info('Cron job ran successfully at ' . now());
    return 0;
}
```

4. Vérifiez les logs dans `storage/logs/laravel.log` pour confirmer que la tâche s'exécute.
