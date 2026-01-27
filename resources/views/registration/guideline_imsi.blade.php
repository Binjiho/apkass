@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="page-tit-wrap mt-0">
                <h3 class="page-tit">Registration Guideline</h3>
            </div>

            <div class="tab-wrap guidelines-wrap">

                <div class="sub-tab-wrap">
                    <ul class="sub-tab-menu js-tab-menu">
                        <li class="on"><a href="#n">Overseas</a></li>
                        <li class=""><a href="#n">Domestic</a></li>
                    </ul>
                </div>

                <!-- Overseas -->
                <div class="sub-tab-con js-tab-con" style="display: block;">
                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Important Dates</h4>
                    </div>
                    <div class="table-wrap">
                        <table class="cst-table">
                            <caption class="hide">Important Dates</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col>
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">Early Bird Registration Deadline</th>
                                <th scope="col">Regular Registration Deadline</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong class="text-pink">By June 14 (Sun), 2026</strong></td>
                                <td><strong class="text-pink">August 10 (Mon), 2026</strong></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Registration Process</h4>
                    </div>
                    <ul class="regi-step-list">
                        <li class="step1">
                            <div class="step-box">
                                <p class="step">Step 1</p>
                                <img src="/assets/image/sub/img_guidelines_step01.png" alt="">
                                <p>Online Registration</p>
                            </div>
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step2">
                            <div class="step-box">
                                <p class="step">Step 2</p>
                                <img src="/assets/image/sub/img_guidelines_step02.png" alt="">
                                <p>Payment</p>
                            </div>
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step3">
                            <div class="step-box">
                                <p class="step">Step 3</p>
                                <img src="/assets/image/sub/img_guidelines_step03.png" alt="">
                                <p>Confirmation of Registration*</p>
								
                            </div>
                            
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step4">
                            <div class="step-box">
                                <p class="step">Step 4</p>
                                <img src="/assets/image/sub/img_guidelines_step04.png" alt="">
                                <p>Complete</p>
                            </div>
                        </li>
                    </ul>
					<div class="bg-box type-notice">
						<span>* If you do not receive the confirmation letter via email, please contact the secretariat (<a class="text-skyblue" href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a>).</span>
					</div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Registration Fees</h4>
                    </div>
					<p style="text-align:right;">(Currency: USD)</p>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">Registration Fees</caption>
                            <colgroup>
                                <col style="width: 14%;">
                                <col style="width: 20%;">
                                <col style="width: 23%;">
                                <col style="width: 23%;">
                                <col style="width: 20%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col" colspan="2">Category</th>
                                <th scope="col">Early Bird Registration<br> (February 2, 2026 ~ June 14, 2026)</th>
                                <th scope="col">Regular Registration<br> (June 15, 2026 ~ August 10, 2026)</th>
                                <th scope="col">On-site Registration</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th rowspan="2">Dr. / MD</th>
                                <th>APKASS Member <sup>1)</sup></th>
                                <td>350</td>
                                <td>450</td>
                                <td>500</td>
                            </tr>
                            <tr>
                                <th>Non-member</th>
                                <td>450</td>
                                <td>550</td>
                                <td>600</td>
                            </tr>
                            <tr>
                                <th colspan="2">Clinical &amp; Research Fellow / Resident <sup>2)</sup></th>
                                <td>250</td>
                                <td>350</td>
                                <td>400</td>
                            </tr>
                            <tr>
                                <th colspan="2">Student / Nurse / Therapist <sup>2)</sup></th>
                                <td>150</td>
                                <td>200</td>
                                <td>250</td>
                            </tr>
                            <tr>
                                <th colspan="2">Exhibitor / Company <sup>3)</sup></th>
                                <td>100</td>
                                <td>140</td>
                                <td>180</td>
                            </tr>
                            <tr>
                                <th colspan="2">Accompanying Person <sup>4)</sup></th>
                                <td>100</td>
                                <td>140</td>
                                <td>180</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-box has-btn color-01">
                        <div class="text-box">
                            <sup>1)</sup> To receive the membership discount, please verify your APKASS status before registering. Click ‘HERE’ to log in and prepare either a screenshot of your status<br>
							&nbsp;&nbsp;&nbsp;&nbsp;or your membership confirmation/renewal letter. These must be uploaded when you register. <i>The membership must be valid through the conference period.</i>

                        </div>
                        <a href="https://apkass.org/membership-account/" target="_blank" title="Open" class="btn btn-type1 color-type10">
                            HERE <img src="/assets/image/sub/ico_btn_arrow.png" class="right">
                        </a>
                    </div>
                    <div class="bg-box color-02">
                        <sup>2)</sup> Clinical & Research Fellow / Resident / Student / Nurse / Therapist:  In order to benefit from the special fee, status confirmation (an approval letter signed by the Head of Department<br>
						&nbsp;&nbsp;&nbsp;&nbsp;or <b>a copy of your status ID / official certificate</b>) must be uploaded during online registration.

                    </div>
                    <div class="bg-box color-01">
                        <sup>3)</sup> Exhibitor / Company: This category is for additional registrations exceeding the complimentary quota provided in the basic sponsorship or exhibition package.

                    </div>
                    <div class="bg-box color-02">
                        <sup>4)</sup> Accompanying Person: Each paid registrant may register up to three accompanying persons.

                    </div>

                    <div class="bg-box type-notice">
                        <span>NOTICE: </span><br class="m-show">Please note that registration may be canceled if the attached documents are insufficient or invalid, regardless of payment status. In such cases, the Secretariat will first contact you via email to request supplementary documents before taking further action.
                    </div>
                    <div class="bg-box type-membership has-btn">
                        <div class="text-box">
                            <p class="tit">Do you want to join the APKASS Member?</p>
                            <p class="desc">By joining APKASS, you will be amongst veteran experts, doctors and health care professionals who have had extensive experience and expertise, and vibrant young members who are ready to face the challenges of the future with innovative and fresh ideas.</p>
                        </div>
                        <a href="https://apkass.org/membership-checkout/?pmpro_level=1" target="_blank" title="Open" class="btn btn-type1 color-type9">Join APKASS Membership <img src="/assets/image/sub/ic_membership.png" class="ml-20" alt=""></a>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Optional Programs</h4>
                    </div>
                    <div class="bg-box type-notice">
                        <p class="tit">General Notice for Optional Programs</p>
                        <ul class="list-type list-type-decimal type2">
                            <li>Each participant may register up to 3 accompanying persons for each program.</li>
                            <li>Each program is available on a first-come, first-served basis and may close early depending on the number of applicants. </li>
                        </ul>
                    </div>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">Optional Programs</caption>
                            <colgroup>
                                <col style="width: 15%;">
                                <col style="width: 15%;">
                                <col style="width: 10%;">
                                <col style="width: 20%;">
                                <col style="width: 20%;">
                                <col style="width: 20%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">Program</th>
                                <th scope="col">Date</th>
                                <th scope="col">Time</th>
                                <th scope="col">Place</th>
                                <th scope="col">Note</th>
                                <th scope="col">Fee</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Golf Competition</td>
                                <td>September 9 (Wed), 2026</td>
                                <td>TBD</td>
                                <td>TBD</td>
                                <td>Online pre-registration is required for participation; no on-site registration will be accepted. Please note that the green fee must be paid on-site by each participant.</td>
                                <td>Free of Charge</td>
                            </tr>
                            <tr>
                                <td>Welcome Reception</td>
                                <td>September 9 (Wed), 2026</td>
                                <td>19:00 – 20:30</td>
                                <td>The Ballroom, East Tower,<br>Grand Hyatt Incheon</td>
                                <td>Casual standing reception with finger foods provided.</td>
                                <td>Free of Charge</td>
                            </tr>
                            <tr>
                                <td rowspan="2">Gala Dinner</td>
                                <td rowspan="2">September 11 (Fri), 2026</td>
                                <td rowspan="2">18:30 – 20:00</td>
                                <td rowspan="2">The Ballroom, East Tower,<br>Grand Hyatt Incheon</td>
                                <td rowspan="2"> A formal sit-down dinner featuring a full course menu served at round tables.</td>
                                <td>Online Registration: USD 100</td>
                            </tr>
                            <tr>
                                <td>On-site Registration: USD 150</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Registration Fee Includes</h4>
                    </div>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">Registration Fee Includes</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">Registration Category</th>
                                <th scope="col">Registration Fee Includes Access to</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Dr. / MD</td>
                                <td rowspan="3" class="text-left">
                                    <ul class="list-type list-type-bar">
                                        <li>Opening &amp; Closing Ceremony</li>
                                        <li>Welcome Reception</li>
                                        <li>Exhibition Hall</li>
                                        <li>Coffee Break</li>
                                        <li>All Program Sessions</li>
                                        <li>Sponsored Symposiums (Breakfast, Luncheon)</li>
                                        <li>Congress Kit (Conference Bag, Souvenir, Program Book, etc.)</li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td>Clinical &amp; Research Fellow / Resident</td>
                            </tr>
                            <tr>
                                <td>Student / Nurse / Therapist</td>
                            </tr>
                            <tr>
                                <td>Exhibitor / Company</td>
                                <td rowspan="2" class="text-left">
                                    <ul class="list-type list-type-bar">
                                        <li>Opening &amp; Closing Ceremony</li>
                                        <li>Welcome Reception</li>
                                        <li>Exhibition Hall</li>
                                        <li>Coffee Break</li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td>Accompanying Person</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Group Registration</h4>
                    </div>
                    <ul class="list-type list-type-star">
                        <li>For group registration (10 participants or more), please download the form and complete the required details. <br>
						After completing the form below, please send it to the APKASS 2026 Korea & ICKAS 2026 Secretariat (<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>).</li>
                        <li>Group registration is only available for Bank Transfer (Credit Card payment is not available).</li>
                        <li>Please kindly note that there is no discount for group registration.</li>
                    </ul>
                    <div class="btn-wrap text-left type-regi">
                        <a href="#n" onclick="alert('Will be updated.')" class="btn btn-type1 color-type3">Group Registration Form <img src="/assets/image/sub/ic_form.png" class="ml-20" alt=""></a>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Payment Method</h4>
                    </div>
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">Credit Card Payment</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>Payment by credit card is possible only through the online registration system.</li>
                        <li>All service charges of credit cards are to be paid by the registrants.</li>
                        <li>Credit card payments cannot be made in installments.</li>
                    </ul>
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">Bank Transfer Information (Wire Transfer)</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>The sender’s name must be identical to the registrant’s name. If the names are different, please contact the Secretariat (<a class="text-skyblue" href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a>).</li>
                        <li>A confirmation letter will only be sent after receipt of the required fees.</li>
                        <li>All bank charges for remittance must be paid by registrants. Any balances should be paid on-site to complete registration.</li>
                        <li>A copy of the bank transfer (or other proof of payment) will be required if registration fees were not credited to the account on time.</li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">Registration Fee Includes</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <tbody>
                            <tr>
                                <th scope="row">Bank Name</th>
                                <td>KEB HANA BANK</td>
                            </tr>
                            <tr>
                                <th scope="row">Bank Address</th>
                                <td><!-- Boramae Academy Tower, 16, Boramae-ro 5-ga-gil, Dongjak-gu, Seoul -->04523) 35, EULJI-RO, Jung-GU, Seoul, South Korea</td>
                            </tr>
                            <tr>
                                <th scope="row">Swift Code</th>
                                <td>KOEXKRSE</td>
                            </tr>
                            <tr>
                                <th scope="row">Account Number</th>
                                <td><!-- 177-910024-44204 -->253-890023-64138</td>
                            </tr>
                            <tr>
                                <th scope="row">Account Name</th>
                                <td>KOREAN ARTHROSCOPY SOCIETY</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Registration Confirmation</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>In case of <strong>credit card payment,</strong> registration confirmation will be sent to you via e-mail right after the completion of online registration.</li>
                        <li>In case of <strong>bank transfer payment,</strong> registration confirmation will be sent to you via e-mail within 7 working days upon making the full payment.</li>
                        <li>You can check your payment status and download your receipt on your ‘My Page’ once your registration is confirmed.</li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">Registration confirmation</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <tbody>
                            <tr>
                                <th scope="row">Payment Needed</th>
                                <td>Payment has not yet been received.<br>(Your wire transfer payment is being confirmed)</td>
                            </tr>
                            <tr>
                                <th scope="row">Completed</th>
                                <td>Online registration and payment have been successfully completed.</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">Cancellation and Refund Policy</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>Cancellation requests must be sent via e-mail (<a class="text-skyblue" href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a>) and <b>must be confirmed by the Secretariat.</b></li>
						<li>Please include your registration account details in the request.</li>
                        <li><b>The refund process may take up to 7 days to complete.</b></li>
                        <li><b>All bank charges incurred during the refund process must be borne by the registrant.</b></li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">Cancellation and Refund Policy</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">Until August 10 (Mon), 2026</th>
                                <th scope="col">From August 11 (Tue), 2026</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong class="text-skyblue">Full Refund</strong></td>
                                <td><strong class="text-red">No Refund</strong></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="btn-wrap">
                        <!-- @if(isAdmin())
                            <a href="{{ route('registration.apply',['price_unit'=>'overseas']) }}" class="btn btn-type1 color-type6">Go to Register</a>
                        @endif -->
                        <a href="{{ route('registration.apply',['price_unit'=>'overseas']) }}" class="btn btn-type1 color-type6">Go to Register</a>
                    </div>
                </div><!--// sub-tab-con -->

                <!-- Domestic -->
                <div class="sub-tab-con js-tab-con">
                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">등록 일정</h4>
                    </div>
                    <div class="table-wrap">
                        <table class="cst-table">
                            <caption class="hide">등록 일정</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col>
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">조기등록 마감일</th>
                                <th scope="col">정규등록 마감일</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong class="text-pink">2026년 6월 14일 일요일</strong></td>
                                <td><strong class="text-pink">2026년 8월 10일 월요일</strong></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">등록 절차</h4>
                    </div>
                    <ul class="regi-step-list">
                        <li class="step1">
                            <div class="step-box">
                                <p class="step">Step 1</p>
                                <img src="/assets/image/sub/img_guidelines_step01.png" alt="">
                                <p>온라인 등록</p>
                            </div>
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step2">
                            <div class="step-box">
                                <p class="step">Step 2</p>
                                <img src="/assets/image/sub/img_guidelines_step02.png" alt="">
                                <p>결제 진행</p>
                            </div>
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step3">
                            <div class="step-box">
                                <p class="step">Step 3</p>
                                <img src="/assets/image/sub/img_guidelines_step03.png" alt="">
                                <p>등록 완료 이메일 수령*</p>
                            </div>
                           
                        </li>
                        <li class="arrow">
                            <img src="/assets/image/sub/img_guidelines_arrow.png" alt="">
                        </li>
                        <li class="step4">
                            <div class="step-box">
                                <p class="step">Step 4</p>
                                <img src="/assets/image/sub/img_guidelines_step04.png" alt="">
                                <p>등록완료</p>
                            </div>
                        </li>
                    </ul>
					<div class="bg-box type-notice">
						<span> * 등록 완료 이메일을 받지 못하신 경우 (<a class="text-skyblue" href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a>)으로 문의해주시기 바랍니다.</span>
					</div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">등록비 안내</h4>
                    </div>
					<p style="text-align:right;">(단위: KRW)</p>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">등록비 안내</caption>
                            <colgroup>
                                <col style="width: 14%;">
                                <col style="width: 20%;">
                                <col style="width: 23%;">
                                <col style="width: 23%;">
                                <col style="width: 20%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col" colspan="2">등록 구분</th>
                                <th scope="col">조기등록<br> (2026년 2월 2일 ~ 2026년 6월 14일)</th>
                                <th scope="col">정규등록<br> (2026년 6월 15일 ~ 2026년 8월 10일)</th>
                                <th scope="col">현장등록</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th rowspan="2">Dr. / MD</th>
                                <th>APKASS Member <sup>1)</sup></th>
                                <td>500,000</td>
                                <td>600,000</td>
                                <td>700,000</td>
                            </tr>
                            <tr>
                                <th>Non-member</th>
                                <td>600,000</td>
                                <td>700,000</td>
                                <td>800,000</td>
                            </tr>
                            <tr>
                                <th colspan="2">Clinical &amp; Research Fellow / Resident <sup>2)</sup></th>
                                <td>350,000</td>
                                <td>450,000</td>
                                <td>550,000</td>
                            </tr>
                            <tr>
                                <th colspan="2">Student / Nurse / Therapist <sup>2)</sup></th>
                                <td>200,000</td>
                                <td>280,000</td>
                                <td>350,000</td>
                            </tr>
                            <tr>
                                <th colspan="2">Exhibitor / Company <sup>3)</sup></th>
                                <td>150,000</td>
                                <td>200,000</td>
                                <td>250,000</td>
                            </tr>
                            <tr>
                                <th colspan="2">Accompanying Person <sup>4)</sup></th>
                                <td>150,000</td>
                                <td>200,000</td>
                                <td>250,000</td>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-box has-btn color-01">
                        <div class="text-box">
                            <sup>1)</sup> APKASS 회원은 회원 인증을 완료해야 등록비 할인 혜택을 받으실 수 있습니다.<br>
							&nbsp;&nbsp;&nbsp;&nbsp;등록 전, 우측 ‘확인하기’ 버튼을 통해 로그인하여 회원 상태 캡처본을 저장하시거나, 회비 납부 후 수령한 Confirmation 혹은 Renewal Letter를 미리 준비해 주시기 바랍니다.<br>
							&nbsp;&nbsp;&nbsp;&nbsp;해당 증빙 자료는 [학술대회 등록 단계]에서 업로드하셔야 하며, 회원 자격은 학술대회 종료일까지 유효해야 합니다.<br>
							&nbsp;&nbsp;&nbsp;&nbsp;(회원 상태 확인을 원하시면 우측의 ‘HERE’ 버튼을 클릭하세요.)

                        </div>
                        <a href="https://apkass.org/membership-account/" target="_blank" title="Open" class="btn btn-type1 color-type10">
                            확인하기<img src="/assets/image/sub/ico_btn_arrow.png" class="right">
                        </a>
                    </div>
                    <div class="bg-box color-02">
                        <sup>2)</sup> Clinical & Research Fellow, Resident, Student, Nurse, Therapist:  할인 요금 혜택을 받으시려면 온라인 등록 시 반드시 신분 확인 서류를 업로드해 주셔야 합니다.<br>
						&nbsp;&nbsp;&nbsp;&nbsp;(증빙 서류: 소속 기관장 직인이 날인된 확인서 또는 학생증/사원증/재직증명서/재학증명서 사본)
                    </div>
                    <div class="bg-box color-01">
                        <sup>3)</sup> Exhibitor / Company: 본 항목은 후원사 및 전시 업체에 기본으로 제공되는 무료 등록 인원을 초과하여 추가 등록이 필요한 경우에 해당합니다.
                    </div>
                    <div class="bg-box color-02">
                        <sup>4)</sup> Accompanying Person: 유료 등록자 1인당 최대 3명의 Accompanying Person을 등록할 수 있습니다.
                    </div>
                    
                    <div class="bg-box type-notice">
                        <span>NOTICE:</span><br class="m-show"> 증빙 서류가 미비하거나 유효하지 않은 경우, 결제 완료 후에도 등록이 취소될 수 있습니다. 서류에 문제가 있을 경우 사무국에서 개별 이메일로 보완 요청을 드릴 예정이오니, 등록 시 정확한 서류를 업로드해 주시기 바랍니다.
                    </div>
                    <div class="bg-box type-membership has-btn">
                        <div class="text-box">
                            <p class="tit">APKASS 회원 가입 안내</p>
                            <p class="desc">APKASS의 회원이 되시면 풍부한 경험과 깊은 전문성을 갖춘 베테랑 전문가 및 의료진, 그리고 혁신적이고 참신한 아이디어로 미래의 도전에 맞설 준비가 된 활기찬 젊은 연구자들과 함께하시게 됩니다. [바로가기] 버튼을 누르시면 APKASS 회원 가입 페이지로 연결됩니다.</p>
                        </div>
                        <a href="https://apkass.org/membership-checkout/?pmpro_level=1" target="_blank" title="Open" class="btn btn-type1 color-type9">바로가기 <img src="/assets/image/sub/ic_membership.png" class="ml-20" alt=""></a>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">추가 프로그램</h4>
                    </div>
                    <div class="bg-box type-notice">
                        <p class="tit">추가 프로그램 안내</p>
                        <ul class="list-type list-type-decimal type2">
                            <li>각 참가자는 프로그램별로 동반인 최대 3명까지 등록할 수 있습니다.</li>
                            <li>모든 프로그램은 선착순으로 접수되며, 신청 인원에 따라 조기에 마감될 수 있습니다.</li>
                        </ul>
                    </div>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">추가 프로그램</caption>
                            <colgroup>
                                <col style="width: 15%;">
                                <col style="width: 15%;">
                                <col style="width: 10%;">
                                <col style="width: 20%;">
                                <col style="width: 20%;">
                                <col style="width: 20%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">프로그램</th>
                                <th scope="col">일자</th>
                                <th scope="col">시간</th>
                                <th scope="col">장소</th>
                                <th scope="col">비고</th>
                                <th scope="col">가격</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Golf Competition</td>
                                <td>2026년 9월 9일 수요일</td>
                                <td>TBD</td>
                                <td>TBD</td>
                                <td>온라인 사전 등록이 필수이며, 현장 등록은 불가합니다. Green Fee는<Br>등록비에 포함되어 있지 않으므로,<br>참가자 본인이 부담하여 현장에서<br>직접 결제하셔야 합니다.</td>
                                <td>무료</td>
                            </tr>
                            <tr>
                                <td>Welcome Reception</td>
                                <td>2026년 9월 9일 수요일</td>
                                <td>19:00 – 20:30</td>
                                <td>The Ballroom, East Tower,<br>Grand Hyatt Incheon</td>
                                <td>핑거푸드가 제공되는 캐주얼한<br>스탠딩 리셉션입니다.</td>
                                <td>무료</td>
                            </tr>
                            <tr>
                                <td rowspan="2">Gala Dinner</td>
                                <td rowspan="2">2026년 9월 11일 금요일</td>
                                <td rowspan="2">18:30 – 20:00</td>
                                <td rowspan="2">The Ballroom, East Tower,<br>Grand Hyatt Incheon</td>
                                <td rowspan="2">라운드 테이블에 앉아 정찬<br>코스 요리를 즐기는 공식<br>만찬입니다.</td>
                                <td>사전등록: 100,000원</td>
                            </tr>
                            <tr>
                                <td>현장등록: 150,000원</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">등록비 포함사항</h4>
                    </div>
                    <div class="table-wrap scroll-x touch-help">
                        <table class="cst-table">
                            <caption class="hide">등록비 포함사항</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">등록 구분</th>
                                <th scope="col">등록비 포함사항</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Dr. / MD</td>
                                <td rowspan="3" class="text-left">
                                    <ul class="list-type list-type-bar">
                                        <li>Opening &amp; Closing Ceremony</li>
                                        <li>Welcome Reception</li>
                                        <li>Exhibition Hall</li>
                                        <li>Coffee Break</li>
                                        <li>All Program Sessions</li>
                                        <li>Sponsored Symposiums (Breakfast, Luncheon)</li>
                                        <li>Congress Kit (Conference Bag, Souvenir, Program Book, etc.)</li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td>Clinical &amp; Research Fellow / Resident</td>
                            </tr>
                            <tr>
                                <td>Student / Nurse / Therapist</td>
                            </tr>
                            <tr>
                                <td>Exhibitor / Company</td>
                                <td rowspan="2" class="text-left">
                                    <ul class="list-type list-type-bar">
                                        <li>Opening &amp; Closing Ceremony</li>
                                        <li>Welcome Reception</li>
                                        <li>Exhibition Hall</li>
                                        <li>Coffee Break</li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td>Accompanying Person</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">단체 등록</h4>
                    </div>
                    <ul class="list-type list-type-star">
                        <li>단체등록(10인 이상)의 경우, 아래 양식을 다운받아 작성해주시기 바랍니다.<br>
						작성이 완료된 파일은 APKASS 2026 Korea & ICKAS 2026 사무국(<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>)으로 보내주시기 바랍니다.</li>
                        <li>단체등록의 경우, 계좌이체 결제만 가능합니다. (카드 결제는 불가능합니다.)</li>
                        <li>별도의 단체등록 할인은 없습니다.</li>
                    </ul>
                    <div class="btn-wrap text-left type-regi">
                        <a href="#n" onclick="alert('Will be updated.');" class="btn btn-type1 color-type3">단체 등록 양식 <img src="/assets/image/sub/ic_form.png" class="ml-20" alt=""></a>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">결제방법</h4>
                    </div>
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">카드 결제</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>온라인 등록 시스템을 통해서만 카드 결제가 가능합니다.</li>
                        <li>카드 결제 수수료는 등록자가 부담합니다.</li>
                        <li>카드 결제 시 할부결제는 불가합니다.</li>
                    </ul>
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">계좌이체</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>계좌이체로 납부하실 경우 송금자와 등록자의 이름이 동일해야 합니다. </li>
                        <li>등록자명과 송금인명이 다를 경우, 학술대회 사무국(<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>)으로 연락주시기 바랍니다. </li>
                        <li>등록비 영수증은 결제 확인 후에 이메일로 발송됩니다.</li>
                        <li>송금 시 발생하는 모든 은행 수수료는 등록자가 부담해야 합니다.</li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">결제정보</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <tbody>
                            <tr>
                                <th scope="row">은행명</th>
                                <td>하나은행</td>
                            </tr>
                            <tr>
                                <th scope="row">예금주</th>
                                <td>대한관절경학회</td>
                            </tr>
                            <tr>
                                <th scope="row">계좌번호</th>
                                <td>177-910024-44204</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">결제상태 확인</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>등록 취소는 이메일(<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>)을 통해서만 가능하며, <b>반드시 사무국의 확인(회신)을 받으셔야 합니다.</b></li>
                        <li>취소 요청 시 등록 계정 정보를 함께 보내주시기 바랍니다. </li>
                        <li><b>환불 처리에는 영업일 기준 최대 7일이 소요될 수 있습니다.</b></li>
						<li><b>등록비 환불 시 발생하는 모든 은행 송금 수수료는 등록자 본인 부담</b>입니다.</li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">결제상태 확인</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <tbody>
                            <tr>
                                <th scope="row">Payment Needed</th>
                                <td>결제가 이루어지지 않은 ‘등록 미완료‘ 상태</td>
                            </tr>
                            <tr>
                                <th scope="row">Completed</th>
                                <td>카드결제가 완료되었거나, 계좌이체를 통해 입금 확인이 완료된 상태</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="sub-tit-wrap">
                        <h4 class="sub-tit">취소 및 환불 규정</h4>
                    </div>
                    <ul class="list-type list-type-bar">
                        <li>취소를 원하시는 경우, 사무국 메일(<a href="mailto:reg@apkass2026korea.org" class="text-skyblue">reg@apkass2026korea.org</a>)로 등록 계정과 함께 취소 요청 메일을 보내주시기 바랍니다.</li>
                        <li>취소(환불) 신청 후 사무국에서 확인 및 진행합니다.</li>
                        <li>등록비 환불 시 발생하는 송금 수수료는 등록자가 부담해야 합니다.</li>
                    </ul>
                    <div class="table-wrap scroll-x touch-help mt-10">
                        <table class="cst-table">
                            <caption class="hide">취소 및 환불 규정</caption>
                            <colgroup>
                                <col style="width: 50%;">
                                <col style="width: 50%;">
                            </colgroup>
                            <thead>
                            <tr>
                                <th scope="col">2026년 8월 10일까지 등록 취소 시</th>
                                <th scope="col">2026년 8월 11일부터 등록 취소 시</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong class="text-skyblue">전액환불</strong></td>
                                <td><strong class="text-red">환불불가</strong></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="btn-wrap">
                        <!-- @if(isAdmin())
                            <a href="{{ route('registration.apply',['price_unit'=>'domestic']) }}" class="btn btn-type1 color-type6">Go to Register</a>
                        @endif -->
                        <a href="{{ route('registration.apply',['price_unit'=>'domestic']) }}" class="btn btn-type1 color-type6">Go to Register</a>
                    </div>
                </div><!--// sub-tab-con -->

            </div><!--// guidelines-wrap-->

        </div>
    </article>
@endsection

@section('addScript')

@endsection
