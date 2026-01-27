<fieldset>
    <legend class="hide">Online Registration</legend>

    <div class="register-preview-wrap">
        <img src="/assets/image/sub/img_register_preview.png" alt="">
        <p>Please make sure your information is correct.</p>
    </div>

    <div class="note-wrap mt-20">
        <p class="title">Note</p>
        <ul class="list-type list-type-dot">
            <li>Please review your information if it is correctly entered. </li>
            <li>If you wish to change the registration details after payment, please contact to secretariat(<a href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a>). </li>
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
            <div class="form-tit">Name</div>
            <div class="form-con">{{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Affiliation</div>
            <div class="form-con">{{ $reg->user->affi ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Cell Phone</div>
            <div class="form-con">{{ $reg->user->mobile ? '+'.$reg->user->ccode.' '.$reg->user->mobile : '' }}</div>
        </li>
        <li>
            <div class="form-tit">Special Dietary</div>
            <div class="form-con">{{ $registrationConfig['special_diet'][$reg->special_diet ?? ''] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit text-center">
                Registration Category
            </div>
        </li>
        <li>
            <div class="form-tit">Registration Fee</div>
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
                <th colspan="3">Check Refund Policy </th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th rowspan="3">Cancellation Policy</th>
                <td colspan="2" class="text-left">
                    <ul class="list-type list-type-bar text-skyblue">
                        <li>Cancellation requests must be sent via e-mail (<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>) and must be confirmed by the Secretariat.</li>
						<li>Please include your registration account details in the request.</li>
						<li>The refund process may take up to 7 days to complete.</li>
						<li>All bank charges incurred during the refund process must be borne by the registrant.</li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Cancellation by August 10, 2026</th>
                <td class="text-left">Full Refund</td>
            </tr>
            <tr>
                <th>Cancellation from August 11, 2026</th>
                <td class="text-left">No Refund</td>
            </tr>
            <tr>
                 <td colspan="3" style="background-color:#FFF7E9;">
                    <div class="checkbox-wrap cst text-center">
                        <label class="checkbox-group"><input type="checkbox" name="agree" id="agree" value="Y" {{ ($reg->agree ?? '')=='Y' ? 'checked' : '' }}>I fully understand and agree with the cancellation and refund policy</label>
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
                        <label class="radio-group"><input type="radio" name="payment_method" id="payment_method_{{ $key }}" value="{{ $key }}" {{ ($reg->payment_method ?? '') == $key ? 'checked' : '' }}>{{ $val }}</label>
                    @endforeach
                </div>
            </div>
        </li>

        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Sender’s Name</div>
            <div class="form-con">
                <input type="text" name="send_name" id="send_name" value="{{ $reg->send_name }}" class="form-item">
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Remittance Date</div>
            <div class="form-con">
                <input type="text" name="send_date" id="send_date" value="{{ $reg->send_date ?? '' }}" class="form-item" dateminpicker readonly>
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Bank Name</div>
            <div class="form-con">KEB  HANA BANK</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Account Beneficiary</div>
            <div class="form-con">KOREAN ARTHROSCOPY SOCIETY</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Account Number</div>
            <div class="form-con">253-890023-64138</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Swift Code</div>
            <div class="form-con">KOEXKRSE</div>
        </li>
        <li class="bank_li" style="{{ ($reg->payment_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Bank Address</div>
            <div class="form-con">04523) 35, EULJI-RO, Jung-GU, Seoul, South Korea</div>
        </li>
        <li class="card_li" style="{{ ($reg->payment_method ?? '') == 'C' ? '' : 'display:none;' }}">
            <div class="form-con">
                <ul class="list-type list-type-dot">
                    <li>Payment by credit card is possible only through the online registration system.</li>
                    <li>All service charges of credit cards are to be paid by the registrants.</li>
                    <li>The actual charged amount may differ according to the exchange rate.</li>
                </ul>
            </div>
        </li>
    </ul>
</fieldset>

@section('reg-script')
    <script>
        //cancle
        $(document).on('click', '.btn-cancle', function() {
            if(confirm("Registration has not been completed. Do you really want to cancel?")){
                location.href="{{ route('registration.guideline') }}"
            }else{
                return false;
            }
        });

        $(document).on('submit', form, function () {
            if ( !$("[name='agree']").is(":checked") ) {
                alert('Registration is available after agreeing to the cancellation policy.');
                $("[name='agree']").focus();
                return false;
            }
            if ( !$("[name='payment_method']").is(":checked") ) {
                alert('Please select Payment Method.');
                $("[name='payment_method']").focus();
                return false;
            }
            if ( $("[name='payment_method']:checked").val() == 'B' ) {
                if ( isEmpty($("[name='send_name']").val()) ) {
                    alert('Please enter Sender’s Name.');
                    $("[name='send_name']").focus();
                    return false;
                }
                if ( isEmpty($("[name='send_date']").val()) ) {
                    alert('Please enter Remittance Date.');
                    $("[name='send_date']").focus();
                    return false;
                }
            }

            //캡챠
            @if(checkUrl() != 'admin')
                if (isEmpty($("#captcha_input").val())) {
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