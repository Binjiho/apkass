<?php

namespace App\Services\InnoPay;

use App\Models\Country;
use App\Services\AppServices;
use App\Models\QueryLog;
use App\Models\Fee;
use App\Models\RegistrationApply;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Class InnoPayServices
 * @package App\Services
 */
class InnoPayServices extends AppServices
{
    private $url = "https://api.innopay.co.kr/v1/transactions/pay"; // LIVE
    private $mode = 'LIVE'; // LIVE or TEST

    public function __construct()
    {
//        if (isDev()) {
//            $this->url = 'https://testpgapi.easypay.co.kr'; // TEST
//            $this->mode = 'TEST';
//        }

        $this->url = "https://api.innopay.co.kr/v1/transactions/pay";
        $this->key_domestic = env("INNOPAY_KEY_DOMESTIC");
        $this->key_overseas = env("INNOPAY_KEY_OVERSEAS");
    }

    public function returnAction(Request $request)
    {
        if($request['mid'] == 'pgkorar03m'){ //국내 결제
            $merchantKey = $this->key_domestic;
            $priceUnit = 'domestic';
        }else if($request['mid'] == 'pgkorar05m'){
            $merchantKey = $this->key_overseas;
            $priceUnit = 'overseas';
        }else{
            // MID가 매칭되지 않을 경우 예외 처리
            return view('innoPay.fail', [
                'code' => '9999',
                'msg' => '잘못된 가맹점 식별자(MID)입니다.',
                'payType' => 'Unknown',
            ]);
        }

        // 2. 라라벨 Http 클라이언트로 POST 요청 (JS의 fetch와 동일한 역할)
        $response = Http::withHeaders([
            'Payment-Token' => $request['paymentToken'], // 받은 토큰
            'Merchant-Key'  => $merchantKey,          // 부여받은 키
            'Content-Type'  => 'application/json; charset=UTF-8',
        ])->post($this->url, [
            'tid'        => $request['tid'],
            'mid'        => $request['mid'],
            'moid'       => $request['moid'],
            'amt'        => $request['amt'],
            'taxFreeAmt' => $request['taxFreeAmt'],
        ]);

        // 3. 결과 확인
        $result = $response->json();

        // 3. 에러 처리 (success가 false인 경우)
        if (!$response->successful() || ($result['success'] ?? false) === false) {
            $resCd = $result['error']['code'] ?? 'ERR';
            $resMsg = $result['error']['message'] ?? '통신 오류';
            return view('innoPay.fail', ['code' => $resCd, 'msg' => $resMsg]);
        }


        // ---------------------------------------------------------
        // 4. 결제 성공 처리 (success: true 인 경우)
        // ---------------------------------------------------------
        $payData = $result['data']; // 실제 결제 정보 객체
        $payType = $payData['etc']['mallReserved']; //결제 타입

        $userConfig = config('site.user');
        $registrationConfig = config('site.registration');

        switch ($payType) {
            case 'registration':
                $this->transaction();

                // MOID로 신청 데이터 찾기
                $reg = RegistrationApply::where('sid', $payData['etc']['mallUserId'])->first();
                $reg->payment_method = 'C';
                $reg->payment_status = 'C';
                $reg->payment_at = $payData['approvedAt'];
                $reg->tid = $payData['tid'];
                $reg->amt = $payData['amt'];
                $reg->taxFreeAmt = $payData['taxFreeAmt'];
                $reg->complete = 'Y';
                $reg->complete_at = now()->format('Y-m-d H:i:s');
                $reg->update();

                $this->dbCommit( ' 사용자 - 사전등록 카드 결제');

                // 결제 완료메일 발송
                $country_list = Country::orderBy('sid')->get()->keyBy('sid');
                $country_name = $country_list[$reg->user->country ?? '']['name'] ?? '';

                if($reg->price_unit == 'overseas'){

                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->uid,
                        'body' => view("template.registration-overseas-ok", ['reg' => $reg, 'country_name'=>$country_name, 'registrationConfig' => $registrationConfig, 'userConfig'=>$userConfig])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-overseas-ok');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                }else{
                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->uid,
                        'body' => view("template.registration-domestic-ok", ['reg' => $reg, 'country_name'=>$country_name, 'registrationConfig' => $registrationConfig, 'userConfig'=>$userConfig])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-domestic-ok');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                }

                $replaceUrl = url("registration/{$reg->price_unit}/complete/{$reg->sid}");
                break;

            default:
                break;

        }

        return view('innoPay.suc', [
            'payType' => $payType,
            'priceUnit' => $reg->price_unit ?? 'domestic',
            'replaceUrl' => ($replaceUrl ?? ''),
        ]);
    }

    // 거래요청 등록
//    public function transactionRegistration($payType, $sid)
//    {
//        switch ($payType) {
//            case 'FEE':
//                $goodsName = '회비 납부';
//                $amount = Fee::whereIn('sid', $sid)->sum('price');
//
//                $sid = implode(',', $sid); // 가맹점 필드에 보내려면 String 타입이여야함 회비 sid 값은 배열이라 잘라서 보냄
//                break;
//            case 'REG': //학술대회 사전등록
//                $goodsName = '학술대회 사전등록';
//                $reg = Registration::findOrFail($sid);
//                $amount = $reg->amount;
//                break;
//
//            default:
//                return [
//                    'status' => 'fail',
//                    'msg' => '유효하지 않은 거래 요청입니다.',
//                ];
//
//        }
//
//        $orderInfo = [
//            'goodsName' => $goodsName, // 상품명
//
////            'customerInfo' => [ // 고객정보 필수 아님
////                'customerId' => '고객 ID',
////                'customerName' => '고객명',
////                'customerMail' => '고객 Email',
////                'customerContactNo' => '고객 연락처(숫자만 허용)',
////                'customerAddr' => '고객 주소',
////            ],
//        ];
//
//        $response = Http::post("{$this->url}/api/ep9/trades/webpay", [
//            'mallId' => $this->mid,
//            'shopOrderNo' => $this->makeOrderNo($payType),
//            'amount' => $amount,
//            'payMethodTypeCode' => '11', // 신용카드
//            'currency' => '00', // 원화
//            'returnUrl' => url("api/easyPay/{$payType}/result"),
//            'deviceTypeCode' => (isMobile() ? 'mobile' : 'pc'),
//            'clientTypeCode' => '00', // 고정값
//            'langFlag' => 'KOR', // KOR: 한국어, ENG:영어, JPN:일본어, CHN:중국어
//
//            'orderInfo' => $orderInfo,
//
//            'shopValueInfo' => [ // 가맹점 필드: String 타입
//                'value1' => $sid,
////                'value2' => '',
////                'value3' => '',
////                'value4' => '',
////                'value5' => '',
////                'value6' => '',
////                'value7' => '',
//            ],
//        ]);
//
//        $data = $response->json();
//
////        dd($data);
//
//        if (!$response->successful() || $data['resCd'] != '0000') {
//            return [
//                'status' => 'fail',
//                'msg' => ($data['resMsg'] ?? 'ERROR'),
//            ];
//        }
//
//        return [
//            'status' => 'suc',
//            'url' => $data['authPageUrl'],
//        ];
//    }

    // 주문번호 생성
    private function makeOrderNo($payType)
    {
        $randomFloat = mt_rand() / mt_getrandmax();
        $randomString = (string)$randomFloat;
        $base64String = base64_encode($randomString);

        $orderId = $payType . '-' . substr($base64String, 0, 15);

        return $orderId;
    }

    // 상점 거래고유번호
    private function makeShopTransactionId($payType)
    {
        $time = now()->format('YmdHisv'); // 17자리 (ms)
        $rand = bin2hex(random_bytes(5)); // 10자리
        $pid = getmypid() ?: mt_rand(1000, 9999); // 4자리 내외

        return "{$payType}-T{$time}{$pid}{$rand}";
    }
}
