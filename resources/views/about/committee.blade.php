@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

			<div class="page-tit-wrap">
				<h3 class="page-tit">Committee</h3>
			</div>

            <div class="sub-tit-wrap mt-0">
                <h4 class="sub-tit">President of APKASS </h4>
            </div>
            <div class="table-wrap">
                <table class="cst-table">
                    <caption class="hide">Committee</caption>
                    <colgroup>
                        <col>
                    </colgroup>
                    <thead>
                    <!-- <tr>
                        <th>President of APKASS</th>
                    </tr> -->
                    </thead>
                    <tbody>
                    <tr>
                        <th>Kyoung Ho Yoon</th>
						<td class="text-left">Kyung Hee University</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            
			<div class="sub-tit-wrap">
                <h4 class="sub-tit">Organizing Committee of APKASS 2026 Korea & ICKAS 2026</h4>
            </div>
            <div class="table-wrap scroll-x touch-help">
                <table class="cst-table committee-table">
                    <caption class="hide">Committee</caption>
                    <colgroup>
                        <col style="width: 20%;">
                        <col style="width: 15%;">
                        <col style="width: 10%;">
                        <col style="width: 30%;">
                        <col>
                    </colgroup>
                    <thead>
                    <!-- <tr>
                        <th colspan="5">Organizing Committee of APKASS 2026 Korea &amp; ICKAS 2026</th>
                    </tr> -->
                    </thead>
                    <tbody>
                        <tr>
                            <th colspan="3" class="bg-type1">Congress Chairman</th>
                            <td class="text-left">Joo Han Oh</td>
                            <td class="text-left">Seoul National University</td>
                        </tr>
                        <tr>
                            <th colspan="3" rowspan="4" class="bg-type2">Advisory Committee</th>
                            <td class="text-left">Jin Goo Kim</td>
                            <td class="text-left">Myongji Hospital</td>
                        </tr>
                        <tr>
                            <td class="text-left">Jin-Young Park</td>
                            <td class="text-left">NEON Orthopaedic Clinic</td>
                        </tr>
                        <tr>
                            <td class="text-left">Myung Chul Lee</td>
                            <td class="text-left">SNU Seoul Hospital</td>
                        </tr>
                        <tr>
                            <td class="text-left">Yong Girl Rhee</td>
                            <td class="text-left">Myongji Hospital</td>
                        </tr>
                        <tr>
                            <th colspan="3" rowspan="2" class="bg-type1">Secretary-General</th>
                            <td class="text-left">Ki-Mo Jang</td>
                            <td class="text-left">Korea University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Seok Won Chung</td>
                            <td class="text-left">Konkuk University</td>
                        </tr>
                        <tr>
                            <th colspan="3" rowspan="2" class="bg-type2">Deputy Secretary-General</th>
                            <td class="text-left">Sang-Gyun Kim</td>
                            <td class="text-left">National Medical Center</td>
                        </tr>
                        <tr>
                            <td class="text-left">Seong Hun Kim</td>
                            <td class="text-left">NHIS ILSAN Hospital</td>
                        </tr>
                        <tr>
                            <th rowspan="48" class="bg-type1">Scientific Committee</th>
                            <th colspan="2" class="bg-type1">Chair</th>
                            <td class="text-left">Jong-Keun Seon</td>
                            <td class="text-left">Chonnam National University</td>
                        </tr>
                        <tr>
                            <th colspan="2" rowspan="2" class="bg-type1">Vice Chair</th>
                            <td class="text-left">Sae hoon Kim</td>
                            <td class="text-left">Seoul National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sang Hak Lee</td>
                            <td class="text-left">Kyung Hee University</td>
                        </tr>
                        <tr>
                            <th colspan="2" rowspan="2" class="bg-type1">Secretary</th>
                            <td class="text-left">Sung Min Rhee</td>
                            <td class="text-left">Kyung Hee University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Jun-Ho Kim</td>
                            <td class="text-left">Hallym University</td>
                        </tr>
                        <tr>
                            <th rowspan="9" class="bg-type1">Knee Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Sung-Hwan Kim</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <th rowspan="8" class="bg-type1">Member</th>
                            <td class="text-left">Gi Beom Kim</td>
                            <td class="text-left">Yeungnam University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Dong Jin Ryu</td>
                            <td class="text-left">Inha University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Ki-Bong Park</td>
                            <td class="text-left">University of Ulsan</td>
                        </tr>
                        <tr>
                            <td class="text-left">Doyoung Park</td>
                            <td class="text-left">Ajou University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Yong-beom Park</td>
                            <td class="text-left">Chung-Ang University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sung-Sahn Lee</td>
                            <td class="text-left">Inje University </td>
                        </tr>
                        <tr>
                            <td class="text-left">Sang Woo Jeon</td>
                            <td class="text-left">Ewha Womans University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Kwang Ho Chung</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <th rowspan="12" class="bg-type1">Shoulder and Elbow Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Jong Pil Yoon</td>
                            <td class="text-left">Kyungpook National University</td>
                        </tr>
                        <tr>
                            <th rowspan="11" class="bg-type1">Member</th>
                            <td class="text-left">Youngbok Kim</td>
                            <td class="text-left">Barungil Hospital</td>
                        </tr>
                        <tr>
                            <td class="text-left">Yong Tae Kim</td>
                            <td class="text-left">Hallym University</td>
                        </tr>
                        <tr>
                            <td class="text-left">JungHan Kim</td>
                            <td class="text-left">Inje University </td>
                        </tr>
                        <tr>
                            <td class="text-left">Hyojune Kim</td>
                            <td class="text-left">Chung-Ang University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sung Il Wang</td>
                            <td class="text-left">Jeonbuk National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">JI YOUNG Yoon </td>
                            <td class="text-left">National Police Hospital</td>
                        </tr>
                        <tr>
                            <td class="text-left">Tae-Hwan Yoon</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sung-Min Rhee</td>
                            <td class="text-left">Kyung Hee University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Woo-Yong Lee</td>
                            <td class="text-left">Chungnam National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Young Dae Jeon</td>
                            <td class="text-left">University of Ulsan</td>
                        </tr>
                        <tr>
                            <td class="text-left">Ho-Seung Jeong</td>
                            <td class="text-left">Chungbuk National University</td>
                        </tr>
                        <tr>
                            <th rowspan="6" class="bg-type1">Hand and Wrist Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Yun-Rak Choi</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <th rowspan="5" class="bg-type1">Member</th>
                            <td class="text-left">Ji-Sup Kim</td>
                            <td class="text-left">Ewha Womans University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Won-Taek Oh</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Jung Il Lee</td>
                            <td class="text-left">Korea University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Hyun Il Lee</td>
                            <td class="text-left">Inje University </td>
                        </tr>
                        <tr>
                            <td class="text-left">Soo-min Cha</td>
                            <td class="text-left">Chungnam National University</td>
                        </tr>
                        <tr>
                            <th rowspan="7" class="bg-type1">Foot and Ankle Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Young Koo Lee</td>
                            <td class="text-left">Soon Chun Hyang University</td>
                        </tr>
                        <tr>
                            <th rowspan="6" class="bg-type1">Member</th>
                            <td class="text-left">Woo Jong Kim</td>
                            <td class="text-left">Soon Chun Hyang Cheonan University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Kwang Hwan Park</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Chul Hyun Park</td>
                            <td class="text-left">Yeungnam University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Gun-Woo Lee</td>
                            <td class="text-left">Chonnam National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sung Hyun Lee</td>
                            <td class="text-left">CHA University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Gi Won Choi</td>
                            <td class="text-left">Korea University</td>
                        </tr>
                        <tr>
                            <th rowspan="5" class="bg-type1">Hip Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Jung-Mo Hwang</td>
                            <td class="text-left">Chungnam National University</td>
                        </tr>
                        <tr>
                            <th rowspan="4" class="bg-type1">Member</th>
                            <td class="text-left">Kyungsoon Park</td>
                            <td class="text-left">Chonnam National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Suk-kyoon Song</td>
                            <td class="text-left">Daegu Catholic University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Sun Jung Yoon</td>
                            <td class="text-left">Jeonbuk National University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Suenghwan Jo</td>
                            <td class="text-left">Chosun University</td>
                        </tr>
                        <tr>
                            <th rowspan="4" class="bg-type1">Spine Subcommittee</th>
                            <th class="bg-type1">Chair</th>
                            <td class="text-left">Sang-Min Park</td>
                            <td class="text-left">Seoul National University</td>
                        </tr>
                        <tr>
                            <th rowspan="3" class="bg-type1">Member</th>
                            <td class="text-left">Ji-Won Kwon</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Hyun-Jin Park</td>
                            <td class="text-left">Hallym University</td>
                        </tr>
                        <tr>
                            <td class="text-left">Ho-Jin Lee</td>
                            <td class="text-left">Madi-son Orthopedics</td>
                        </tr>
                        <tr>
                            <th rowspan="6" class="bg-type2">Finance Committee</th>
                            <th colspan="2" class="bg-type2">Chair</th>
                            <td class="text-left">Jae Chul Yoo</td>
                            <td class="text-left">Sungkyunkwan University</td>
                        </tr>
                        <tr>
                            <th colspan="2" rowspan="2" class="bg-type2">Vice Chair</th>
                            <td class="text-left">Sahnghoon Lee</td>
                            <td class="text-left">SNU Seoul Hospital</td>
                        </tr>
                        <tr>
                            <td class="text-left">Tae-Yon Rhie</td>
                            <td class="text-left">Nalgae Hospital</td>
                        </tr>
                        <tr>
                            <th colspan="2" class="bg-type2">Secretary</th>
                            <td class="text-left">Moon Jong Chang</td>
                            <td class="text-left">Seoul National University College of Medicine, SMG-SNU BORAMAE MEDICAL CENTER</td>
                        </tr>
                        <tr>
                            <th colspan="2" rowspan="2" class="bg-type2">Assistant Secretary </th>
                            <td class="text-left">Jae Hoo Lee</td>
                            <td class="text-left">Inje University </td>
                        </tr>
                        <tr>
                            <td class="text-left">Man Soo Kim</td>
                            <td class="text-left">Catholic Univesrity of Korea</td>
                        </tr>
                        <tr>
                            <th rowspan="3" class="bg-type1">International Affairs Committee</th>
                            <th colspan="2" class="bg-type1">Chair</th>
                            <td class="text-left">Joon Ho Wang</td>
                            <td class="text-left">Sungkyunkwan University</td>
                        </tr>
                        <tr>
                            <th colspan="2" class="bg-type1">Vice Chair</th>
                            <td class="text-left">Min Jung</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
						 <tr>
                            <th colspan="2" class="bg-type1">Secretary</th>
                            <td class="text-left">Dae Keun Suh</td>
                            <td class="text-left">Kyung Hee University Hospital</td>
                        </tr>
                        <tr>
                            <th rowspan="2" class="bg-type2">Public Relations Committee</th>
                            <th colspan="2" class="bg-type2">Chair</th>
                            <td class="text-left">Chong Bum Chang</td>
                            <td class="text-left">Seoul National University</td>
                        </tr>
                        <tr>
                            <th colspan="2" class="bg-type2">Vice Chair</th>
                            <td class="text-left">Won Chul Choi</td>
                            <td class="text-left">CHA University</td>
                        </tr>
                        <tr>
                            <th rowspan="2" class="bg-type1">Events &amp; Communications Committee</th>
                            <th colspan="2" class="bg-type1">Chair</th>
                            <td class="text-left">Seung Hwan Han</td>
                            <td class="text-left">Yonsei University</td>
                        </tr>
                        <tr>
                            <th colspan="2" class="bg-type1">Vice Chair</th>
                            <td class="text-left">Gi Won Choi</td>
                            <td class="text-left">Korea University</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </article>
@endsection

@section('addScript')

@endsection
