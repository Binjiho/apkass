@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')

    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="m-hide">
                <!-- s:가입 완료 -->
                <div class="signup-complete-wrap">
                    <img src="/assets/image/sub/ic_online_complete.png" alt="">
                    <div class="tit">Your abstract has been <span class="text-skyblue">successfully submitted!</span></div>
                    <span class="highlights">Abstract Submission No. : {{ $abs->reg_num ?? '' }}</span>
                    <ul class="list-type list-type-dot">
                        <li>Your abstract has been successfully submitted.</li>

                        @php
                            $dbDate = $abs->abstractSetting()->edate ?? date('Y-m-d H:i:s');

                            // 2. DateTime 객체 생성
                            $date = new DateTime($dbDate);

                            // 3. 포맷 변환
                            // F: 월(영문 전체), j: 일(숫자), l: 요일(영문 전체), Y: 년도(4자리), H:i: 시간:분
                            $formattedDate = $date->format('F j') . '(' . $date->format('D') . '), ' . $date->format('Y H:i') . '(KST)';
                        @endphp

                        <li>You may review and modify your submitted abstract via “My Page” on the congress website until<strong class="text-red"> March 31 (Tue.), 2026</strong> (Abstract Submission Deadline).</li>
						<li class="text-red">Please note that your abstract submission is completed only after you receive the confirmation email titled <br><strong>“[APKASS 2026 Korea & ICKAS 2026] Abstract Submission Has Been Completed”</strong> at your submitted email address.</li>
                            <!-- <strong class="text-red">After {{ $formattedDate ?? '' }}</strong> (Abstract Submission Deadline), you will no longer be able to modify your submitted abstract.</li> -->
                    </ul>
                    <div class="btn-wrap text-center">
                        <a href="{{ route('abstract.regist', ['step' => '1']) }}" class="btn btn-type1 color-type3">Submit Another Abstract</a>
                        <a href="javascript:alert('Will be updated.');" class="btn btn-type1 color-type3">Go to Registration</a>
                        <a href="{{ route('mypage.abstract') }}" class="btn btn-type1 color-type6">Go to My Page</a>
                    </div>
                </div>
                <!-- //e:가입 완료 -->
            </div>

            <div class="notice-box m-show">
                <img src="/assets/image/sub/img_only_pc.png" alt="">
                <p class="tit">Only available on the PC</p>
            </div>

        </div>
    </article>
@endsection

@section('addScript')

@endsection
