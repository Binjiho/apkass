<?php

namespace App\Services\Mypage;

use App\Models\Country;
use App\Models\User;
use App\Models\AbstractSetting;
use App\Models\AbstractApply;
use App\Models\RegistrationSetting;
use App\Models\RegistrationApply;
use App\Models\Affiliations;
use App\Models\Authors;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\NicePay\NicePayServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class MypageServices
 * @package App\Services
 */
class MypageServices extends AppServices
{
    public function indexService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['user'] = thisUser();
        return $this->data;
    }

    public function abstractService(Request $request)
    {
        $this->data['abstractSetting'] = AbstractSetting::first();
        $query = AbstractApply::withTrashed()->where(['user_sid'=>thisPK(), 'complete'=>'Y'])->orderByDesc('sid');
        $list = $query->paginate(20)->appends($request->query());
        $this->data['list'] = setListSeq($list);

        return $this->data;
    }

    public function registrationService(Request $request)
    {
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['registrationSetting'] = RegistrationSetting::first();
        $this->data['reg'] = RegistrationApply::withTrashed()->where(['user_sid'=>thisPK(), 'del'=>'N'])->orderByDesc('sid')->first();
        $this->data['price_unit'] = (thisUser()->country ?? '') == '1' ? 'domestic' : 'overseas';

        return $this->data;
    }
    public function receiptService(Request $request)
    {
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['registrationSetting'] = RegistrationSetting::first();
        $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
        $this->data['price_unit'] = $this->data['reg']->price_unit ?? 'domestic';

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'user-modify':
                return $this->userUpdate($request);
            case 'abstract-delete':
                return $this->abstractDelete($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            default:
                return notFoundRedirect();
        }
    }

    private function userUpdate(Request $request)
    {
        $this->transaction();

        try {

            $user = User::findOrFail($request->sid);

            $inputPassword = trim($request['password']);

            if ( (Hash::check($inputPassword, $user->password) ) || masterIp()) {

                $user->setByModifyData($request);
                $user->update();

                $this->dbCommit('사용자 - 회원정보 수정');

                return $this->returnJsonData('alert', [
                    'case' => true,
                    'msg' => '수정 되었습니다.',
                    'location' => $this->ajaxActionLocation('replace', route('mypage.personal')),
                ]);

            } else {
                return $this->returnJsonData('alert', [
                    'msg' => 'Passwords do not match.',
                ]);
            }
            

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function abstractDelete(Request $request)
    {
        $this->transaction();

        try {

            $abs = AbstractApply::findOrFail($request->sid);
            $abs->del='Y';
            $abs->deleted_at=date('Y-m-d H:i:s');
            $abs->update();

            $this->dbCommit('사용자 - 마이페이지 abstract 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => 'delete complete.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);


        } catch (\Exception $e) {
            return $this->dbRollback($e);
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
}
