@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')

    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="page-tit-wrap mt-0">
                <h3 class="page-tit">Abstract Submission</h3>
            </div>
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
                    <tbody>
                    <tr>
                        <th scope="row">Abstract Submission Deadline</th>
                        <td>March 31 (Tue), 2026</td>
                    </tr>
                    <tr>
                        <th scope="row">Acceptance Notification</th>
                        <td>May 14 (Thu), 2026</td>
                    </tr>
                    </tbody>
                </table>
            </div>
			<div class="btn-wrap">
                    <a href="{{ route('abstract.regist',['step'=>1]) }}" class="btn btn-type1 color-type2">Abstract Submission</a>
                </div>
            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Presentation Type</h4>
            </div>
            <ul class="list-type list-type-dot">
                <li>On the abstract submission page, you can select your presentation type: ‘Oral Presentation’, ‘E-Poster’, or ‘Either Oral Presentation or E-Poster’. </li>
				<li>The Scientific Committee will decide on the final presentation type of the accepted abstract.</li>
            </ul>
            <ul class="abstract-type-list">
                <li>
                    <img src="/assets/image/sub/ico_submission01.png" alt="">
                    <p>Oral Presentation</p>
                </li>
                <li>
                    <img src="/assets/image/sub/ico_submission02.png" alt="">
                    <p>E-Poster</p>
                </li>
                <li>
                    <img src="/assets/image/sub/ico_submission03.png" alt="">
                    <p>Either Oral Presentation or E-Poster</p>
                </li>
            </ul>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Topics</h4>
            </div>
			<ul class="list-type list-type-dot">
				<li>1<sup>st</sup> Topic: Anatomical Region / 2<sup>nd</sup> Topic: Procedure or Disease Category</li>
				<li>Please select one topic from each category.</li>
				<!-- <li>The available 2<sup>nd</sup> Topic options may differ depending on the selected 1<sup>st</sup> Topic.</li> -->
			</ul>
            <ul class="abstract-topic-list">
                <li>
                    <div class="table-wrap">
                        <table class="cst-table">
                            <caption class="hide">1<sup>st</sup> Topic</caption>
                            <colgroup>
                                <col>
                            </colgroup>
                            <thead>
                            <th>1<sup>st</sup> Topic</th>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Knee</td>
                            </tr>
                            <tr>
                                <td>Shoulder & Elbow</td>
                            </tr>
                            <tr>
                                <td>Hip & Pelvis</td>
                            </tr>
                            <tr>
                                <td>Foot & Ankle</td>
                            </tr>
                            <tr>
                                <td>Wrist & Hand</td>
                            </tr>
                            <tr>
                                <td>Spine</td>
                            </tr>
                            <tr>
                                <td>Miscellaneous</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </li>
                <li>
                    <div class="table-wrap">
                        <table class="cst-table type2">
                            <caption class="hide">2<sup>nd</sup> Topic</caption>
                            <colgroup>
                                <col>
                            </colgroup>
                            <thead>
                            <th>2<sup>nd</sup> Topic</th>
                            </thead>
                            <tbody>
                            <tr>
                                <td>AI / Technological / Engineering Innovation</td>
                            </tr>
                            <tr>
                                <td>Arthroplasty</td>
                            </tr>
                            <tr>
                                <td>Arthroscopy</td>
                            </tr>
                            <tr>
                                <td>Basic Science</td>
                            </tr>
                            <tr>
                                <td>Fracture</td>
                            </tr>
                            <tr>
                                <td>Joint Preservation</td>
                            </tr>
                            <tr>
                                <td>Muscle and Tendon</td>
                            </tr>
                            <tr>
                                <td>Non-operative Treatment</td>
                            </tr>
                            <tr>
                                <td>Orthobiologics</td>
                            </tr>
                            <tr>
                                <td>Osteoarthritis</td>
                            </tr>
                            <tr>
                                <td>Osteotomy</td>
                            </tr>
                            <tr>
                                <td>Injury Prevention and Rehabilitation</td>
                            </tr>
                            <tr>
                                <td>Sports Medicine</td>
                            </tr>
                            <tr>
                                <td>Sports Rehabilitation</td>
                            </tr>
                            <tr>
                                <td>Miscellaneous</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </li>
            </ul>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Abstract Submission Process</h4>
            </div>
            <ul class="abstract-step-list">
                <li>
                    <p class="step">Step 1</p>
                    <img src="/assets/image/sub/img_abstract_step01.png" alt="">
                    <p>Sign-up and Log in</p>
                    <span>
                        Sign-up and log in on this website. <br>
                        If you are already signed-up on this website, you can use your account for your abstract submission.
                    </span>
                </li>
                <li class="arrow">
                    <img src="/assets/image/sub/img_abstract_arrow.png" alt="">
                </li>
                <li>
                    <p class="step">Step 2</p>
                    <img src="/assets/image/sub/img_abstract_step02.png" alt="">
                    <p>Submission & Confirmation</p>
                    <span>
                        After you submit your abstract, a confirmation email will be sent to the presenting author and the corresponding author.
                    </span>
                </li>
                <li class="arrow">
                    <img src="/assets/image/sub/img_abstract_arrow.png" alt="">
                </li>
                <li>
                    <p class="step">Step 3</p>
                    <img src="/assets/image/sub/img_abstract_step03.png" alt="">
                    <p>Review & Modification</p>
                    <span>
                        You can review or modify your submitted abstracts by visiting ‘My Page’.
                    </span>
                </li>
                <li class="arrow">
                    <img src="/assets/image/sub/img_abstract_arrow.png" alt="">
                </li>
                <li>
                    <p class="step">Step 4</p>
                    <img src="/assets/image/sub/img_abstract_step04.png" alt="">
                    <p>Acceptance Notice</p>
                    <span>
                        An acceptance notification will be sent to the presenting author and corresponding author via e-mail.
                    </span>
                </li>
            </ul>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Abstract Submission Guidelines</h4>
            </div>
            <ul class="list-type list-type-dot">
                <li>The abstract should describe original and unpublished research related to conference.</li>
                <li>All abstracts must be submitted via the congress website ONLY.</li>
                <li>Authors are responsible for ensuring that their abstracts are free of typographical and grammatical errors. No edits or corrections will be permitted after the submission deadline.</li>
                <li>The reviewers will judge the abstracts according to scientific, translational or clinical value, relevance to APKASS 2026 Korea & ICKAS 2026, conclusions
                    confirmed by objective results, objectivity of statements, originality of work and overall impression.</li>
                <li>Abstracts will be published in the congress abstract book only if the presenting author is registered with full payment by the deadline for the registration.</li>
            </ul>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Specific Guidelines for Submission</h4>
            </div>

            <div class="table-wrap">
                <table class="cst-table">
                    <caption class="hide">Important Dates</caption>
                    <colgroup>
                        <col style="width: 50%;">
                        <col>
                    </colgroup>
                    <tbody>
                    <tr>
                        <th scope="row">Language</th>
                        <td class="text-left">English Only</td>
                    </tr>
                    <tr>
                        <th scope="row">Presentation Type</th>
                        <td class="text-left">
							<ul class="list-type list-type-dot">
								<li>Oral Presentation</li>
								<li>E-Poster</li>
								<li>Either Oral Presentation or E-Poster</li>
							</ul>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Title</th>
                        <td class="text-left">Only the first letter of the title should start with a capital letter, except for proper nouns.</td>
                    </tr>
                    <tr>
                        <th scope="row">Format</th>
                        <td class="text-left">
                            Original Research <br>
                            Purpose / Methods / Results / Conclusion
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Length</th>
                        <td class="text-left">
                            Title: minimum 25 / maximum 250 characters <br>
                            Body: Up to 500 words
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            Supplement Files <br>
                            (Figure & Table)
                        </th>
                        <td class="text-left">Up to 3 files</td>
                    </tr>
                    <tr>
                        <th scope="row">Keywords</th>
                        <td class="text-left">Up to 5 Keywords</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Notice of Acceptance</h4>
            </div>
            <ul class="list-type list-type-dot">
                <li>The presenting author and corresponding author will be notified via the e-mail address provided during submission regarding whether their abstract has
                    been accepted. </li>
                <li>The notification will include the presentation type and instructions on how to submit the presentation materials.</li>
            </ul>

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Conflict of Interest Disclosure</h4>
            </div>
            <ul class="list-type list-type-dot">
                <li>A conflict of interest occurs when an individual’s objectivity may be potentially compromised by a desire for financial gain, prominence, professional advancement, or a successful outcome. </li>
				<li>The APKASS 2026 Korea & ICKAS 2026 Organizing Committee strives to ensure that all content associated with the meeting is as balanced, objective, and evidence-based as possible. </li>
				<li>Since it can be difficult to distinguish between an actual conflict of interest and a perceived conflict of interest, authors are required to disclose any and all potential conflicts of interest.</li>
				<li>If there are any conflicts of interest, please disclose them at the time of abstract submission.</li>
            </ul>
            <!-- <div class="btn-wrap mt-10 text-right">
                <a href="#n" target="_blank" class="btn btn-type1 color-type3">Download COI Form</a>
            </div>
 -->
            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Withdrawal of Abstracts</h4>
            </div>
            <ul class="list-type list-type-dot">
                <li><strong class="underline">You can withdraw your abstract in ‘My Page’ before the abstract submission deadline. </strong></li>
				<li>If you would like to withdraw an abstract after the abstract submission deadline, please email the Secretariat(<a href="mailto:abstract@apkass2026korea.org" class="text-skyblue">abstract@apkass2026korea.org</a>).</li>
				<li>All abstract presenters with accepted abstracts are required to complete the registration and pay the applicable registration fee by the specified deadline.</li>
				<li>Failure to adhere to this requirement will result in the automatic withdrawal of their abstract.</li>
				<li>The designated date for registration completion will be announced in the acceptance notice.</li>         
            </ul>
			<div class="btn-wrap">
                    <a href="{{ route('abstract.regist',['step'=>1]) }}" class="btn btn-type1 color-type2">Abstract Submission</a>
                </div>

        </div>
    </article>
@endsection

@section('addScript')

@endsection
