<?php

namespace App\Http\Controllers\Abstracts;

use App\Http\Controllers\Controller;
use App\Services\Abstracts\AbstractsServices;
use Illuminate\Http\Request;

class AbstractsController extends Controller
{
    private $abstractsServices;

    public function __construct()
    {
        $this->abstractsServices = (new AbstractsServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'abstractConfig' => getConfig('abstracts'),
            'main_key' => 'M3',
        ]);
    }

    public function submission(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
//        return view('abstracts.not_page');
        return view('abstracts.submission');
    }

    public function submission_imsi(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('abstracts.submission');
    }

    public function awards(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('abstracts.awards');
    }
    public function awards_imsi(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('abstracts.awards_imsi');
    }

    public function guideline(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('abstracts.guideline');
    }

    public function regist(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('abstracts.regist', $this->abstractsServices->upsertService($request));
    }

    public function modify(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('abstracts.modify', $this->abstractsServices->upsertService($request));
    }



    public function complete(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('abstracts.complete', $this->abstractsServices->upsertService($request));
    }
    public function preview(Request $request)
    {
        view()->share([
            'sub_key' => 'S4',
        ]);
        return view('abstracts.preview', $this->abstractsServices->upsertService($request));
    }

    public function data(Request $request)
    {
        return $this->abstractsServices->dataAction($request);
    }
}
