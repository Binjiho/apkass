<fieldset>
    <legend class="hide">Online Registration</legend>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Personal Information</h4>
    </div>
    <div class="note-wrap">
        <p class="title">Note</p>
        <ul class="list-type list-type-dot">
            <li>Please confirm your information. It will be used as it is for the conference.</li>
            <li>If you wish to modify your information after completing online registration, please contact the secretariat. </li>
        </ul>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">User ID (Email)</div>
            <div class="form-con">{{ !empty($reg->sid) ? $reg->user->uid : thisUser()->uid ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Country</div>
            <div class="form-con">{{ !empty($reg->sid) ? $country_list[$reg->user->country ?? '']['name'] : $country_list[thisUser()->country ?? '']['name'] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Name</div>
            <div class="form-con">{{ !empty($reg->sid) ? $reg->user->first_name.' '.$reg->user->last_name : thisUser()->first_name.' '.thisUser()->last_name }}</div>
        </li>
        <li>
            <div class="form-tit">Affiliation</div>
            <div class="form-con">{{ !empty($reg->sid) ? $reg->user->affi : thisUser()->affi ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit">Cell Phone</div>
            <div class="form-con">{{ !empty($reg->sid) ? '+'.$reg->user->ccode.' '.$reg->user->mobile : '+'.thisUser()->ccode.' '.thisUser()->mobile ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Special Dietary</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['special_diet'] as $key => $val)
                    <label class="radio-group"><input type="radio" name="special_diet" id="special_diet_{{ $key }}" value="{{ $key }}" {{ ($reg->special_diet ?? '') == $key ? 'checked' : '' }}> {{ $val }} </label>
                    @endforeach
                </div>
            </div>
        </li>
    </ul>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Registration Category</h4>
    </div>
    <div class="table-wrap scroll-x">
        <table class="cst-table">
            <caption class="hide">Registration Category</caption>
            <colgroup>
                <col style="width:30%;">
                <col style="width:35%;">
                <col>
            </colgroup>
            <thead>
            <tr>
                <th>Category</th>
                <th>Early Registration <br>(February 2, 2026 ~ June 14, 2026)</th>
                <th>Regular Registration <br>(June 15, 2026 ~ August 10, 2026)</th>
            </tr>
            </thead>
            <tbody>

            @php
                /* TODO : 현재 Round 1,2 고정 = 날짜 따라서 되어있지않은상태 */
            @endphp

            @foreach($registrationConfig['category'] as $key => $val)
            <tr>
                <th>{{ $val }}</th>
                <td>
                    <div class="radio-wrap cst text-center">
                        <label class="radio-group">
                            <input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" data-name="{{ $val }}" data-price="{{ $registrationConfig['price'][$price_unit][$key][1] }}" {{ ($round ?? '') == '1' ? '' : 'disabled' }} {{ ($reg->category ?? '') == $key ? 'checked' : '' }}>{{ $registrationConfig['price_unit'][$price_unit] }} {{ $registrationConfig['price'][$price_unit][$key][1] }}
                        </label>
                    </div>
                </td>
                <td>
                    <div class="radio-wrap cst text-center">
                        <label class="radio-group">
                            <input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" data-name="{{ $val }}" data-price="{{ $registrationConfig['price'][$price_unit][$key][2] }}" {{ ($round ?? '') == '2' ? '' : 'disabled' }} >{{ $registrationConfig['price_unit'][$price_unit] }} {{ $registrationConfig['price'][$price_unit][$key][2] }}
                        </label>
                    </div>
                </td>
            </tr>
            @endforeach

            </tbody>
        </table>
    </div>
    <ul class="write-wrap mt-20">
        <!-- DR. / MD (APKASS Member) -->
        <li class="file1_li" style="{{ ($reg->category ?? '') == 'A' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Upload File</div>
            <div class="form-con">
                <ul class="list-type list-type-bar text-red">
                    <li>APKASS members are required to log in via the link on the right and upload either a screenshot of their membership status or a membership confirmation/renewal letter after completing the membership fee payment.</li>
                    <li>To check your APKASS membership status, please click the website <a href="https://apkass.org/membership-account/" target="_blank" class="btn btn-small color-type3">here</a></li>
                    <li>If there are any issues with the attached documents, the registration application may be rejected.</li>
                    <li>Attachable file formats : jpg, gif, png, pdf</li>
                </ul>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file1Name" id="file1Name" value="{{ $reg->filename1 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file1" class="figure_label">Attach File</label>
                    <input type="file" name="file1" id="file1" class="file-upload" accept=".jpg, .jpeg, .png, .gif, .pdf" data-accept="jpeg|jpg|png|gif|pdf" >
                    <input type="hidden" name="file1_del" id="file1_del" value="" readonly="">

                    @if (!empty($reg->filename1))
                        <div class="attach-file">
                            <a href="{{ $reg->downloadUrl(1) }}" target="_blank" class="link">
                                {{ $reg->filename1 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif

                </div>
            </div>
        </li>
        <!-- //DR. / MD (APKASS Member) -->
        <!-- Clinical & Research Fellow / Resident / Student / Nurse, / Therapist -->
        <li class="file2_li" style="{{ !empty($reg->sid) && in_array($reg->category,['C','D','E','F','G']) ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Upload File</div>
            <div class="form-con">
                <ul class="list-type list-type-bar text-red">
                    <li>Resident, <!-- Intern,  -->Student, Nurse, Therapist - in order to benefit from the special fee, a submission of your status confirmation<br>
                        (approval letter signed by the Head of Department or copy of your status ID) must be uploaded during the online registration</li>
                    <li>If there are any issues with the attached documents, the registration application may be rejected.</li>
                    <li>Attachable file formats : jpg, gif, png, pdf</li>
                </ul>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file2Name" id="file2Name" value="{{ $reg->filename2 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file2" class="figure_label">Attach File</label>
                    <input type="file" name="file2" id="file2" class="file-upload" accept=".jpg, .jpeg, .png, .gif, .pdf" data-accept="jpeg|jpg|png|gif|pdf" >
                    <input type="hidden" name="file2_del" id="file2_del" value="" readonly="">

                    @if (!empty($reg->filename2))
                        <div class="attach-file">
                            <a href="{{ $reg->downloadUrl(2) }}" target="_blank" class="link">
                                {{ $reg->filename2 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif

                </div>
            </div>
        </li>
        <!-- //Clinical & Research Fellow / Resident / Student / Nurse, / Therapist -->
        <!-- Exhibitor / Company  -->
        <li class="file3_li" style="{{ !empty($reg->sid) && in_array($reg->category,['H','I']) ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Upload File</div>
            <div class="form-con">
                <ul class="list-type list-type-bar text-red">
                    <li>The ‘Exhibitor / Company’ category is available for exhibitors requesting additional registrations beyond the complimentary quota
                        included in the basic sponsorship/exhibition package.</li>
                    <li>Please upload an ID card or other documentation that verifies your current status.</li>
                    <li>If there are any issues with the attached documents, the registration application may be rejected.</li>
                    <li>Attachable file formats : jpg, gif, png, pdf</li>
                </ul>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file3Name" id="file3Name" value="{{ $reg->filename3 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file3" class="figure_label">Attach File</label>
                    <input type="file" name="file3" id="file3" class="file-upload" accept=".jpg, .jpeg, .png, .gif, .pdf" data-accept="jpeg|jpg|png|gif|pdf" >
                    <input type="hidden" name="file3_del" id="file3_del" value="" readonly="">

                    @if (!empty($reg->filename3))
                        <div class="attach-file">
                            <a href="{{ $reg->downloadUrl(3) }}" target="_blank" class="link">
                                {{ $reg->filename3 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif

                </div>
            </div>
        </li>
        <!-- //Exhibitor / Company  -->
    </ul>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Optional Programs</h4>
    </div>
    <div class="note-wrap type2">
        <img src="/assets/image/sub/ico_registration_program.png" alt="">
        <div class="text-wrap">
            <p class="title">General Notice for Optional Programs</p>
            <ul class="list-type list-type-decimal type2">
                <li>Each participant may register up to 3 accompanying persons for each program. (Please apply under the “Accompanying Person” section)</li>
                <li>Each program will be closed on a first-come, first-served basis.</li>
            </ul>
        </div>
    </div>
    <div class="table-wrap scroll-x">
        <table class="cst-table">
            <caption class="hide">Optional Programs</caption>
            <colgroup>
                <col style="width:30%;">
                <col style="width:30%;">
                <col style="width:10%;">
                <col>
            </colgroup>
            <thead>
            <tr>
                <th>Program</th>
                <th>RSVP</th>
                <th>Total Attendees</th>
                <th>Note</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>
                    <strong class="text-skyblue">Golf Competition</strong> <br>
                    Date : September 9 (Wed.), 2026 <br>
                    Time : TBD <br>
                    Place : TBD <br>
                </td>
                <td>
                    <div class="radio-wrap cst text-center">
                        <label class="radio-group">
                            @if($golf_limit <= $golf_tot)
                                <span class="text-red">Closed</span>
                            @else
                                <input type="radio" name="golf_yn" id="golf_yn_Y" value="Y" data-price="{{ ($registrationConfig['option_price'][$price_unit]['golf'][$round][0] ?? '') }}" {{ ($reg->golf_yn ?? '') == 'Y' ? 'checked' : '' }}>Y - {{ ($registrationConfig['option_price'][$price_unit]['golf'][$round][0] ?? '') == 0 ? 'Free' : $registrationConfig['price_unit'][$price_unit].' '.$registrationConfig['option_price'][$price_unit]['golf'][$round][0] }}
                            @endif
                        </label>
                        <label class="radio-group">
                            <input type="radio" name="golf_yn" id="golf_yn_N" value="N" data-price="0" {{ ($reg->golf_yn ?? '') == 'N' ? 'checked' : '' }}> N
                        </label>
                    </div>
                </td>
                <td><strong class="text-skyblue">{{ $golf_tot ?? 0 }} / {{ $registrationConfig['golf_limit'] }}</strong></td>
                <td>Participants must register in advance. Green fee is paid on-site by each participant</td>
            </tr>
            <tr>
                <td>
                    <strong class="text-skyblue">Welcome Reception</strong> <br>
                    Date : September 9 (Wed.), 2026 <br>
                    Time : 19:00 - 20:30 <br>
                    Place : The Ballroom, East Tower, GrandHyatt Incheon <br>
                </td>
                <td>
                    <div class="radio-wrap cst text-center">
                        <label class="radio-group">
                            @if($reception_limit <= $reception_tot)
                                <span class="text-red">Closed</span>
                            @else
                                <input type="radio" name="reception_yn" id="reception_yn_Y" value="Y" data-price="{{ ($registrationConfig['option_price'][$price_unit]['reception'][$round][0] ?? '')  }}" {{ ($reg->reception_yn ?? '') == 'Y' ? 'checked' : '' }}>Y - {{ ($registrationConfig['option_price'][$price_unit]['reception'][$round][0] ?? '') == 0 ? 'Free' : $registrationConfig['price_unit'][$price_unit].' '.$registrationConfig['option_price'][$price_unit]['reception'][$round][0] }}
                            @endif
                        </label>
                        <label class="radio-group">
                            <input type="radio" name="reception_yn" id="reception_yn_N" value="N" data-price="0" {{ ($reg->reception_yn ?? '') == 'N' ? 'checked' : '' }}> N
                        </label>
                    </div>
                </td>
                <td><strong class="text-skyblue">{{ $reception_tot ?? 0 }} / {{ $registrationConfig['reception_limit'] }}</strong></td>
                <td>Casual meal with finger foods style.</td>
            </tr>
            <tr>
                <td>
                    <strong class="text-skyblue">Gala Dinner</strong> <br>
                    Date : September 11 (Fri.), 2026 <br>
                    Time : 18:30 - 20:00 <br>
                    Place : The Ballroom, East Tower, GrandHyatt Incheon <br>
                </td>
                <td>
                    <div class="radio-wrap cst text-center">
                        <label class="radio-group">
                            @if($dinner_limit <= $dinner_tot)
                                <span class="text-red">Closed</span>
                            @else
                                <input type="radio" name="dinner_yn" id="dinner_yn_Y" value="Y" data-price="{{ ($registrationConfig['option_price'][$price_unit]['dinner'][$round][0] ?? '') }}" {{ ($reg->dinner_yn ?? '') == 'Y' ? 'checked' : '' }}>Y - {{ ($registrationConfig['option_price'][$price_unit]['dinner'][$round][0] ?? '') == 0 ? 'Free' : $registrationConfig['price_unit'][$price_unit].' '.$registrationConfig['option_price'][$price_unit]['dinner'][$round][0] }}
                            @endif
                        </label>
                        <label class="radio-group">
                            <input type="radio" name="dinner_yn" id="dinner_yn_N" value="N" data-price="0" {{ ($reg->dinner_yn ?? '') == 'N' ? 'checked' : '' }}> N
                        </label>
                    </div>
                </td>
                <td><strong class="text-skyblue">{{ $dinner_tot ?? 0 }} / {{ $registrationConfig['dinner_limit'] }}</strong></td>
                <td>Course meal served at round tables.</td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Accompanying Person</h4>
    </div>
    <div class="note-wrap">
        <p class="title">Note</p>
        <ul class="list-type list-type-dot">
            <li>Accompanying persons are entitled to attend the Opening & Closing Ceremonies, Welcome Reception, Exhibition Hall, and Coffee Breaks.</li>
            <li>You may register up to three accompanying person.</li>
            <li>Green fee is paid on-site by each participant</li>
        </ul>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Registration of Accompanying Person</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = $registrationConfig['option_price'][$price_unit]['registration'][$round][$i] ?? 0;
                            $label = ($i == 0) ? 'None' : "{$i} person";
                            // 💡 가격이 0보다 클 때만 라벨에 가격 표시
                            if($i > 0 && $price > 0) {
                                $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);
                            }
                        @endphp
                        <label class="radio-group">
                            <input type="radio" name="registration_accompany" id="registration_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->registration_accompany ?? '') === (string)$i ? 'checked' : '' }} data-price="{{ $price }}">
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>
        <li class="sub_li" style="{{ ($reg->registration_accompany ?? '0') != '0' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Golf Competition <br>(<span class="text-skyblue">{{ $golf_tot ?? 0 }} / {{ $registrationConfig['golf_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['golf'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} person";
                            // 가격이 0보다 클 때만 라벨에 가격 표시
                            if($i > 0 && $price > 0) {
                                $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);
                            }

                            // 마감 여부 체크 (현재 인원이 제한 인원보다 크거나 같으면 true)
                            $is_full = ($golf_tot >= $registrationConfig['golf_limit']);

                            // $i가 0보다 큰데(동반인 신청인데) 마감되었다면 disabled 처리
                            $disabled = ($is_full && $i > 0) ? 'disabled' : '';
                        @endphp
                        <label class="radio-group">
                            <input type="radio" name="golf_accompany" id="golf_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->golf_accompany ?? '') === (string)$i ? 'checked' : '' }} data-price="{{ $price }}" {{ $disabled }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>
        <li class="sub_li" style="{{ ($reg->registration_accompany ?? '0') != '0' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Welcome Reception <br>(<span class="text-skyblue">{{ $reception_tot ?? 0 }} / {{ $registrationConfig['reception_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['reception'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} person";
                            // 가격이 0보다 클 때만 라벨에 가격 표시
                            if($i > 0 && $price > 0) {
                                $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);
                            }

                            // 마감 여부 체크 (현재 인원이 제한 인원보다 크거나 같으면 true)
                            $is_full = ($reception_tot >= $registrationConfig['reception_limit']);

                            // $i가 0보다 큰데(동반인 신청인데) 마감되었다면 disabled 처리
                            $disabled = ($is_full && $i > 0) ? 'disabled' : '';
                        @endphp
                        <label class="radio-group">
                            <input type="radio" name="reception_accompany" id="reception_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->reception_accompany ?? '') === (string)$i ? 'checked' : '' }} data-price="{{ $price }}" {{ $disabled }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>
        <li class="sub_li" style="{{ ($reg->registration_accompany ?? '0') != '0' ? '' : 'display:none;' }}">
            <div class="form-tit"><strong class="required">*</strong> Gala Dinner <br>(<span class="text-skyblue">{{ $dinner_tot ?? 0 }} / {{ $registrationConfig['dinner_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['dinner'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} person";
                            // 가격이 0보다 클 때만 라벨에 가격 표시
                            if($i > 0 && $price > 0) {
                                $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);
                            }

                            // 마감 여부 체크 (현재 인원이 제한 인원보다 크거나 같으면 true)
                            $is_full = ($dinner_tot >= $registrationConfig['dinner_limit']);

                            // $i가 0보다 큰데(동반인 신청인데) 마감되었다면 disabled 처리
                            $disabled = ($is_full && $i > 0) ? 'disabled' : '';
                        @endphp
                        <label class="radio-group">
                            <input type="radio" name="dinner_accompany" id="dinner_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->dinner_accompany ?? '') === (string)$i ? 'checked' : '' }} data-price="{{ $price }}" {{ $disabled }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>
    </ul>

    <div class="price-box">
        <strong class="tit text-orange">Total Amount : {{ $registrationConfig['price_unit'][$price_unit] }} <bb id="tot_price_text">{{ number_format($reg->tot_price ?? 0) }}</bb></strong>
        <div class="price-info">
            <p>
                <span>
                    <bb id="category_text">
                        {{ !empty($reg->sid) ? $reg->getCategoryText() ?? '' : '' }}
                    </bb>
                </span>
                <span>
                    <bb id="golf_yn_text">
                        {{ !empty($reg->sid) ? $reg->getGolfYnText() ?? '' : '' }}
                    </bb>
                </span>
            </p>
            <p>
                <span>
                    <bb id="reception_yn_text">
                        {{ !empty($reg->sid) ? $reg->getReceptionYnText() ?? '' : '' }}
                    </bb>
                </span>
                <span>
                    <bb id="dinner_yn_text">
                        {{ !empty($reg->sid) ? $reg->getDinnerYnText() ?? '' : '' }}
                    </bb>
                </span>
            </p>
            <p>
                <span>
                    <bb id="registration_accompany_text">
                        {{ !empty($reg->sid) ? $reg->getRegistrationAccompanyText() ?? '' : '' }}
                    </bb>
                </span>
                <span>
                    <bb id="golf_accompany_text">
                        {{ !empty($reg->sid) ? $reg->getGolfAccompanyText() ?? '' : '' }}
                    </bb>
                </span>
            </p>
            <p>
                <span>
                    <bb id="reception_accompany_text">
                        {{ !empty($reg->sid) ? $reg->getReceptionAccompanyText() ?? '' : '' }}
                    </bb>
                </span>
                <span>
                    <bb id="dinner_accompany_text">
                        {{ !empty($reg->sid) ? $reg->getDinnerAccompanyText() ?? '' : '' }}
                    </bb>
                </span>
            </p>
        </div>
    </div>

</fieldset>

@section('reg-script')
    <script>
        $(document).on('change', 'input[type=file]', function () {
            const name = $(this).attr('name');
            fileCheck(this, `#${name}Name`);
        });

        $(document).on('click', '.btn-file-delete', function () {
            const name = $(this).closest('.filebox').find('input[type=file]').attr('name');
            const target = $(this).closest('.filebox').find('.attach-file');

            target.remove();
            $(`#${name}_del`).val('Y');
        });

        //cancle
        @if(checkUrl() != 'admin')
        $(document).on('click', '.btn-cancle', function() {
            if(confirm("Your entered information has not been saved. Do you really want to cancel?")){
                location.href="{{ route('registration.guideline') }}"
            }else{
                return false;
            }
        });
        @endif

        function setTotalPrice()
        {
            const _cate_price = Number($("[name='category']:checked").data('price')) || 0;
            const _golf_price = Number($("[name='golf_yn']:checked").data('price')) || 0;
            const _reception_price = Number($("[name='reception_yn']:checked").data('price')) || 0;
            const _dinner_price = Number($("[name='dinner_yn']:checked").data('price')) || 0;
            const _registration_accompany_price = Number($("[name='registration_accompany']:checked").data('price')) || 0;
            const _golf_accompany_price = Number($("[name='golf_accompany']:checked").data('price')) || 0;
            const _reception_accompany_price = Number($("[name='reception_accompany']:checked").data('price')) || 0;
            const _dinner_accompany_price = Number($("[name='dinner_accompany']:checked").data('price')) || 0;

            console.log(_cate_price);
            console.log(_golf_price);
            console.log(_reception_price);
            console.log(_dinner_price);
            console.log(_registration_accompany_price);
            console.log(_golf_accompany_price);
            console.log(_reception_accompany_price);
            console.log(_dinner_accompany_price);

            const _tot_price = _cate_price +
                _golf_price +
                _reception_price +
                _dinner_price +
                _registration_accompany_price +
                _golf_accompany_price +
                _reception_accompany_price +
                _dinner_accompany_price;

            $("#tot_price").val(_tot_price);
            $("#tot_price_text").html(_tot_price.toLocaleString());
        }

        $(document).on('click', "[name='category']", function () {
            const _val = $(this).val();
            const _text = $(this).parent().text().trim();
            const _category_text = $(this).data('name');

            $("#category_text").html(_category_text+' : '+_text);
            setTotalPrice();

            $(".file1_li").hide();
            $(".file2_li").hide();
            $(".file3_li").hide();

            if( _val == 'A'){
                $(".file1_li").show();

                $("#file2Name").val('');
                $("#file2").val('');
                $("#file3Name").val('');
                $("#file3").val('');
            }else if(_val == 'C'|| _val == 'D'|| _val == 'E' || _val == 'F' || _val == 'G'){
                $(".file2_li").show();

                $("#file1Name").val('');
                $("#file1").val('');
                $("#file3Name").val('');
                $("#file3").val('');
            }else if(_val == 'H' || _val == 'I'){
                $(".file3_li").show();

                $("#file1Name").val('');
                $("#file1").val('');
                $("#file2Name").val('');
                $("#file2").val('');
            }
        });

        $(document).on('click', "[name='golf_yn']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Golf Competition : "+_text;

            $("#golf_yn_text").html(_target_text);
        });

        $(document).on('click', "[name='reception_yn']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Welcome Reception : "+_text;

            $("#reception_yn_text").html(_target_text);
        });

        $(document).on('click', "[name='dinner_yn']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Gala Dinner : "+_text;

            $("#dinner_yn_text").html(_target_text);
        });

        $(document).on('change', "input[name='registration_accompany']", function() {
            const count = parseInt($(this).val());
            const $subLis = $(this).closest('li').nextAll('li.sub_li'); // sub_li 클래스만 타겟팅

            if (count === 0) {
                // 1. None 선택 시: 경고창을 띄워줄 수도 있습니다. (선택사항)
                // if(!confirm("하위 옵션이 모두 초기화됩니다. 진행하시겠습니까?")) return;

                $subLis.hide();
                $subLis.find("input[value='0']").prop('checked', true);
            } else {
                // 2. 1명 이상 선택 시 보여주기
                $subLis.show();

                $subLis.each(function() {
                    const $li = $(this);
                    const $inputs = $li.find("input[type='radio']");
                    const currentSelected = parseInt($li.find("input:checked").val()) || 0;

                    // 모든 옵션 숨기고 범위 내 옵션만 보여주기
                    $li.find('.radio-group').hide();
                    for (let i = 0; i <= count; i++) {
                        $li.find(`.radio-group:has(input[value='${i}'])`).show();
                    }

                    // 💡 핵심 수정: 기존 선택값이 현재 설정된 동반 인원수보다 많을 경우에만 조정
                    if (currentSelected > count) {
                        // 0으로 보내버리는 대신, 선택 가능한 최대치(count)로 맞춰주거나
                        // 아니면 그대로 0으로 보내되 '변경됨'을 인지하게 합니다.
                        // 여기서는 대리님 의견대로 '갑자기 사라지는 현상'을 막기 위해 0으로 보내지 않고
                        // 해당 인원수(count)에 맞춰주는 로직을 고려해볼 수 있습니다.
                        $li.find(`input[value='${count}']`).prop('checked', true);
                    }
                });
            }

            // 금액 재계산
            if (typeof setTotalPrice === 'function') { setTotalPrice(); }

            // 텍스트 업데이트
            const _text = $(this).parent().text().trim();
            $("#registration_accompany_text").html("Registration of Accompanying Person : " + _text);
        });

        $(document).on('click', "[name='golf_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person - Golf Competition : "+_text;

            $("#golf_accompany_text").html(_target_text);
        });
        $(document).on('click', "[name='reception_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person - Welcome Reception : "+_text;

            $("#reception_accompany_text").html(_target_text);
        });
        $(document).on('click', "[name='dinner_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person  - Gala Dinner : "+_text;

            $("#dinner_accompany_text").html(_target_text);
        });

        $(document).on('submit', form, function () {
            if ( !$("[name='special_diet']").is(":checked") ) {
                alert('Please select Special Dietary.');
                $("[name='special_diet']").focus();
                return false;
            }
            if ( !$("[name='category']").is(":checked") ) {
                alert('Please select Category.');
                $("[name='category']").focus();
                return false;
            }
            if ( $("[name='category']:checked").val() == 'A' ) {
                if ( isEmpty($("[name='file1Name']").val()) ) {
                    alert('Please upload the required documents.');
                    $("[name='file1Name']").focus();
                    return false;
                }
            }
            if ( $("[name='category']:checked").val() == 'C' || $("[name='category']:checked").val() == 'D' || $("[name='category']:checked").val() == 'E' || $("[name='category']:checked").val() == 'F' || $("[name='category']:checked").val() == 'G' ) {
                if ( isEmpty($("[name='file2Name']").val()) ) {
                    alert('Please upload the required documents.');
                    $("[name='file2Name']").focus();
                    return false;
                }
            }
            if ( $("[name='category']:checked").val() == 'H' || $("[name='category']:checked").val() == 'I' ) {
                if ( isEmpty($("[name='file3Name']").val()) ) {
                    alert('Please upload the required documents.');
                    $("[name='file3Name']").focus();
                    return false;
                }
            }

            if ( !$("[name='golf_yn']").is(":checked") ) {
                alert('Please select whether you will attend the Optional programs.');
                $("[name='golf_yn']").focus();
                return false;
            }
            if ( !$("[name='reception_yn']").is(":checked") ) {
                alert('Please select whether you will attend the Optional programs.');
                $("[name='reception_yn']").focus();
                return false;
            }
            if ( !$("[name='dinner_yn']").is(":checked") ) {
                alert('Please select whether you will attend the Optional programs.');
                $("[name='dinner_yn']").focus();
                return false;
            }
            if ( !$("[name='registration_accompany']").is(":checked") ) {
                alert('Please select whether an accompanying person will attend.');
                $("[name='registration_accompany']").focus();
                return false;
            }

            if ( $("[name='registration_accompany']:checked").val() != '0' ) {
                if ( !$("[name='golf_accompany']").is(":checked") ) {
                    alert('Please select whether an accompanying person will attend.');
                    $("[name='golf_accompany']").focus();
                    return false;
                }
                if ( !$("[name='reception_accompany']").is(":checked") ) {
                    alert('Please select whether an accompanying person will attend.');
                    $("[name='reception_accompany']").focus();
                    return false;
                }
                if ( !$("[name='dinner_accompany']").is(":checked") ) {
                    alert('Please select whether an accompanying person will attend.');
                    $("[name='dinner_accompany']").focus();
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