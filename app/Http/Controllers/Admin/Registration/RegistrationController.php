<?php

namespace App\Http\Controllers\Admin\Registration;

use App\Http\Controllers\Controller;
use App\Services\Admin\Registration\RegistrationServices;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    private $registrationServices;

    public function __construct()
    {
        $this->registrationServices = (new RegistrationServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'registrationConfig' => config("site.registration") ?? [],
            'main_key' => 'M3',
        ]);
    }

    public function index(Request $request)
    {
        $view = "admin.registration.index";
        return view($view, $this->registrationServices->indexService($request));
    }

    public function modify(Request $request)
    {
        $view = "admin.registration.upsert";
        return view($view, $this->registrationServices->upsertService($request));
    }

    public function resend(Request $request)
    {
        $view = "admin.registration.remail";
        return view($view, $this->registrationServices->remailService($request));
    }

    public function memo(Request $request)
    {
        $view = "admin.registration.popup.memo";
        return view($view, $this->registrationServices->memoService($request));
    }

    public function receipt(Request $request)
    {
        $view = "admin.registration.receipt";
        return view($view, $this->registrationServices->upsertService($request));
    }


    public function excel(Request $request)
    {
        $request->merge(['excel' => true]);
        return $this->registrationServices->indexService($request);
    }

    public function fileZip(Request $request)
    {
        $request->merge(['fileZip' => true]);
        return $this->registrationServices->indexService($request, $request->case ?? 'all');
    }


    public function data(Request $request)
    {
        return $this->registrationServices->dataAction($request);
    }
}
