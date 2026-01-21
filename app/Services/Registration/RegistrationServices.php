<?php

namespace App\Services\Registration;

use App\Models\Country;
use App\Models\User;
use App\Models\RegistrationApply;
use App\Models\RegistrationSetting;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\MailRealSendServices;
use App\Services\NicePay\NicePayServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class RegistrationServices
 * @package App\Services
 */
class RegistrationServices extends AppServices
{
    public function indexService(Request $request)
    {
        return $this->data;
    }

    public function applyService(Request $request)
    {
        $registrationConfig = config('site.registration');
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');

        $this->data['price_unit'] = $request->price_unit;

        $this->notLogined(); //로그인 체크
        $this->checkCountry($request->price_unit); //국가체크
        $round = $this->checkRound(); //차수 체크

        if($request->sid){
            $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
            $round = $this->data['reg']->round;
        }

        $this->data['round'] = $round;

        $this->notPeriod($round); //기간체크
        $this->isAlreadyRegist($request); //이미 등록되어있는지 체크

        /**
         * 선착순 인원 체크는 국내 / 국외 등록자 중 본인 +  Accompanying Person 인원 포함해서 체크 진행
         * 결제완료 기준이 아닌 등록 기준으로, 무통장 + 등록 완료하지 않은 DB 건까지 체크 진행합니다
         */
        $this->data['golf_limit'] = $registrationConfig['golf_limit'];
        $this->data['reception_limit'] = $registrationConfig['reception_limit'];
        $this->data['dinner_limit'] = $registrationConfig['dinner_limit'];

        $this->data['golf_tot'] = RegistrationApply::getOptionCount('golf');
        $this->data['reception_tot'] = RegistrationApply::getOptionCount('reception');
        $this->data['dinner_tot'] = RegistrationApply::getOptionCount('dinner');

        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        
        return $this->data;
    }

    public function previewService(Request $request)
    {
        $this->data['price_unit'] = $request->price_unit;
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        if($request->sid){
            $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
            $this->data['round'] = $this->data['reg']->round;
        }

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            case 'registration-create':
                return $this->registrationCreate($request);
            case 'registration-modify':
                return $this->registrationModify($request);

            case 'preview-create':
                return $this->previewCreate($request);
            default:
                return notFoundRedirect();
        }
    }

    private function captchaCompareServices(Request $request)
    {
        if($request->captcha_input === session('captcha')){
            $this->setJsonData('log', 'suc');

            $this->setJsonData('data', [
                $this->ajaxActionData('#captcha_input', 'chk', 'Y'),
                'log' => 'suc',
            ]);

            return $this->returnJson();
        }
        $this->setJsonData('data', [
            $this->ajaxActionData('#captcha_input', 'chk', 'N'),
            'log' => 'fail',
        ]);

        return $this->returnJson();
    }

    private function registrationCreate(Request $request)
    {
        $registrationConfig = config('site.registration');

        /**
         * 선착순 인원 체크는 국내 / 국외 등록자 중 본인 +  Accompanying Person 인원 포함해서 체크 진행
         * 결제완료 기준이 아닌 등록 기준으로, 무통장 + 등록 완료하지 않은 DB 건까지 체크 진행합니다
         */
        $golf_limit = $registrationConfig['golf_limit'];
        $reception_limit = $registrationConfig['reception_limit'];
        $dinner_limit = $registrationConfig['dinner_limit'];

        $golf_tot = RegistrationApply::getOptionCount('golf');
        $reception_tot = RegistrationApply::getOptionCount('reception');
        $dinner_tot = RegistrationApply::getOptionCount('dinner');

        $golf_self = ($request->golf_yn == 'Y') ? 1 : 0;
        $golf_accompany = (int)$request->golf_accompany;

        $reception_self = ($request->reception_yn == 'Y') ? 1 : 0;
        $reception_accompany = (int)$request->reception_accompany;

        $dinner_self = ($request->dinner_yn == 'Y') ? 1 : 0;
        $dinner_accompany = (int)$request->dinner_accompany;

        if($golf_limit < $golf_tot + $golf_self + $golf_accompany){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Golf Competition Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }
        if($reception_limit < $reception_tot + $reception_self + $reception_accompany){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Welcome Reception Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }
        if($dinner_limit < $dinner_tot + $dinner_self + $dinner_accompany){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Gala Dinner Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }

        $this->transaction();

        try {
            $reg = new RegistrationApply();
            $reg->setByData($request);
            $reg->save(); // created_at만 생성됨
            
            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 생성');
            
            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationModify(Request $request)
    {
        $registrationConfig = config('site.registration');

        /**
         * 선착순 인원 체크는 국내 / 국외 등록자 중 본인 +  Accompanying Person 인원 포함해서 체크 진행
         * 결제완료 기준이 아닌 등록 기준으로, 무통장 + 등록 완료하지 않은 DB 건까지 체크 진행합니다
         */
        $golf_limit = $registrationConfig['golf_limit'];
        $reception_limit = $registrationConfig['reception_limit'];
        $dinner_limit = $registrationConfig['dinner_limit'];

        $golf_tot = RegistrationApply::getOptionCount('golf',$request->user_sid);
        $reception_tot = RegistrationApply::getOptionCount('reception',$request->user_sid);
        $dinner_tot = RegistrationApply::getOptionCount('dinner',$request->user_sid);

        $golf_self = ($request->golf_yn == 'Y') ? 1 : 0;
        $golf_accompany = (int)$request->golf_accompany;

        $reception_self = ($request->reception_yn == 'Y') ? 1 : 0;
        $reception_accompany = (int)$request->reception_accompany;

        $dinner_self = ($request->dinner_yn == 'Y') ? 1 : 0;
        $dinner_accompany = (int)$request->dinner_accompany;

        if($golf_limit < $golf_tot + $golf_self + $golf_accompany){

            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Golf Competition Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }
        if($reception_limit < $reception_tot + $reception_self + $reception_accompany){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Welcome Reception Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }
        if($dinner_limit < $dinner_tot + $dinner_self + $dinner_accompany){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Gala Dinner Person.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }

        $this->transaction();

        try {
            $reg = RegistrationApply::findOrFail($request->sid);
            $reg->setByData($request);
            $reg->update(); // created_at만 생성됨
            
            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 수정');

            if($reg->complete_yn == 'N'){
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));
            }else{
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));
            }

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function previewCreate(Request $request)
    {
        $registrationConfig = config('site.registration');

        $this->transaction();

        try {
            $reg = RegistrationApply::findOrFail($request->sid);
            $reg->setByComplete($request);

            if($request->pay_method == 'C'){
                //카드결제
            }

            if($reg->complete != 'Y') {
                $country_list = Country::orderBy('sid')->get()->keyBy('sid');
                $country_name = $country_list[$reg->user->country ?? '']['name'] ?? '';
                
                if($reg->price_unit == 'overseas'){

                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->uid,
                        'body' => view("template.registration-overseas-create", ['reg' => $reg, 'country_name'=>$country_name])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-overseas-create');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                }else{
                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->uid,
                        'body' => view("template.registration-domestic-create", ['reg' => $reg, 'country_name'=>$country_name])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-domestic-create');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                }
                // END 메일 발송
            }

            $reg->complete = 'Y';
            $reg->complete_at = date('Y-m-d H:i:s');

            $reg->update(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 수정');

            $msg = "APKASS 2026 Korea & ICKAS 2026 등록 신청이 완료되었습니다!";
            if($reg->price_unit == 'overseas'){
                $msg = "Thank you for registering for APKASS 2026 Korea & ICKAS 2026!";
            }
            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => $msg,
                'location' => $this->ajaxActionLocation('replace', route('registration.complete',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    // 로그인 안되어있을때
    private function notLogined()
    {
        if ( thisAuth()->check() ) {
            return 'suc';
        }else{
            return authRedirect();
        }
    }

    private function checkCountry($price_unit)
    {
//        if (isAdmin()) { // 어드민패스
//            return 'suc';
//        }

        if ( thisAuth()->check() ) {
            if ( $price_unit == 'domestic' ){
                if (thisUser()->country != '1'){
                    return errorRedirect('replace', "Please apply Overseas Registration", route('registration.apply',['price_unit'=>'overseas']));
                }
            }else{
                if (thisUser()->country == '1'){
                    return errorRedirect('replace', "Please apply Domestic Registration", route('registration.apply',['price_unit'=>'domestic']));
                }
            }
        }
        return 'suc';
    }
    private function checkRound()
    {
        //Early 기간 중 등록비 입금 또는 카드결제가 완료되지 않은 상태에서 Early 기간이 종료되어 Regular 기간으로 전환되는 경우, 등록비가 자동으로 변경되지 않음
        //Regular 기간 시작 후 DB 변경 요청 예정입니다.
        $regSetting = RegistrationSetting::first();

        $now = \Carbon\Carbon::now();
        $sdate1 = \Carbon\Carbon::parse($regSetting->sdate1);
        $edate1 = \Carbon\Carbon::parse($regSetting->edate1);

        $sdate2 = \Carbon\Carbon::parse($regSetting->sdate2);
        $edate2 = \Carbon\Carbon::parse($regSetting->edate2);

        // 2. 시작일보다 이전인 경우
        if ($now->lessThan($sdate1)) {
            $round = 0;
        }
        if ($now->greaterThan($sdate1) && $now->lessThan($edate1)) {
            $round = 1;
        }
        if ($now->greaterThan($sdate2) && $now->lessThan($edate2)) {
            $round = 2;
        }
        if ($now->greaterThan($edate2)){
            $round = 3;
        }


        // 기간외 등록관리 설정이없거나 기간외 등록관리 기간에 포함안된다면
        if (!thisUser()->isUserRegAccept()) {
            return $round;
        }else{
            $exception_round = thisUser()->myExceptionDate->reg_round;
            return $exception_round;
        }

    }



    // 등록및 수정 기간 아닐때
    private function notPeriod($round)
    {
//        if (masterIp()) { // 개발자 패스
//            return 'suc';
//        }

        // 1. 기간 외 체크
        if (thisUser()->isUserRegAccept() ) {
            return 'suc';
        }

        // 2. 시작일보다 이전인 경우
        if ($round < 1) {
            return errorRedirect('replace', "The submission period has not started yet.", route('registration.guideline'));
        }

        // TODO : 3차는 에러 처리
        // 현재 시간이 종료일보다 크면(지났으면) 에러 리다이렉트
        if ($round > 3) {
            return errorRedirect('replace', "The submission period has ended.", route('registration.guideline'));
        }

        return 'suc';
    }

    // 이미 등록되어있을때
    private function isAlreadyRegist(Request $request)
    {
        
        if($request->sid){
            $overseas = RegistrationApply::where(['del'=>'N','user_sid'=>thisPK()])->whereNotIn('sid',[$request->sid])->first();
        }else{
            $overseas = RegistrationApply::where(['del'=>'N','user_sid'=>thisPK()])->first();
        }

        if(!empty($overseas)){
            return errorRedirect('replace', "You have already pre-registered.", route('mypage.registration'));
        }

        return 'suc';
    }


}
