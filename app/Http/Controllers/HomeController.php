<?php

namespace App\Http\Controllers;


use App\Console\Commands\GenerateSitemap;
use App\Jobs\SendEmailWithDataJob;
use App\Models\City;
use App\Services\AmoCrm\AmoCrmService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{



    public function index(Request $request)
    {

        $cities = City::all()->sortBy('name');
        $page = 'лестницы';
        return view('index', compact('cities'), ['pages' => $page] );


    }

    public function wood(Request $request)
    {
        $cities = City::all()->sortBy('name');;
        $page = 'деревянные лестницы';
        return view('wood', compact('cities'), ['pages' => $page] );
    }



    public function otdelka(Request $request)
    {
        $cities = City::all()->sortBy('name');;
        $page = 'отделка лестниц';
        return view('otdelka', compact('cities'), ['pages' => $page] );
    }

    //user_agreement

    public function user_agreement(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'отделка лестниц';
        return view('user_agreement', compact('cities'), ['pages' => $page] );
    }



    public function fire(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'пожарные лестницы';


        $currentCity = [
            'nominative_name' => 'Москва',
            'region_name' => 'Московской области',
        ];


        $housesPrices = [
            1 => 'Цена от 250 000 р.',
            2 => 'Цена от 300 000 р.',
            3 => 'Цена от 200 000 р.',
            4 => 'Цена от 300 000 р.',
            5 => 'Цена от 250 000 р.',
            6 => 'Цена от 150 000 р.',
            7 => 'Цена от 250 000 р.',
            8 => 'Цена от 250 000 р.',
            9 => 'Цена от 200 000 р.',
            10 => 'Цена от 200 000 р.',
            11 => 'Цена от 200 000 р.',
            12 => 'Цена от 200 000 р.',
            13 => 'Цена от 200 000 р.',
            14 => 'Цена от 70 000 р.',
            15 => 'Цена от 250 000 р.',
            16 => 'Цена от 250 000 р.',
            17 => 'Цена от 200 000 р.',
            18 => 'Цена от 200 000 р.',
            19 => 'Цена от 400 000 р.',
            20 => 'Цена от 250 000 р.',
        ];


        $title = [
            1 => 'Пожарная лестница',
            2 => 'Пожарная лестница',
            3 => 'Пожарная лестница',
            4 => 'Пожарная лестница',
            5 => 'Пожарная лестница',
            6 => 'Вертикальная пожарная лестница ',
            7 => 'Пожарная лестница',
            8 => 'Пожарная лестница',
            9 => 'Пожарная лестница',
            10 => 'Пожарная лестница',
            11 => 'Пожарная лестница',
            12 => 'Пожарная лестница',
            13 => 'Пожарная лестница',
            14 => 'Лестница для производств ',
            15 => 'Лестница для производств',
            16 => 'Пожарная лестница',
            17 => 'Технологические лестницы .',
            18 => 'Технологические лестницы ',
            19 => 'Лестница для производств ',
            20 => 'Лестница для производств ',
        ];


        $galleries = [];

        for ($i = 1; $i <= 20; $i++) {
            $galleries[$i] = [
                'id'    => $i,
                'title' => "Пожарная лестница № {$i}",
                'price' => $housesPrices[$i] ?? 'Цена уточняется',
            ];
        }



        $path = public_path('images/fire-catalog');

        $files = scandir($path);

        $catalog = [];

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;

            // только картинки
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) continue;

            // имя без расширения
            $name = pathinfo($file, PATHINFO_FILENAME);

            // определяем ID товара (число до точки)
            $id = explode('.', $name)[0];


            $title_arr = [
                1 => 'Пожарная лестница',
                2 => 'Пожарная лестница',
                3 => 'Пожарная лестница',
                4 => 'Пожарная лестница',
                5 => 'Пожарная лестница',
                6 => 'Вертикальная пожарная лестница ',
                7 => 'Пожарная лестница',
                8 => 'Пожарная лестница',
                9 => 'Пожарная лестница',
                10 => 'Пожарная лестница',
                11 => 'Пожарная лестница',
                12 => 'Пожарная лестница',
                13 => 'Пожарная лестница',
                14 => 'Лестница для производств ',
                15 => 'Лестница для производств',
                16 => 'Пожарная лестница',
                17 => 'Технологические лестницы',
                18 => 'Технологические лестницы ',
                19 => 'Лестница для производств ',
                20 => 'Лестница для производств ',
            ];



            if (!isset($catalog[$id])) {
                $catalog[$id] = [
                    'id'     => $id,
                    'title'  => "{$title_arr[$id]} №{$id}",
                    'price'  => $galleries[$id]['price'] ?? 'Цена уточняется',
                    'images' => [],
                ];
            }

            $catalog[$id]['images'][] = $file;
        }



        // сортировка по номеру товара
        ksort($catalog);



        return view('fire', compact('cities'), ['pages' => $page, 'houses' => $catalog] );
    }


    public function fireItem($id)
    {

        $cities = City::all()->sortBy('name');
        $page = 'пожарные лестницы';

        $housesPrices = [
            1 => 'Цена от 250 000 р.',
            2 => 'Цена от 300 000 р.',
            3 => 'Цена от 200 000 р.',
            4 => 'Цена от 300 000 р.',
            5 => 'Цена от 250 000 р.',
            6 => 'Цена от 150 000 р.',
            7 => 'Цена от 250 000 р.',
            8 => 'Цена от 250 000 р.',
            9 => 'Цена от 200 000 р.',
            10 => 'Цена от 200 000 р.',
            11 => 'Цена от 200 000 р.',
            12 => 'Цена от 200 000 р.',
            13 => 'Цена от 200 000 р.',
            14 => 'Цена от 70 000 р.',
            15 => 'Цена от 250 000 р.',
            16 => 'Цена от 250 000 р.',
            17 => 'Цена от 200 000 р.',
            18 => 'Цена от 200 000 р.',
            19 => 'Цена от 400 000 р.',
            20 => 'Цена от 250 000 р.',
        ];


        $title_arr = [
            1 => 'Пожарная лестница',
            2 => 'Пожарная лестница',
            3 => 'Пожарная лестница',
            4 => 'Пожарная лестница',
            5 => 'Пожарная лестница',
            6 => 'Вертикальная пожарная лестница ',
            7 => 'Пожарная лестница',
            8 => 'Пожарная лестница',
            9 => 'Пожарная лестница',
            10 => 'Пожарная лестница',
            11 => 'Пожарная лестница',
            12 => 'Пожарная лестница',
            13 => 'Пожарная лестница',
            14 => 'Лестница для производств ',
            15 => 'Лестница для производств',
            16 => 'Пожарная лестница',
            17 => 'Технологические лестницы .',
            18 => 'Технологические лестницы ',
            19 => 'Лестница для производств ',
            20 => 'Лестница для производств ',
        ];


        $desc = [
            19 => 'Каркас лестницы металлические ступени под ступеньки из нержавейки рифленой',
            20 => 'Лестница из металла ступени лист алюминиевый рифленый ',
        ];





        $title = "{$title_arr[$id]} №{$id}";
        $price = $housesPrices[$id] ?? 'Цена уточняется';
        $desc = $desc[$id] ?? '';

        $path = public_path('images/fire-catalog');
        $files = scandir($path);

        $images = [];

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) continue;

            $name = pathinfo($file, PATHINFO_FILENAME);
            $fileId = explode('.', $name)[0];

            if ((int)$fileId === (int)$id) {
                $images[] = $file;
            }
        }

        if (empty($images)) {
            abort(404);
        }

        return view('fire-item', [
            'id'     => $id,
            'title'  => $title,
            'price'  => $price,
            'images' => $images,
            'cities' => $cities,
            'pages'  => $page,
            'desc'  => $desc,

        ]);
    }



    public function spiral(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'винтовые лестницы';



        return view('spiral', compact('cities'), ['pages' => $page] );
    }

    public function floating(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'консольные-парящие лестницы';
        return view('floating', compact('cities'), ['pages' => $page] );
    }
    public function mezzaninearea(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'антресольный этаж';
        return view('mezzaninearea', compact('cities'), ['pages' => $page] );
    }

    public function perila(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'ограждения и перила';

        return view('perila', [
            'cities' => $cities,
            'pages' => $page,
            'perilaSections' => config('perila.sections'),
            'perilaProducts' => \App\Support\PerilaCatalog::products(),
            'perilaTypes' => config('perila.types'),
            'perilaReviews' => config('perila.reviews'),
            'perilaMontage' => config('perila.montage'),
        ]);
    }

    public function perilaItem($id)
    {
        $id = (int) $id;
        $product = \App\Support\PerilaCatalog::product($id);
        if (!$product) {
            abort(404);
        }

        $images = \App\Support\PerilaCatalog::productImages($id);
        if (empty($images)) {
            abort(404);
        }

        $cities = City::all()->sortBy('name');
        $page = 'ограждения и перила';

        return view('perila-item', [
            'id' => $id,
            'title' => $product['title'],
            'price' => $product['price'],
            'images' => $images,
            'cities' => $cities,
            'pages' => $page,
        ]);
    }

    public function otkat(Request $request)
    {
        $cities = City::all()->sortBy('name');
        $page = 'лестницы';
        return view('otkat', compact('cities'), ['pages' => $page] );
    }

    public function fence(Request $request)
    {
        $cities = City::all()->sortBy('name');;
        $page = 'лестницы';
        return view('fence', compact('cities'), ['pages' => $page] );
    }

    public function thanks(Request $request)
    {
        $cityId = $request->input('city') ?? null;

        $city = $cityId ? City::findOrFail($cityId) : null;

        $page = '';

        return view('thank', compact('city'), ['pages' => $page]);
    }

    public function sendMail(Request $request)
    {


        $phoneDigits = preg_replace('/\D+/', '', (string) $request->input('phone', ''));
        if (strlen((string) $phoneDigits) > 11) {
            return back()->withInput()->withErrors([
                'phone' => 'Номер телефона введён неправильно',
            ]);
        }

        $referer = (string) $request->header('referer');
        $amo_request_city = '';
        $pageName = 'Лестницы-lestnici-pod-klyuch.ru';

        if (str_contains($referer, '/fire')) {
            $pageName = 'Страница - пожарные  лестницы';
        }
        elseif (str_contains($referer, '/mezzaninearea')) {
            $pageName = 'Страница - антресольный этаж';
        }
        elseif (str_contains($referer, '/wood')) {
            $pageName = 'Страница - Деревянные лестницы';
        }
         elseif (str_contains($referer, '/otdelka')) {
            $pageName = 'Страница - Отделка лестниц';
        }
         elseif (str_contains($referer, '/spiral')) {
            $pageName = 'Страница - Винтовые лестницы';
        }
         elseif (str_contains($referer, '/floating')) {
            $pageName = 'Страница - Консольные-Парящие лестницы';
        }




        $message = "<h5>Сообщение с сайта lestnici-pod-klyuch.ru</h5>
            <p>Страница заявки: " . $pageName . "</p>
            <p>Телефон клиента - " . $request->phone . "</p>
           ";
        if($request->forma_name){
            $message .= "<p>Форма заявки -" . $request->forma_name . "</p>";
        }
        else{
            $message .= "<p>Форма заявки - Заказали обратный звонок </p>";
        }

        if ($request->filled('page_url')) {
            $message .= '<p>Адрес страницы - ' . e($request->input('page_url')) . '</p>';
        }
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $utmKey) {
            if ($request->filled($utmKey)) {
                $message .= '<p>' . e($utmKey) . ' - ' . e($request->input($utmKey)) . '</p>';
            }
        }


        $city = City::where('id', $request->city_id)->get()->firstOrFail();
        $amo_request_name = '';
        if ($request->name <> '') {
            $message .= "<p>Имя клиента - " . $request->name . "</p>";
            $amo_request_name = $request->name;
        }

        if ($city->name <> '') {
            $message .= "<p>Город клиента - " . $city->name . "</p>";
            $amo_request_city = $city->name;
        }

        $details = [
            'message' => $message
        ];

        $utm = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $utmKey) {
            $utm[$utmKey] = (string) ($request->input($utmKey) ?: $request->cookie($utmKey) ?: '');
        }

        $dedupKey = 'amocrm-lead:' . sha1(
            preg_replace('/\D+/', '', (string) $request->phone) . '|' . $request->ip()
        );
        if (!Cache::add($dedupKey, 1, now()->addSeconds(90))) {
            return redirect()->route('thanks', ['city' => $city->id]);
        }

        try {
            $amoResult = app(AmoCrmService::class)->submit([
                'site' => 'lestnici-pod-klyuch.ru',
                'name' => $amo_request_name,
                'phone' => $request->phone,
                'email' => (string) $request->input('email', ''),
                'city' => $amo_request_city ?? '',
                'form_name' => (string) ($request->forma_name ?: 'Заказ консультации'),
                'page' => (string) ($request->input('page_url') ?: ($pageName . ($request->forma_name ? ' - ' . $request->forma_name : ''))),
                'utm' => $utm,
            ]);
            if (($amoResult['status'] ?? '') !== 'sent') {
                Log::error('Заявка не создана в amoCRM', [
                    'status' => (string) ($amoResult['status'] ?? 'unknown'),
                    'reason' => (string) ($amoResult['reason'] ?? ''),
                ]);
            } else {
                Log::info('Заявка передана в amoCRM', [
                    'lead_id' => $amoResult['lead_id'] ?? null,
                    'contact_id' => $amoResult['contact_id'] ?? null,
                ]);
            }
        } catch (\Throwable $exception) {
            Log::error('Заявка сохранена без передачи в amoCRM', [
                'error' => $exception->getMessage(),
            ]);
        }

        //SendEmailWithDataJob::dispatch($details);

        return redirect()->route('thanks', ['city' => $city->id]);
    }

    public function redirectToHome()
    {
        $city = session('city');

        $url = $city ? route('home', ['city' => $city]) : route('home');

        return Redirect::to($url);
    }
}
