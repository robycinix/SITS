<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\Yaml\Yaml;
use App\Models\ConfigurazioneComune;
use Illuminate\Support\Facades\Config;

class MunicipalityConfigMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Identifica il comune (da User session o Header)
        $comuneId = $request->user()?->comune_id ?? $request->header('X-Municipality-ID') ?? 'default';

        // 2. Carica configurazione base da YAML
        $yamlPath = storage_path("tenants/{$comuneId}.yaml");
        $config = file_exists($yamlPath) ? Yaml::parseFile($yamlPath) : [];

        // 3. Carica override da DB
        // Nota: In un ambiente reale, gestire il caching qui è fondamentale
        try {
            $dbConfigs = ConfigurazioneComune::where('comune_id', $comuneId)->get();
            foreach ($dbConfigs as $dbConfig) {
                $config[$dbConfig->chiave] = $dbConfig->valore;
            }
        } catch (\Exception $e) {
            // Fallback se il DB non è ancora migrato o connesso
        }

        // 4. Inietta in Config di Laravel a runtime
        Config::set('sits.current_municipality', $comuneId);
        Config::set('sits.settings', $config);

        return $next($request);
    }
}
