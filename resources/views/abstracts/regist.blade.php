@extends('layouts.web-layout')

@section('addStyle')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.10/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.10/dist/sweetalert2.min.js"></script>
    {{--    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/css/sweetalert2.min.js') }}">--}}
    {{--    <script src="{{ asset('plugins/sweetalert2/js/sweetalert2.min.js') }}"></script>--}}
@endsection

@section('contents')

    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="m-hide">
                <div class="page-tit-wrap mt-0">
                    <h3 class="page-tit">Online Submission</h3>
                </div>

                <ul class="step-list">
                    <li class="{{ (request()->step ?? '') == '1' ? 'on' : '' }}">
                        <div class="img-wrap">
                            <img src="/assets/image/sub/ico_online_step01.png" alt="">
                        </div>
                        <p>
                            <span>Step 01</span>
                            <strong>Author’s Information</strong>
                        </p>
                    </li>
                    <li class="{{ (request()->step ?? '') == '2' ? 'on' : '' }}">
                        <div class="img-wrap">
                            <img src="/assets/image/sub/ico_online_step02.png" alt="">
                        </div>
                        <p>
                            <span>Step 02</span>
                            <strong>Abstract Application</strong>
                        </p>
                    </li>
                    <li class="{{ (request()->step ?? '') == '3' ? 'on' : '' }}">
                        <div class="img-wrap">
                            <img src="/assets/image/sub/ico_online_step03.png" alt="">
                        </div>
                        <p>
                            <span>Step 03</span>
                            <strong>Confirmation</strong>
                        </p>
                    </li>
                </ul>

                <div class="online-wrap">
                    <img src="/assets/image/sub/img_online.png" alt="">

                    @if($step != '3')
                        <ul class="list-type list-type-dot">
                            <li>Your abstract cannot be saved temporarily during the submission process.</li>
                            <li>If you click ‘Cancel’ while entering your information, all entered content will be deleted and not saved.</li>
                            <li>You must click the ‘Submit’ button in the final step to complete your submission.</li>
							<li style="color:#e60000;">Please note that your abstract submission is completed only after you receive the confirmation email titled<br>
							<b>“[APKASS 2026 Korea & ICKAS 2026] Abstract Submission Has Been Completed”</b> at your submitted email address.</li>
                        </ul>
                    @else
                        <ul class="list-type list-type-dot">
                            <li>This page allows you to review the information you entered in Steps 01-02 before final submission.</li>
                            <li> Please check that all details are correct and click Submit to complete your submission.</li>
                            <li>If any information needs to be corrected, please click Previous to go back and make the necessary changes.</li>
							<li style="color:#e60000;">Please note that your abstract submission is completed only after you receive the confirmation email titled<br>
							<b>“[APKASS 2026 Korea & ICKAS 2026] Abstract Submission Has Been Completed”</b> at your submitted email address.</li>
                        </ul>
                    @endif
                </div>

                <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($abs->sid) ? $abs->sid : '' }}" data-case="abstract-step{{ ($step) ?? '1' }}">

                    @include('abstracts.form.step'.$step)

                    @if($step == '1')
                        <div class="btn-wrap text-center">
                            <a href="javascript:;" class="btn btn-type1 color-type4 btn-line cancle">Cancel</a>
                            <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type2">Next</a>
                        </div>
                    @elseif($step == '2')
                        <div class="btn-wrap text-center">
                            <a href="javascript:;" class="btn btn-type1 color-type4 btn-line cancle">Cancel</a>
                            <a href="{{ route('abstract.regist',['step'=>'1', 'sid'=>$abs->sid ]) }}" class="btn btn-type1 color-type1 btn-line">Previous</a>
                            <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type2">Next</a>
                        </div>
                    @else
                        @if(strpos(request()->url(), 'mypage') !== false)
                            <div class="btn-wrap text-center">
                                <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type5 btn-line">Modify</a>
                                <a href="javascript:;" class="btn btn-type1 color-type4 btn-line cancle">Cancel</a>
                            </div>
                        @else
                            <div class="btn-wrap text-center">
                                <a href="javascript:;" class="btn btn-type1 color-type4 btn-line cancle">Cancel</a>
                                <a href="{{ route('abstract.regist',['step'=>'2', 'sid'=>$abs->sid ]) }}" class="btn btn-type1 color-type1 btn-line">Previous</a>
                                <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type2">Submit</a>
                            </div>
                        @endif
                    @endif

                </form>
            </div>

            <div class="notice-box m-show">
                <img src="/assets/image/sub/img_only_pc.png" alt="">
                <p class="tit">Only available on the PC</p>
            </div>

        </div>
    </article>
@endsection

@section('addScript')
    <script>

    </script>

    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstract.data') }}';

        $(document).on('click', '.cancle', function() {
            Swal.fire({
                title: 'If you cancel now, your entered information will be deleted and cannot be recovered. Proceed with cancel?',
                // text: '다시 되돌릴 수 없습니다. 신중하세요.',
                icon: 'warning',

                showCancelButton: true, // cancel버튼 보이기. 기본은 원래 없음
                confirmButtonColor: '#3085d6', // confrim 버튼 색깔 지정
                cancelButtonColor: '#d33', // cancel 버튼 색깔 지정
                confirmButtonText: 'Yes, cancel', // confirm 버튼 텍스트 지정
                cancelButtonText: 'Go back', // cancel 버튼 텍스트 지정

                reverseButtons: false, // 버튼 순서 거꾸로

            }).then(result => {
                // 만약 Promise리턴을 받으면,
                if (result.isConfirmed) { // 만약 모달창에서 confirm 버튼을 눌렀다면
                    location.href="{{ route('abstract.submission') }}";
                }
            });
        });

        //캡챠
        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });

        const boardSubmit = () => {

            let ajaxData = newFormData(form);

            if( $(".tinymce").length > 0 ){
                ajaxData.append('purpose', tinymce.get('purpose').getContent());
                ajaxData.append('methods', tinymce.get('methods').getContent());
                ajaxData.append('results', tinymce.get('results').getContent());
                ajaxData.append('conclusion', tinymce.get('conclusion').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>


    @if($step == '1')
        @yield('step1-script')
    @elseif($step == '2')
        @yield('step2-script')
    @else
        @yield('step3-script')
    @endif
@endsection
