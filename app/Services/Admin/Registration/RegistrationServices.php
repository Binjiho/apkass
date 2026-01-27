<?php

namespace App\Services\Admin\Registration;

use App\Models\RegistrationSetting;
use App\Models\RegistrationApply;
use App\Models\Country;
use App\Exports\RegistrationExcel;
use App\Models\Affiliations;
use App\Models\Authors;

use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use ZipArchive;


/**
 * Class RegistrationServices
 * @package App\Services
 */
class RegistrationServices extends AppServices
{
    private $registrationConfig;
    private $webRegsitrationServices;

    public function __construct()
    {
        $this->registrationConfig = config("site.registration");
        $this->registrationSetting = RegistrationSetting::first();
        $this->webRegsitrationServices = "App\\Services\\Registration\\RegistrationServices";
    }

    public function indexService(Request $request)
    {

        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');

        $this->data['registrationSetting'] = $this->registrationSetting;

        $li_page = $request->li_page ?? 20;
        $registrationCase = $request->case ?? '';

        $country = $request->country;
        $reg_num = $request->reg_num;
        $email = $request->email;
        $name_kr = $request->name_kr;
        $complete = $request->complewte;
        $round = $request->round;
        $category = $request->category;
        $payment_method = $request->payment_method;
        $payment_status = $request->payment_status;

        $query = RegistrationApply::orderByDesc('sid');

        switch ($registrationCase) {
            case 'elimination' :
                $query->where('del','Y');
                $excelName = 'Cancel_List';
                $query = $query->onlyTrashed();
                break;

            case 'domestic': # Korean
                $query->where(['del'=>'N', 'price_unit'=>'domestic']);
                $excelName = 'Korean_Registration_List';
                break;

            case 'overseas': # Overseas
                $query->where(['del'=>'N', 'price_unit'=>'overseas']);
//                $query->where('del', 'N')
//                    ->whereHas('user', function ($q) {
//                        $q->where('country', '!=', 1);
//                    });
                $excelName = 'Overseas_Registration_List';
                break;

            default:
                $query->where('del','N');
                $excelName = 'All_Registration_List';
                break;
        }

        $query->whereHas('user', function ($q) use ($country, $email , $name_kr) {
            if ($country) {
                $q->where('country', $country);
            }

            if ($email) {
                $q->where('uid', 'like', "%{$email}%");
            }

            if ($name_kr) {
                $q->where('name_kr', 'like', "%{$name_kr}%");
            }
        });

        if ($reg_num) {
            $query->where('reg_num', 'like', "%{$reg_num}%");
        }

        if ($complete) {
            $query->where('complete', $complete);
        }

        if ($round) {
            $query->where('round', $round);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($payment_method) {
            $query->where('payment_method', $payment_method);
        }

        if ($payment_status) {
            $query->where('payment_status', $payment_status);
        }


        // 엑셀 다운로드 할때
        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->lazy();
            $this->data['registrationConfig'] = $this->registrationConfig;
            $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
            return (new CommonServices())->excelDownload(new RegistrationExcel($this->data), date('Y-m-d')."_{$excelName}");
        }

        //fileZip 파일
        if ($request->fileZip) {
            $addedFilesCount = 0;
            $word_query = clone $query;
            $word_query->where('complete', 'Y');

            $zipFileName = 'RegistrationFile.zip';
//            $zipFileName = 'RegistrationFile_' . date('YmdHis') . '.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            $zip = new ZipArchive;

            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                foreach ($word_query->lazy() as $row) {
                    // 1~3번 파일을 루프로 처리하여 코드 중복 제거
                    for ($i = 1; $i <= 3; $i++) {
                        $realFileField = "realfile" . $i;
                        $nameFileField = "filename" . $i;

                        if (!empty($row->{$realFileField})) {
                            $filePath = public_path($row->{$realFileField});

                            if (file_exists($filePath)) {
                                // 압축 내부 파일명 (DB에 저장된 고유 파일명 사용)
                                // 만약 filename 필드가 없다면basename($filePath)를 사용하세요.
                                $zipInternalName = $row->{$nameFileField} ?: basename($filePath);

                                // 폴더 구조 없이 파일명만 넣어서 추가
                                $zip->addFile($filePath, $zipInternalName);
                                $addedFilesCount++;
                            } else {
                                \Log::warning("파일 없음(경로확인필요): " . $filePath);
                            }
                        }
                    }
                }
                $zip->close();
            } else {
                return response()->json(['error' => '압축 파일 생성 실패'], 500);
            }

            if ($addedFilesCount === 0) {
                // 생성된 빈 파일이 있다면 삭제
                if (file_exists($zipFilePath)) unlink($zipFilePath);
                return response()->json(['error' => '압축할 파일이 없습니다.'], 500);
            }

            return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
        }

        // 통계 작업

        $statBaseQuery = RegistrationApply::where('registration_apply.del', 'N');
        $this->data['total_cnt'] = (clone $statBaseQuery)->count();

        $this->data['domestic_cnt'] = (clone $statBaseQuery)
            ->whereHas('user', function ($q) {
                $q->where('country', 1);
            })
            ->count();

        $this->data['overseas_cnt'] = (clone $statBaseQuery)
            ->whereHas('user', function ($q) {
                $q->where('country', '!=', 1);
            })
            ->count();

        $this->data['statusCnt'] = (clone $statBaseQuery)
            ->select('payment_status')
            ->get()
            ->groupBy('payment_status')
            ->map(fn ($group) => $group->count());

        $this->data['countryCnt'] = (clone $statBaseQuery)
            ->whereHas('user', function ($q) {
                $q->select('country');
            })
            ->get()
            ->groupBy('user.country')
            ->map(fn ($g) => $g->count());

        $list = $query->paginate($li_page)->appends($request->query());

        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;

        $this->data['registrationCase'] =  ['case' => $registrationCase];


        return $this->data;
    }


    public function upsertService(Request $request)
    {
        $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
        $this->data['price_unit'] = $this->data['reg']->price_unit;
        $this->data['round'] = $this->data['reg']->round;
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');

        /**
         * 선착순 인원 체크는 국내 / 국외 등록자 중 본인 +  Accompanying Person 인원 포함해서 체크 진행
         * 결제완료 기준이 아닌 등록 기준으로, 무통장 + 등록 완료하지 않은 DB 건까지 체크 진행합니다
         */
        $registrationConfig = config('site.registration');
        $this->data['golf_limit'] = $registrationConfig['golf_limit'];
        $this->data['reception_limit'] = $registrationConfig['reception_limit'];
        $this->data['dinner_limit'] = $registrationConfig['dinner_limit'];

        $this->data['golf_tot'] = RegistrationApply::getOptionCount('golf');
        $this->data['reception_tot'] = RegistrationApply::getOptionCount('reception');
        $this->data['dinner_tot'] = RegistrationApply::getOptionCount('dinner');

        return $this->data;
    }

    public function remailService(Request $request)
    {
        $this->data['reg'] = RegistrationApply::withTrashed()->findOrFail($request->sid);

        $template_type = 'registration-'.$this->data['reg']->price_unit;
        if($this->data['reg']->payment_status == 'C'){
            $template_type.= '-ok';
        }else{
            $template_type.= '-create';
        }

        $this->data['template_type'] = $template_type;

        $country_list = Country::orderBy('sid')->get()->keyBy('sid');

        $country_name = $country_list[$this->data['reg']->user->country ?? '']['name'] ?? '';

        $this->data['country_name'] = $country_name;
        
        return $this->data;
    }

    public function memoService(Request $request)
    {
        $registration = RegistrationApply::findOrFail($request->sid);
        
        $this->data['registration'] = $registration;

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'time-save':
                return $this->timeSave($request);

            case 'registration-modify':
                return $this->registrationModify($request);
            case 'registration-delete':
                return $this->registrationDelete($request);
            case 'registration-restore':
                return $this->registrationRestore($request);

            case 'resend-mail':
                return $this->resendMail($request);
            case 'memo-write':
                return $this->memoWrite($request);
            case 'db-change':
                return $this->dbChange($request);


            default:
                return notFoundRedirect();
        }
    }

    private function timeSave(Request $request)
    {
        $this->transaction();

        try {
            $registrationSetting = RegistrationSetting::first();
            $registrationSetting->{$request->field} = $request->value;
            $registrationSetting->update();

            $this->dbCommit('관리자 - 사전등록세팅 시간변경');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '저장 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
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

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
    private function registrationDelete(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::findOrFail($request->sid);
            $registration->del='Y';
            $registration->deleted_at=date('Y-m-d H:i:s');
            $registration->update();

            $this->dbCommit('관리자 - 사전등록접수 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '삭제 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationRestore(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::withTrashed()->findOrFail($request->sid);
            $registration->del='N';
            $registration->deleted_at=null;
            $registration->update();

            $this->dbCommit('관리자 - 사전등록접수 원복');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '원복 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function resendMail(Request $request)
    {
        $reg = RegistrationApply::findOrFail($request->sid);
        if(empty($request->email)){
            $email = $reg->user->uid;
        }else{
            $email = $request->email;
        }

        $country_list = Country::orderBy('sid')->get()->keyBy('sid');
        $country_name = $country_list[$reg->user->country ?? '']['name'] ?? '';

        // 메일 발송
        $mailData = [
            'receiver_name' => $reg->user->first_name.' '.$reg->user->last_name,
            'receiver_email' => $email,
            'body' => view("template.".$request->template_type, ['reg' => $reg, 'country_name'=>$country_name])->render(),
        ];

        $mailResult = (new MailRealSendServices())->mailSendService($mailData, $request->template_type);

        if ($mailResult !== 'suc') {
            return $mailResult;
        }

        return $this->returnJsonData('alert', [
            'case' => true,
            'msg' => '재발송 되었습니다.',
            'winClose' => $this->ajaxActionWinClose(true),
        ]);
    }

    private function dbChange(Request $request)
    {
        $field = $request->field;
        $value = $request->value;

        $this->transaction();

        try {
            $registration = RegistrationApply::findOrFail($request->sid);
            $registration->{$field} = $value;

            # 입금 상태 변경 시
            if ($field === 'payment_status') {
                # 완료 또는 무료일 시 결제완료 시간을 현재 시간으로
                if (in_array($value, ['C', 'F']) ) {

                    if( empty($registration->payment_at) ){

                        $registration->payment_at = now();
                    }

                    if($registration->payment_method == 'B') {
                        $country_list = Country::orderBy('sid')->get()->keyBy('sid');
                        $country_name = $country_list[$registration->user->country ?? '']['name'] ?? '';

                        if($registration->price_unit == 'overseas'){

                            $mailData = [
                                'receiver_name' => $registration->user->first_name . ' ' . $registration->user->last_name,
                                'receiver_email' => $registration->user->uid,
                                'body' => view("template.registration-overseas-ok", ['reg' => $registration, 'country_name'=>$country_name])->render(),
                            ];

                            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-overseas-ok');

                            if ($mailResult !== 'suc') {
                                return $mailResult;
                            }
                        }else{
                            $mailData = [
                                'receiver_name' => $registration->user->first_name . ' ' . $registration->user->last_name,
                                'receiver_email' => $registration->user->uid,
                                'body' => view("template.registration-domestic-ok", ['reg' => $registration, 'country_name'=>$country_name])->render(),
                            ];

                            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-domestic-ok');

                            if ($mailResult !== 'suc') {
                                return $mailResult;
                            }
                        }
                        // END 메일 발송
                    }
                }

                # 미입금이면 다시 초기화
                if ($value === 'N') {
                    $registration->payment_at = null;
                }
            }

            if ($field === 'complete') {
                if ($value == 'Y') {
                    $registration->complete_at = now();
                }else{
                    $registration->complete_at = null;
                }
            }

            $registration->update();

            $this->dbCommit('관리자 - 사전등록접수 부분 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function memoWrite(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::findOrFail($request->sid);
            $registration->memo = $request->memo;
            $registration->update();

            $this->dbCommit('관리자 - 사전등록 메모 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }


}
