<?php

namespace App\Http\Controllers\Admin\Abstracts;

use App\Http\Controllers\Controller;
use App\Services\Admin\Abstracts\AbstractsServices;
use Illuminate\Http\Request;

class AbstractController extends Controller
{
    private $abstractServices;

    public function __construct()
    {
        $this->abstractServices = (new AbstractsServices());

        view()->share([
            'abstractConfig' => config("site.abstracts") ?? [],
            'main_key' => 'M2',
        ]);
    }

    public function index(Request $request)
    {
        $view = "admin.abstracts.index";
        return view($view, $this->abstractServices->indexService($request));
    }

    public function upsert(Request $request)
    {
        $view = "admin.abstracts.upsert";
        return view($view, $this->abstractServices->upsertService($request));
    }

    public function resendMail(Request $request)
    {
        $view = "admin.abstracts.remail";
        return view($view, $this->abstractServices->remailService($request));
    }

    public function memo(Request $request)
    {
        $view = "admin.abstracts.popup.memo";
        return view($view, $this->abstractServices->memoService($request));
    }


    public function excel(Request $request)
    {
        $request->merge(['excel' => true]);
        return $this->abstractServices->indexService($request);
    }

    public function wordIndividual(Request $request)
    {
        $request->merge(['wordIndividual' => true]);
        return $this->abstractServices->indexService($request, $request->case ?? 'all');
    }
    
    public function word(Request $request)
    {
        $request->merge(['word' => true]);
        return $this->abstractServices->indexService($request);
    }

    public function wordZip(Request $request)
    {
        $request->merge(['wordZip' => true]);
        return $this->abstractServices->indexService($request, $request->case ?? 'all');
    }

    public function fileZip(Request $request)
    {
        $request->merge(['fileZip' => true]);
        return $this->abstractServices->indexService($request, $request->case ?? 'all');
    }

    public function figureZip(Request $request)
    {
        $request->merge(['figureZip' => true]);
        return $this->abstractServices->indexService($request, $request->case ?? 'all');
    }

    public function data(Request $request)
    {
        return $this->abstractServices->dataAction($request);
    }
}
