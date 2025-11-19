<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB; // <-- AGREGAR ESTO
use Doctrine\DBAL\Types\Type; // <-- AGREGAR ESTO
use Doctrine\DBAL\DBALException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // 💡 AGREGAR ESTE BLOQUE COMPLETO AQUI 💡
        try {
            if (! Type::hasType('enum')) {
                Type::addType('enum', 'Doctrine\DBAL\Types\StringType');
            }
            // Mapea ENUM al tipo 'enum' personalizado que acabamos de definir
            DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('enum', 'enum');
        } catch (DBALException $e) {
            // Manejo silencioso si la conexión a la DB falla o el tipo ya existe
        }
    }
}
