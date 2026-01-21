<?php

namespace App\Services\Abstracts;

use App\Models\User;
use App\Models\Country;
use App\Models\AbstractSetting;
use App\Models\AbstractApply;
use App\Models\Affiliations;
use App\Models\Authors;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\MailRealSendServices;
//use App\Services\NicePay\NicePayServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class AbstractsServices
 * @package App\Services
 */
class AbstractsServices extends AppServices
{
    private $abstractConfig;

    public function __construct()
    {
        $this->abstractConfig = config("site.abstracts");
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

    // 등록및 수정 기간 아닐때
    private function notPeriod()
    {
//        if (masterIp()) { // 개발자 패스
//            return 'suc';
//        }

        $absSetting = AbstractSetting::first();

        $now = \Carbon\Carbon::now();
        $sdate = \Carbon\Carbon::parse($absSetting->sdate);
        $edate = \Carbon\Carbon::parse($absSetting->edate);

        // 2. 시작일보다 이전인 경우
        if ($now->lessThan($sdate)) {
            return errorRedirect('replace', "The submission period has not started yet.", route('abstract.submission'));
        }

        // 현재 시간이 종료일보다 크면(지났으면) 에러 리다이렉트
        if ($now->greaterThan($edate)) {
            return errorRedirect('replace', "The submission period has ended.", route('abstract.submission'));
        }

        return 'suc';
    }

    public function indexService(Request $request)
    {
        return $this->data;
    }

    public function upsertService(Request $request)
    {
        $this->notLogined();
        $this->notPeriod();

        $this->data['step'] = $request->step ?? '1';
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['maxAddCnt'] = $this->abstractConfig['maxAddCnt'];

        if(!empty($request->sid)){
            $this->data['abs'] = AbstractApply::findOrFail($request->sid);
            $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        }
        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'abstract-step1':
                return $this->step1Services($request);
            case 'abstract-step2':
                return $this->step2Services($request);
            case 'abstract-step3':
                return $this->step3Services($request);

            case 'add-affiliation':
                return $this->addAffiliationServices($request);
            case 'add-author':
                return $this->addAuthorServices($request);
//            case 'change-topic':
//                return $this->changeTopic($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            default:
                return notFoundRedirect();
        }
    }

    private function step1Services(Request $request)
    {
        $this->transaction();

        try {
            if(!empty($request->sid)){
                $abs = AbstractApply::findOrFail($request->sid);
            }else{
                $abs = new AbstractApply();

                $abs->setByStep1($request);
                $abs->save(); // created_at만 생성됨
            }

            $this->affiDeleteRestore($request, $abs->sid);

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step1 생성');

            if($request->modify == 'Y'){
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.modify',['step'=>'2','sid'=>$abs->sid]) ));
            }
            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.regist',['step'=>'2','sid'=>$abs->sid]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function step2Services(Request $request)
    {
        $this->transaction();
        
        try {
            $abs = AbstractApply::findOrFail($request->sid);

            $abs->setByStep2($request);
            $abs->update();

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step2 생성');

            if($request->modify == 'Y'){
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.modify',['step'=>'3','sid'=>$abs->sid]) ));
            }

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.regist',['step'=>'3','sid'=>$abs->sid]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function step3Services(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            if($abs->complete != 'Y'){
                $code_prefix = 'A-';

                $maxRegnum = AbstractApply::withTrashed()->where('complete', 'Y')
                    ->where('reg_num', 'LIKE', "{$code_prefix}%")
                    ->max(\DB::raw("CAST(SUBSTRING(reg_num, LENGTH('$code_prefix') + 1) AS UNSIGNED)"));

                $nextNumber = ($maxRegnum ?? 0) + 1;
                $reg_num = $code_prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                // 생성된 regnum을 request에 추가
                $request->merge(['reg_num' => $reg_num]);
            }

            $abs->setByStep3($request);

            if($request->modify == 'Y'){
                // 발송 완료된 이메일을 저장할 배열
                $sentEmails = [];

//                // 1. 등록자 메일 발송
//                $registrantEmail = $abs->user->uid;
//
//                if (!empty($registrantEmail)) {
//                    $mailData = [
//                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
//                        'receiver_email' => $registrantEmail,
//                        'body' => view("template.abstract-create", ['abs' => $abs])->render(),
//                    ];
//
//                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');
//
//                    if ($mailResult !== 'suc') {
//                        return $mailResult;
//                    }
//
//                    //사무국
//                    $mailData = [
//                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
//                        'receiver_email' => 'abstract@apkass2026korea.org',
//                        'body' => view("template.abstract-create", ['abs' => $abs])->render(),
//                    ];
//
//                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');
//
//                    if ($mailResult !== 'suc') {
//                        return $mailResult;
//                    }
//
//                    // 발송 리스트에 추가
//                    $sentEmails[] = $registrantEmail;
//                }
//
//                // 2. 저자들(발표자, 교신저자) 메일 발송
//                $authors = $abs->authors;
//
//                foreach ($authors as $author) {
//                    // 발표자 또는 교신저자인 경우에만 체크
//                    if ($author->presenter_yn == 'Y') {
//                        $currentEmail = $author->email;
//
//                        // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
//                        if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {
//
//                            $mailData = [
//                                'receiver_name' => $author->first_name . ' ' . $author->last_name,
//                                'receiver_email' => $currentEmail,
//                                'body' => view("template.abstract-create", ['abs' => $abs])->render(),
//                            ];
//
//                            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');
//
//                            if ($mailResult !== 'suc') {
//                                return $mailResult;
//                            }
//
//                            // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
//                            $sentEmails[] = $currentEmail;
//                        }
//                    }
//                }

                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('mypage.abstract') ));
            }else{
                if($abs->complete != 'Y') {
                    // 발송 완료된 이메일을 저장할 배열
                    $sentEmails = [];

                    // 1. 등록자 메일 발송
                    $registrantEmail = $abs->user->uid;

                    if (!empty($registrantEmail)) {
                        $mailData = [
                            'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
                            'receiver_email' => $registrantEmail,
                            'body' => view("template.abstract-create", ['abs' => $abs])->render(),
                        ];

                        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                        if ($mailResult !== 'suc') {
                            return $mailResult;
                        }

                        // 발송 리스트에 추가
                        $sentEmails[] = $registrantEmail;

                        //사무국
                        $mailData = [
                            'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
                            'receiver_email' => 'abstract@apkass2026korea.org',
                            'body' => view("template.abstract-create", ['abs' => $abs])->render(),
                        ];

                        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                        if ($mailResult !== 'suc') {
                            return $mailResult;
                        }
                    }

                    // 2. 저자들(발표자, 교신저자) 메일 발송
                    $authors = $abs->authors;

                    foreach ($authors as $author) {
                        // 발표자 또는 교신저자인 경우에만 체크
                        if ($author->presenter_yn == 'Y' || $author->c_author_yn == 'Y') {
                            $currentEmail = $author->email;

                            // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
                            if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {

                                $mailData = [
                                    'receiver_name' => $author->first_name . ' ' . $author->last_name,
                                    'receiver_email' => $currentEmail,
                                    'body' => view("template.abstract-create", ['abs' => $abs])->render(),
                                ];

                                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                                if ($mailResult !== 'suc') {
                                    return $mailResult;
                                }

                                // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
                                $sentEmails[] = $currentEmail;
                            }
                        }
                    }
                    // END 메일 발송
                }

                $abs->complete = 'Y';
                $abs->complete_at = date('Y-m-d H:i:s');
                $abs->update(); // created_at만 생성됨

                $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step3 생성');

                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.complete',['sid'=>$abs->sid]) ));
            }





        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function affiDeleteRestore(Request $request, $abs_sid){

// ====================================== affiliation (affiliation 등록 및 수정) ================================================================================
        // Affiliation 제거
        if( isset($abs_sid) ){
            Affiliations::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->affiliation_ord ?? [] as $key => $val) {
                $setData = [
                    'abs_sid' => $abs_sid,
                    'country' => $request->country[$key] ?? null,
                    'department' => $request->department[$key] ?? null,
                    'affi' => $request->affi[$key] ?? null,
                ];

                $abstractAffiliation = new Affiliations();
                $abstractAffiliation->setByData($setData);
                $abstractAffiliation->save();
            }
        }
// ====================================== //affiliation (affiliation 등록 및 수정) ===============================================================================

// ====================================== author (author 등록 및 수정) ================================================================================
        // Author 삭제
        if( isset($abs_sid) ) {
            Authors::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->author_ord ?? [] as $key => $val) {
                $eq = $val;

                $setData = [
                    'abs_sid' => $abs_sid,
                    'presenter_yn' => ($request->input("presenter_yn") == $eq ? 'Y' : 'N'),
                    'c_author_yn' => (in_array($eq, $request->input("c_author_yn") ) ? 'Y' : 'N'),
                    'first_name' => $request->first_name[$key],
                    'last_name' => $request->last_name[$key],
                    'email' => $request->email[$key],
                    'phone' => $request->phone[$key] ?? null,
                    'affiliation' => $request->input("affiliation_check_{$eq}"),
                ];

                $abstractAuthor = new Authors();
                $abstractAuthor->setByData($setData);
                $abstractAuthor->save();
            }
        }
// ====================================== //author (author 등록 및 수정) ===============================================================================
    }

    private function addAffiliationServices(Request $request)
    {
        $this->data['eq'] = $request->eq;
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');

        return $this->returnJsonData('after', [
            $this->ajaxActionHtml('.target-affiliation:last', view('abstracts.include.affiliation', $this->data)->render()),
        ]);
    }

    private function addAuthorServices(Request $request)
    {
        $this->data['eq'] = $request->eq;
        $this->data['maxAddCnt'] = $this->abstractConfig['maxAddCnt'];
        $this->data['affiliations_count'] = $request->affiliations_count;

        return $this->returnJsonData('after', [
            $this->ajaxActionHtml('.target-author:last', view('abstracts.include.author', $this->data)->render()),
        ]);
    }

//    private function changeTopic(Request $request)
//    {
//        if($request->topic == '' || empty($request->topic)){
//            return $this->returnJsonData('result', [
//                'res' => 'NOT',
//                'msg' => 'Please select 1st Topic.',
//            ]);
//        }
//
//        // 워크숍/카테고리 구조 예외 처리
//        $subTopics = $this->abstractConfig['subtopic'][$request->topic]['sub'] ?? null;
////        $subTopics = $this->abstractConfig['topic'][$request->topic]['sub'] ?? null;
//
//        if (empty($subTopics) || !is_array($subTopics)) {
//            return $this->returnJsonData('result', [
//                'res' => 'NOT',
//                'msg' => 'There is no SubTopic.',
//            ]);
//        }
//
//        // 소분류 정제
//        $data = [];
//        foreach ($subTopics as $key => $name) {
//            if (!empty($name)) {
//                $data[] = ['key' => $key, 'name' => $name];
//            }
//        }
//
//        if (empty($data)) {
//            return $this->returnJsonData('result', [
//                'res' => 'NOT',
//                'msg' => '소분류가 없습니다.',
//            ]);
//        }
//
//        return $this->returnJsonData('result', [
//            'res' => 'SUC',
//            'msg' => '결과가 있습니다',
//            'items' => $data,
//        ]);
//    }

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

}
