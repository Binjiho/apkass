<fieldset>
    <legend class="hide">Online Registration</legend>

    <div class="register-preview-wrap">
        <img src="/assets/image/sub/img_register_preview.png" alt="">
        <p>Please make sure your information is correct.</p>
    </div>

    <div class="note-wrap mt-20">
        <p class="title">Note</p>
        <ul class="list-type list-type-dot">
            <li>결제를 진행하시기 전 입력하신 정보에 대하여 최종 확인 바랍니다. </li>
            <li>등록비 결제 완료 후 등록내역 및 결제방법 변경을 희망하시는 경우, 사무국(<a href="mailto:reg@apkass2026korea.org" class="underline">reg@apkass2026korea.org</a>)으로 연락 주시기 바랍니다. </li>
        </ul>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit text-center">
                Personal Information
            </div>
        </li>
        <li>
            <div class="form-tit">Registration No.</div>
            <div class="form-con">{{ $reg->reg_num ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">User ID (E-mail)</div>
            <div class="form-con">{{ $reg->user->uid ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Country</div>
            <div class="form-con">{{ $country_list[$reg->user->country ?? '']['name'] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Name (Kor.)</div>
            <div class="form-con">{{ $reg->user->name_kr ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Name (Eng.)</div>
            <div class="form-con">{{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Affiliation (Korean)</div>
            <div class="form-con">{{ $reg->user->sosok_kr ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Affiliation (English)</div>
            <div class="form-con">{{ $reg->user->affi ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Medical License Number</div>
            <div class="form-con">{{ $reg->user->license_number ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Cell Phone</div>
            <div class="form-con">{{ $reg->user->mobile ? '+'.$reg->user->ccode.' '.$reg->user->mobile : '' }}</div>
        </li>
        <li>
            <div class="form-tit"> Special Dietary</div>
            <div class="form-con">{{ $registrationConfig['special_diet'][$reg->special_diet ?? ''] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit text-center">
                Registration Information
            </div>
        </li>
        <li>
            <div class="form-tit">Registration Category</div>
            <div class="form-con">{{ $reg->getCategoryText() ?? '' }}</div>
        </li>
        @if($reg->category == 'A')
            <li>
                <div class="form-tit">Upload File</div>
                <div class="form-con">
                    <a href="{{ $reg->downloadUrl(1) }}" class="link">{{ $reg->filename1 ?? '' }}</a>
                </div>
            </li>
        @endif
        @if($reg->category == 'C' || $reg->category == 'D' || $reg->category == 'E' || $reg->category == 'F' || $reg->category == 'G')
            <li>
                <div class="form-tit">Upload File</div>
                <div class="form-con">
                    <a href="{{ $reg->downloadUrl(2) }}" class="link">{{ $reg->filename2 ?? '' }}</a>
                </div>
            </li>
        @endif

        @if($reg->category == 'H' || $reg->category == 'I')
            <li>
                <div class="form-tit">Upload File</div>
                <div class="form-con">
                    <a href="{{ $reg->downloadUrl(3) }}" class="link">{{ $reg->filename3 ?? '' }}</a>
                </div>
            </li>
        @endif
        <li>
            <div class="form-tit text-center">
                Optional Programs
            </div>
        </li>
        <li>
            <div class="form-tit">Golf Competition </div>
            <div class="form-con">{{ $reg->getGolfYnText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Welcome Reception</div>
            <div class="form-con">{{ $reg->getReceptionYnText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Gala Dinner</div>
            <div class="form-con">{{ $reg->getDinnerYnText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit text-center">
                Accompanying Person
            </div>
        </li>
        <li>
            <div class="form-tit">Registration of Accompanying Person</div>
            <div class="form-con">{{ $reg->getRegistrationAccompanyText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Golf Competition </div>
            <div class="form-con">{{ $reg->getGolfAccompanyText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Welcome Reception</div>
            <div class="form-con">{{ $reg->getReceptionAccompanyText(true) ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Gala Dinner</div>
            <div class="form-con">{{ $reg->getDinnerAccompanyText(true) ?? '' }}</div>
        </li>
        @if(!empty($reg->special_diet1_accompany))
            <li>
                <div class="form-tit">Special Dietary <br>Accompanying Person #1</div>
                <div class="form-con">{{ $registrationConfig['special_diet'][$reg->special_diet1_accompany ?? ''] ?? '' }}</div>
            </li>
        @endif
        @if(!empty($reg->special_diet2_accompany))
            <li>
                <div class="form-tit">Special Dietary <br>Accompanying Person #2</div>
                <div class="form-con">{{ $registrationConfig['special_diet'][$reg->special_diet2_accompany ?? ''] ?? '' }}</div>
            </li>
        @endif
        @if(!empty($reg->special_diet3_accompany))
            <li>
                <div class="form-tit">Special Dietary <br>Accompanying Person #3</div>
                <div class="form-con">{{ $registrationConfig['special_diet'][$reg->special_diet3_accompany ?? ''] ?? '' }}</div>
            </li>
        @endif
    </ul>

    <div class="price-box text-left">
        <strong class="tit text-orange">Total Amount: {{ $registrationConfig['price_unit'][$price_unit] }} {{ number_format($reg->tot_price) }}</strong>
        <div class="price-info">
            <ul class="list-type list-type-dot">
                <li id="category_text">{{ !empty($reg->sid) ? $reg->getCategoryText() ?? '' : '' }}</li>
                <li id="golf_yn_text">{{ !empty($reg->sid) ? $reg->getGolfYnText() ?? '' : '' }}</li>
                <li id="reception_yn_text"> {{ !empty($reg->sid) ? $reg->getReceptionYnText() ?? '' : '' }}</li>
                <li id="dinner_yn_text">{{ !empty($reg->sid) ? $reg->getDinnerYnText() ?? '' : '' }}</li>
                <li id="registration_accompany_text"> {{ !empty($reg->sid) ? $reg->getRegistrationAccompanyText() ?? '' : '' }}</li>
                <li id="golf_accompany_text">{{ !empty($reg->sid) ? $reg->getGolfAccompanyText() ?? '' : '' }}</li>
                <li id="reception_accompany_text">{{ !empty($reg->sid) ? $reg->getReceptionAccompanyText() ?? '' : '' }}</li>
                <li id="dinner_accompany_text">{{ !empty($reg->sid) ? $reg->getDinnerAccompanyText() ?? '' : '' }}</li>
            </ul>
        </div>
    </div>

    <div class="table-wrap">
        <table class="cst-table">
            <caption class="hide">Check Refund Policy</caption>
            <colgroup>
                <col style="width:25%;">
                <col style="width:25%;">
                <col>
            </colgroup>
            <thead>
            <tr>
                <th colspan="3">Check Refund Policy</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th rowspan="3">Cancellation Policy</th>
                <td colspan="2">
                    <strong class="text-skyblue" style="display:block; text-align:left;">- 등록 취소는 이메일(<a href="mailto:reg@apkass2026korea.org" style="color:#4aa3df; text-decoration:none;">reg@apkass2026korea.org</a>)을 통해서만 가능하며, 반드시 사무국의 확인(회신)을 받으셔야 합니다.<br>
					- 취소 요청 시 등록 계정 정보를 함께 보내주시기 바랍니다. <br>
					- 환불 처리에는 영업일 기준 최대 7일이 소요될 수 있습니다.<br>
					- 등록비 환불 시 발생하는 모든 은행 송금 수수료는 등록자 본인 부담입니다. </strong>
                </td>
            </tr>
            <tr>
                <th>2026년 8월 10일까지 환불 신청 시 </th>
                <td class="text-left">전액환불 </td>
            </tr>
            <tr>
                <th>2026년 8월 11일 이후 환불 신청 시 </th>
                <td class="text-left">환불불가 </td>
            </tr>
            <tr>
                <td colspan="3" style="background-color:#FFF7E9;">
                    <div class="checkbox-wrap cst text-center">
                        <label class="checkbox-group"><input type="checkbox" name="agree" id="agree" value="Y" {{ ($reg->agree ?? '')=='Y' ? 'checked' : '' }}>등록비 환불 규정에 동의합니다. </label>
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <ul class="write-wrap mt-20">
        <li>
            <div class="form-tit text-center text-navy">
                Select Payment Method
            </div>
        </li>
        <li>
            <div class="form-tit">Payment Method</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['payment_method'] as $key => $val)
                        @continue($key == 'F')
                        <label class="radio-group"><input type="radio" name="payment_method" id="payment_method_{{ $key }}" value="{{ $key }}" {{ ($reg->payment_method ?? '') == $key ? 'checked' : '' }}>{{ ($key=='C' ? '카드결제' : '계좌이체') }}</label>
                    @endforeach
                </div>
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> 송금인명</div>
            <div class="form-con">
                <input type="text" name="send_name" id="send_name" value="{{ $reg->send_name }}" class="form-item">
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> 송금일</div>
            <div class="form-con">
                <input type="text" name="send_date" id="send_date" value="{{ $reg->send_date ?? '' }}" class="form-item" dateminpicker readonly>
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">은행명</div>
            <div class="form-con">하나은행</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">예금주</div>
            <div class="form-con">대한관절경학회</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">계좌번호</div>
            <div class="form-con">177-910024-44204</div>
        </li>

    </ul>
    
</fieldset>

@section('reg-script')
    <script>
        //cancle
        $(document).on('click', '.btn-cancle', function() {
            if(confirm("등록이 최종 완료되지 않았습니다. 정말로 취소하시겠습니까?")){
                location.href="{{ route('registration.guideline') }}"
            }else{
                return false;
            }
        });

        $(document).on('submit', form, function () {
            if ( !$("[name='agree']").is(":checked") ) {
                alert('환불 규정 동의 후 등록이 가능합니다.');
                $("[name='agree']").focus();
                return false;
            }
            if ( !$("[name='payment_method']").is(":checked") ) {
                alert('결제방법을 선택해주세요.');
                $("[name='payment_method']").focus();
                return false;
            }
            if ( $("[name='payment_method']:checked").val() == 'B' ) {
                if ( $("[name='send_name']").val().length < 1 ) {
                    alert('송금인명을 입력해주세요.');
                    $("[name='send_name']").focus();
                    return false;
                }
                if ( $("[name='send_date']").val().length < 1 ) {
                    alert('송금일을 입력해주세요.');
                    $("[name='send_date']").focus();
                    return false;
                }
            }

            //캡챠
            @if(checkUrl() != 'admin')
            if ($("#captcha_input").val().length < 1 ) {
                alert('Please enter Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            if ( $("#captcha_input").data('chk') == 'N' ) {
                alert('Please check Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            @endif

            boardSubmit();
        });
    </script>
@endsection