@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">
            <div class="visa-conbox">
                <div class="page-tit-wrap mt-0">
                    <h3 class="page-tit">Visa</h3>
                </div>


                <div class="sub-tit-wrap mt-0">
                    <h4 class="sub-tit">Visa & Entry Requirements</h4>
                </div>
                <!-- 
                <p>You can check whether you need a visa by accessing the following button. <a href="https://www.visa.go.kr/main/openMain.do" target="_blank" class="btn btn-small color-type9">Visa & Entry Requirements <span class="icon"><img src="/assets/image/sub/ic_requirements.png" alt=""></span></a></p>
                <p>If you need more information, click the following button. <a href="https://english.visitkorea.or.kr/svc/contents/contentsView.do?vcontsId=140769&menuSn=450" target="_blank" class="btn btn-small color-type3">More Information</a></p>
                -->
                <ul class="visa-list">
                    <li>
                        <img src="/assets/image/sub/img_visa01.png" alt="">
                        <p class="title">Visa Navigator: Check Your Visa Requirements</p>
                        <p class="des">Please use the Visa Navigator to check whether you need a visa to enter Korea. The tool provides personalized information based on 
                            your nationality, purpose of visit, and length of stay.</p>
                        <a href="https://www.visa.go.kr/main/openMain.do" target="_blank" class="btn btn-type1 color-type5">Visa Navigator <img src="/assets/image/sub/ico_btn_arrow.png" class="right"></a>
                    </li>
                    <li>
                        <img src="/assets/image/sub/img_visa02.png" alt="">
                        <p class="title">K-ETA: Electronic Travel Authorization<br> for Visa-Free Visitors</p>
                        <p class="des">Travelers from visa-exempt countries are required to apply for K-ETA through the official website at least 72 hours prior to departure to ensure a smooth boarding process.<br>Please visit the link below to check your eligibility and submit your application.</p>
                        <a href="https://english.visitkorea.or.kr/svc/contents/contentsView.do?vcontsId=140769&menuSn=450" target="_blank" class="btn btn-type1 color-type2">Apply for K-ETA <img src="/assets/image/sub/ico_btn_arrow.png" class="right"></a>
                    </li>
                </ul>
                
                <div class="sub-tit-wrap">
                    <h4 class="sub-tit">Letter of Invitation</h4>
                </div>
                <div class="note-wrap type2">
                    <img src="/assets/image/sub/img_invitation.png" alt="">
                    <ul class="list-type list-type-dot">
                        <li>The Organizing Committee is pleased to provide a Letter of Invitation for participants of APKASS 2026 Korea & ICKAS 2026 who require it for their visa application to visit Korea.</li>
                        <li>Please be advised that the Letter of Invitation will be provided only to the participants who have completed the registration with the full payment.</li>
                        <li>To request the Letter of Invitation, please send an email to the secretariat at <a href="mailto:reg@apkass2026korea.org">reg@apkass2026korea.org</a> with your registration information.</li>
                        <li>We do not provide any notarization services related to visas.</li>
                    </ul>
                </div>
            </div>
        </div>
    </article>
@endsection

@section('addScript')

@endsection
