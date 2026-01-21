<?php

namespace App\Http\Controllers\InnoPay;

use App\Http\Controllers\Controller;
use App\Services\InnoPay\InnoPayServices;
use Illuminate\Http\Request;

class InnoPayController extends Controller
{
    private $innoPayServices;

    public function __construct()
    {
        $this->innoPayServices = (new InnoPayServices());
    }

    public function test(Request $request)
    {
        return view('innoPay.test');
    }

    public function return(Request $request)
    {
        return $this->innoPayServices->returnAction($request);
    }

    public function data(Request $request)
    {
        return $this->innoPayServices->dataAction($request);
    }
}
