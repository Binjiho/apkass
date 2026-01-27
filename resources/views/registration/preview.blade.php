@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="page-tit-wrap mt-0">
                <h3 class="page-tit">Online Registration</h3>
            </div>

            <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="preview-create">
                <input type="hidden" name="user_sid" id="user_sid" value="{{ thisUser()->sid ?? 0 }}" readonly>
                <input type="hidden" name="round" id="round" value="{{ $round ?? 0 }}" readonly>
                <input type="hidden" name="price_unit" id="price_unit" value="{{ $price_unit ?? '' }}" readonly>
                <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>

                @include('registration.form.preview_frm_'.$price_unit)

                @if(checkUrl() != 'admin')
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">Security Check</h4>
                    </div>
                    <ul class="write-wrap">
                        <li>
                            <div class="form-con">
                                @include('components.captcha')
                                <p class="text-blue mt-10">* For information security, you can register as a member after entering the text written above.</p>
                            </div>
                        </li>
                    </ul>
                @endif

                <div class="btn-wrap text-center">
                    <a href="#n" class="btn btn-type1 color-type4 btn-line btn-cancle">Cancel</a>
                    <a href="{{ route('registration.apply',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) }}" class="btn btn-type1 color-type5 btn-line">Modify</a>
                    <button type="submit" class="btn btn-type1 color-type6">Completed</button>
                </div>
            </form>

        </div>
    </article>
@endsection

@section('addScript')
    <script>
        // 기존의 isMobile 함수가 있다면 이름을 살짝 바꿔서 백업해둡니다.
        if (typeof isMobile === 'function') {
            isMobile = undefined;
        }
    </script>

    <script type="text/javascript" src="https://pg.innopay.co.kr/tpay/js/v1/innopay.js"></script>
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('registration.data') }}';

        //캡챠
        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });


        $(document).on('click', '[name=payment_method]', function() {
            const _val = $(this).val();
            $(".bank_li").hide();
            $(".card_li").hide();

            if(_val == 'B'){
                $(".bank_li").show();
            }else{
                $(".card_li").show();
                $("[name=send_name]").val('');
                $("[name=send_date]").val('');
            }
        });

        const boardSubmit = () => {

            if($("[name='payment_method']:checked").val() == 'C'){
                if($("[name='price_unit']").val() == 'domestic'){
                    innopay.goPay({
                        payMethod:"CARD", // 결제 수단 (CARD,BANK,VBANK,EPAY,OPCARD,EBANK)
                        mid:"pgkorar03m", // 가맹점 MID (필수)
                        moid:generateRandomString(), // 가맹점에서 생성한 주문번호 셋팅
                        goodsName:"registration", // 상품명 (필수)
                        // amt:1000, // 결제 금액
                        taxFreeAmt:$("#tot_price").val(), // 결제 금액 (필수)
                        buyerName:"{{ $reg->user->first_name ?? '' }}{{ $reg->user->last_name ?? '' }}", // 고객명 (필수)
                        buyerTel:"{{ str_replace('-','',$reg->user->mobile ?? '') }}", // 고객전화번호 (필수)
                        buyerEmail:"{{ $reg->user->uid ?? '' }}", // 고객이메일 (필수)
                        returnUrl:"https://apkass2026korea.org/innoPay/return", // 인증결과 전송 URL (필수)
                        // goodsCnt:1, // 상품 개수 (선택)
                        mallReserved:'registration', // 결제 TYPE (TODO)
                        mallUserId:"{{ $reg->sid }}", // 상품 sid (TODO)
                    })
                }else{
                    innopay.goPay({
                        payMethod:"OPCARD", // 결제 수단 (CARD,BANK,VBANK,EPAY,OPCARD,EBANK)
                        mid:"pgkorar05m", // 가맹점 MID (필수)
                        currency:"USD",
                        moid:generateRandomString(), // 가맹점에서 생성한 주문번호 셋팅
                        goodsName:"registration", // 상품명 (필수)
                        amt:$("#tot_price").val()*100, // 결제 금액
                        // taxFreeAmt:$("#tot_price").val(), // 결제 금액 (필수)
                        buyerName:"{{ $reg->user->first_name ?? '' }}{{ $reg->user->last_name ?? '' }}", // 고객명 (필수)
                        buyerTel:"{{ str_replace('-','',$reg->user->mobile ?? '') }}", // 고객전화번호 (필수)
                        buyerEmail:"{{ $reg->user->uid ?? '' }}", // 고객이메일 (필수)
                        returnUrl:"https://apkass2026korea.org/innoPay/return", // 인증결과 전송 URL (필수)
                        // goodsCnt:1, // 상품 개수 (선택)
                        mallReserved:'registration', // 결제 TYPE (TODO)
                        mallUserId:"{{ $reg->sid }}", // 상품 sid (TODO)
                    })
                }

            }else{
                let ajaxData = newFormData(form);

                if( $(".tinymce").length > 0 ){
                    ajaxData.append('purpose', tinymce.get('purpose').getContent());
                }
                callMultiAjax(dataUrl, ajaxData);
            }

        }
    </script>

    @yield('reg-script')
@endsection
