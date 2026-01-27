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
            <div class="form-tit">User ID (E-mail)</div>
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
            <div class="form-tit"><strong class="required">*</strong>  Special Dietary</div>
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
                <th>Early Bird Registration <br>(February 2, 2026 ~ June 14, 2026)</th>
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
                    <li>APKASS members are required to log in via the ‘here’ button below and upload either a screenshot of their membership status or a membership confirmation / renewal letter after completing the membership fee payment.</li>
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
                    <li>Clinical & Research Fellow, Resident, Student / Nurse / Therapist - in order to benefit from the special fee, a submission of your status confirmation<br>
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
                <li>Each program is available on a first-come, first-served basis and may close early depending on the number of applicants. </li>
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
                    Date: September 9 (Wed), 2026 <br>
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
                <td>Online pre-registration is required for participation; no on-site registration will be accepted. Please note that the green fee must be paid on-site by each participant.</td>
            </tr>
            <tr>
                <td>
                    <strong class="text-skyblue">Welcome Reception</strong> <br>
                    Date: September 9 (Wed), 2026 <br>
                    Time : 19:00 - 20:30 <br>
                    Place : The Ballroom, East Tower, Grand Hyatt Incheon <br>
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
                <td>Casual standing reception with finger foods provided.</td>
            </tr>
            <tr>
                <td>
                    <strong class="text-skyblue">Gala Dinner</strong> <br>
                    Date: September 11 (Fri), 2026 <br>
                    Time : 18:30 - 20:00 <br>
                    Place : The Ballroom, East Tower, Grand Hyatt Incheon <br>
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
                <td> A formal sit-down dinner featuring a full course menu served at round tables.</td>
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
            <li>Accompanying persons are entitled to attend the Opening & Closing Ceremonies, Welcome Reception, Exhibition Hall, and Coffee Break</li>
            <li>You may register up to 3 accompanying person.</li>
            <li>If you apply for the golf competition, please note that green fees are the responsibility of the participant and should be paid on-site.</li>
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
                               $label = ($i == 0) ? 'None' : "{$i} " . ($i > 1 ? 'people' : 'person');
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
        @php
            // 부모 설정 인원수 미리 변수에 담기
            $parent_limit = (int)($reg->registration_accompany ?? 0);
        @endphp

        <li class="sub_li" >
            <div class="form-tit"><strong class="required">*</strong> Golf Competition <br>(<span class="text-skyblue">{{ $golf_tot ?? 0 }} / {{ $registrationConfig['golf_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['golf'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} " . ($i > 1 ? 'people' : 'person');
                            if($i > 0 && $price > 0) $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);

                            $is_full = ($golf_tot >= $registrationConfig['golf_limit']);
                            // 조건: (마감되었거나 OR 부모 설정 인원보다 많거나) AND 0번(None)은 제외
                            $is_disabled = ($i > 0) && ($is_full || $i > $parent_limit);
//                            $label_style = $is_disabled ? 'color:#ccc; text-decoration:line-through; opacity:0.5; cursor:not-allowed;' : '';
                            $label_style = '';
                        @endphp
                        <label class="radio-group" style="{{ $label_style }}">
                            <input type="radio" name="golf_accompany" id="golf_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->golf_accompany ?? '') === (string)$i ? 'checked' : '' }}
                                   data-price="{{ $price }}" {{ $is_disabled ? 'disabled' : '' }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>

        <li class="sub_li" >
            <div class="form-tit"><strong class="required">*</strong> Welcome Reception <br>(<span class="text-skyblue">{{ $reception_tot ?? 0 }} / {{ $registrationConfig['reception_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['reception'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} " . ($i > 1 ? 'people' : 'person');
                            if($i > 0 && $price > 0) $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);

                            $is_full = ($reception_tot >= $registrationConfig['reception_limit']);
                            $is_disabled = ($i > 0) && ($is_full || $i > $parent_limit);
//                            $label_style = $is_disabled ? 'color:#ccc; text-decoration:line-through; opacity:0.5; cursor:not-allowed;' : '';
                             $label_style = '';
                        @endphp
                        <label class="radio-group" style="{{ $label_style }}">
                            <input type="radio" name="reception_accompany" id="reception_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->reception_accompany ?? '') === (string)$i ? 'checked' : '' }}
                                   data-price="{{ $price }}" {{ $is_disabled ? 'disabled' : '' }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>

        <li class="sub_li" >
            <div class="form-tit"><strong class="required">*</strong> Gala Dinner <br>(<span class="text-skyblue">{{ $dinner_tot ?? 0 }} / {{ $registrationConfig['dinner_limit'] }}</span>)</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @for($i=0; $i<=3; $i++)
                        @php
                            $price = ($i == 0) ? 0 : ($registrationConfig['option_price'][$price_unit]['dinner'][$round][$i] ?? 0);
                            $label = ($i == 0) ? 'None' : "{$i} " . ($i > 1 ? 'people' : 'person');
                            if($i > 0 && $price > 0) $label .= " - {$registrationConfig['price_unit'][$price_unit]} " . number_format($price);

                            $is_full = ($dinner_tot >= $registrationConfig['dinner_limit']);
                            $is_disabled = ($i > 0) && ($is_full || $i > $parent_limit);
//                            $label_style = $is_disabled ? 'color:#ccc; text-decoration:line-through; opacity:0.5; cursor:not-allowed;' : '';
                             $label_style = '';
                        @endphp
                        <label class="radio-group" style="{{ $label_style }}">
                            <input type="radio" name="dinner_accompany" id="dinner_accompany_{{ $i }}" value="{{ $i }}"
                                   {{ (string)($reg->dinner_accompany ?? '') === (string)$i ? 'checked' : '' }}
                                   data-price="{{ $price }}" {{ $is_disabled ? 'disabled' : '' }}>
                            {{ $label }}
                        </label>
                    @endfor
                </div>
            </div>
        </li>

        <li class="sub_li diet_li" data-idx="1" style="">
            <div class="form-tit"><strong class="required">*</strong> Special Dietary <br>Accompanying Person #1</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['special_diet'] as $key => $val)
                        @php $is_disabled = ($parent_limit < 1); @endphp
                        <label class="radio-group" style="">
                            <input type="radio" name="special_diet1_accompany" id="special_diet1_accompany_{{ $key }}" value="{{ $key }}"
                                    {{ (string)($reg->special_diet1_accompany ?? '') === (string)$key ? 'checked' : '' }}
                                    {{ $is_disabled ? 'disabled' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>

        <li class="sub_li diet_li" data-idx="2" style="">
            <div class="form-tit"><strong class="required">*</strong> Special Dietary <br>Accompanying Person #2</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['special_diet'] as $key => $val)
                        @php $is_disabled = ($parent_limit < 2); @endphp
                        <label class="radio-group" style="">
                            <input type="radio" name="special_diet2_accompany" id="special_diet2_accompany_{{ $key }}" value="{{ $key }}"
                                    {{ (string)($reg->special_diet2_accompany ?? '') === (string)$key ? 'checked' : '' }}
                                    {{ $is_disabled ? 'disabled' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>

        <li class="sub_li diet_li" data-idx="3" style="">
            <div class="form-tit"><strong class="required">*</strong> Special Dietary <br>Accompanying Person #3</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['special_diet'] as $key => $val)
                        @php $is_disabled = ($parent_limit < 3); @endphp
                        <label class="radio-group" style="">
                            <input type="radio" name="special_diet3_accompany" id="special_diet3_accompany_{{ $key }}" value="{{ $key }}"
                                    {{ (string)($reg->special_diet3_accompany ?? '') === (string)$key ? 'checked' : '' }}
                                    {{ $is_disabled ? 'disabled' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
    </ul>

    <div class="price-box text-left">
        <strong class="tit text-orange">Total Amount: {{ $registrationConfig['price_unit'][$price_unit] }} <bb id="tot_price_text">{{ number_format($reg->tot_price ?? 0) }}</bb></strong>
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

            $("#category_text").html(_category_text+': '+_text);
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
            const _target_text = "Golf Competition: "+_text;

            $("#golf_yn_text").html(_target_text);
        });

        $(document).on('click', "[name='reception_yn']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Welcome Reception: "+_text;

            $("#reception_yn_text").html(_target_text);
        });

        $(document).on('click', "[name='dinner_yn']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Gala Dinner: "+_text;

            $("#dinner_yn_text").html(_target_text);
        });

        $(document).on('change', "input[name='registration_accompany']", function() {
            const count = parseInt($(this).val()) || 0;

            // 1. 하위 옵션들(sub_li)을 모두 찾습니다.
            const $subLis = $(".sub_li"); // 구조에 따라 $(this).closest('ul').find('.sub_li') 등으로 조정 가능

            $subLis.each(function() {
                const $li = $(this);
                const $inputs = $li.find("input[type='radio']");

                $inputs.each(function() {
                    const $radio = $(this);
                    const radioVal = parseInt($radio.val());
                    const $label = $radio.siblings('label'); // 형제인 label을 찾음

                    if (radioVal > count) {
                        // 비활성화 처리
                        $radio.prop('disabled', true);
                        $label.css({
                            'color': '#ccc',
                            'text-decoration': 'line-through',
                            'cursor': 'not-allowed',
                            'opacity': '0.5'
                        });
                    } else {
                        // 활성화 처리
                        $radio.prop('disabled', false);
                        $label.css({
                            'color': '',
                            'text-decoration': '',
                            'cursor': 'pointer',
                            'opacity': '1'
                        });
                    }
                });

                // 2. [자동 보정] 현재 선택된 값이 비활성화 되었다면 선택 가능한 최대값으로 이동
                const $checkedInput = $li.find("input:checked");
                if ($checkedInput.prop('disabled')) {
                    // 해당 그룹에서 선택 가능한 가장 큰 값을 찾아 체크
                    const $targetInput = $li.find(`input[type='radio']:not(:disabled)`).last();
                    $targetInput.prop('checked', true);

                    // 금액 재계산
                    if (typeof setTotalPrice === 'function') { setTotalPrice(); }
                }
            });

            // 텍스트 업데이트
            const _regText = $(this).parent().text().trim();
            $("#registration_accompany_text").html("Accompanying Person - Registration: " + _regText);

            updateSubText('golf_accompany', 'golf_accompany_text', 'Accompanying Person - Golf Competition');
            updateSubText('reception_accompany', 'reception_accompany_text', 'Accompanying Person - Welcome Reception');
            updateSubText('dinner_accompany', 'dinner_accompany_text', 'Accompanying Person - Gala Dinner');

            // 식사 제한 항목(diet_li) 순차 노출
            $(".diet_li").each(function() {
                const idx = parseInt($(this).data('idx'));
                if (idx <= count) {
                    $(this).find("input").prop('disabled', false);
                } else {
                    $(this).find("input").prop('disabled', true).prop('checked', false); // 숨길 때 체크 해제
                }
            });
        });

        /**
         * 특정 라디오 그룹의 선택된 텍스트를 하단 요약 영역에 반영하는 함수
         */
        function updateSubText(name, targetId, prefix) {
            const $checked = $(`input[name='${name}']:checked`);
            let text = "None"; // 기본값

            if ($checked.length > 0) {
                // 부모(label)의 전체 텍스트를 가져와서 정리
                text = $checked.parent().text().trim();
            }

            $(`#${targetId}`).html(prefix + ": " + text);
        }

        $(document).on('click', "[name='golf_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person - Golf Competition: "+_text;

            $("#golf_accompany_text").html(_target_text);
        });
        $(document).on('click', "[name='reception_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person - Welcome Reception: "+_text;

            $("#reception_accompany_text").html(_target_text);
        });
        $(document).on('click', "[name='dinner_accompany']", function () {
            setTotalPrice();
            const _text = $(this).parent().text().trim();
            const _target_text = "Accompanying Person  - Gala Dinner: "+_text;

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

            if ( !$("[name='special_diet1_accompany']").attr("disabled") ) {
                if ( !$("[name='special_diet1_accompany']").is(":checked") ) {
                    alert('Please select Special Dietary.');
                    $("[name='special_diet1_accompany']").focus();
                    return false;
                }
            }
            if ( !$("[name='special_diet2_accompany']").attr("disabled") ) {
                if ( !$("[name='special_diet2_accompany']").is(":checked") ) {
                    alert('Please select Special Dietary.');
                    $("[name='special_diet2_accompany']").focus();
                    return false;
                }
            }
            if ( !$("[name='special_diet3_accompany']").attr("disabled") ) {
                if ( !$("[name='special_diet3_accompany']").is(":checked") ) {
                    alert('Please select Special Dietary.');
                    $("[name='special_diet3_accompany']").focus();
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