<?php

namespace App\Http\Controllers;

use App\Services\AmoCrm\AmoCrmService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Throwable;

class AmoCrmInstallController extends Controller
{
    public function __invoke(Request $request, AmoCrmService $amoCrm)
    {
        $code = (string) $request->query('code', '');
        if ($code === '') {
            abort(404);
        }

        try {
            $amoCrm->exchangeAuthorizationCode($code);
        } catch (Throwable $exception) {
            report($exception);

            return response('Не удалось завершить авторизацию amoCRM. Повторите подключение интеграции.', 500);
        }

        return response('Авторизация amoCRM сохранена. Это окно можно закрыть.');
    }
}
