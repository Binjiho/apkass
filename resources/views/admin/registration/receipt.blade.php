@extends('layouts.popup-layout')

@section('addStyle')
    <style>
        * {
            -webkit-print-color-adjust:exact;
        }
        html, body{
            -webkit-print-color-adjust:exact;
        }
        .font-pre,
        .font-pre *{
            font-family: 'Pretendard Variable',sans-serif;
        }
        .font-serif,
        .font-serif *{
            font-family: 'Noto Serif', serif;
        }
        .print-wrap{
            padding: 20px;
            margin: 0 auto;
        }
        .print-wrap .btn{
            min-width: 115px;
            padding: 12px 30px;
            font-size: 1.8rem;
            font-weight: 500;
        }
        .print-contents{
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
            padding: 60px 30px;
            border: 4px solid #cccccc;
            background-repeat: no-repeat;
            background-position: center;
            background-image: url('/assets/image/sub/bg_receipt.png');
        }
        .print-tit{
            font-size: 4.8rem;
            font-weight: 700;
            line-height: 1;
            word-spacing: 30px;
            text-align: center;
        }
        .price{
            margin-top: 40px;
            font-size: 2.4rem;
            line-height: 1.5;
            text-align: center;
        }
        .price + p{
            margin-top: 50px;
            font-size: 1.8rem;
            line-height: 1.6;
            text-align: center;
        }
        .date{
            margin-top: 70px;
            font-size: 1.6rem;
            text-align: center;
        }
        .sign{
            margin-top: 25px;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 0.1em;
            text-align: center;
        }

        @page{
            size: A4;
            margin: 0;
        }
        @media print{
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            html, body{
                width: 210mm;
                height: 297mm;
            }
            .btn-wrap{
                display: none;
            }
        }
    </style>
@endsection

@section('contents')
    <div class="print-wrap">
        <table style="width:650px;max-width:650px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
            <tbody>
            <tr>
                <td style="border-bottom: 1px solid #ddd;padding: 0;text-align: center;text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 26px;color: #050505;">
                    <img src="https://apkass2026korea.org/assets/image/mail/mail_header.png" alt="" style="display: inline-block;border:0 none;vertical-align: top;" />
                </td>
            </tr>
            <tr>
                <td style="padding: 0 0 40px;font-size: 16px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;box-sizing:border-box;">
                    <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                        <tbody>
                        <tr>
                            <th scope="col" style="padding:20px 30px; background-color:#e6efff; color:#144393; text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 26px;font-weight: 400;line-height: 1.5; letter-spacing: 0.02em;">
                                <strong style="font-weight: 700;">RECEIPT</strong>
                            </th>
                        </tr>
                        <tr>
                            <td scope="col" style="padding:30px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                                Thank you for registering for APKASS 2026 Korea & ICKAS 2026.
                                <br><br>
                                We are pleased to inform you that your registration has been successfully processed along with the appropriate payment.<br>
                                Please find below the confirmation of your registration details :
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 0 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                                <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                                    <tbody>
                                    <tr>
                                        <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                            Personal Information
                                        </th>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Date of Registration
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->created_at ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Date of Issue
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ substr($reg->payment_at,0,10) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Registration Number
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->reg_num ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Name
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Affiliation
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->user->affi ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                            Registration Category
                                        </th>
                                    </tr>

                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Registration Period
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $registrationConfig['round'][$reg->round] ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Registration Category
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getCategoryText() ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                            Optional Programs
                                        </th>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Golf Competition
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getGolfYnText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Welcome Reception
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getReceptionYnText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Gala Dinner
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getDinnerYnText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                            Accompanying Person
                                        </th>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Registration of Accompanying Person
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getRegistrationAccompanyText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Golf Competition
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getGolfAccompanyText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Welcome Reception
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getReceptionAccompanyText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Gala Dinner
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $reg->getDinnerAccompanyText(true) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Payment Method
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $registrationConfig['payment_method'][$reg->payment_method] ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Total Paid
                                        </th>
                                        <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                            {{ $registrationConfig['price_unit'][$price_unit] }} {{ number_format($reg->tot_price) ?? '' }}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td scope="col" style="padding:30px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;text-align: center;line-height: 1.7;">
                                {{ $reg->payment_at ? \Carbon\Carbon::parse($reg->payment_at)->format('Y.m.d') : '' }}
                            </td>
                        </tr>
                        <tr>
                            <td scope="col" style="padding:30px 30px 0; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 29px;font-weight: 700;text-align: center;line-height: 1.7;">
                                APKASS 2026 Korea & ICKAS 2026
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="background-color: #1E242E; color:#fff; padding:15px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: center;line-height: 1.7;">
                    Copyright ⓒ APKASS 2026 & ICKAS 2026 Secretariat.  All Rights Reserved.
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="btn-wrap text-center">
        <a href="#n" class="btn btn-type1 color-type4" onclick="self.close();">닫기</a>
        <button type="button" class="btn btn-type1 color-type1" onclick="goPrint();">인쇄</button>
    </div>
@endsection

@section('addScript')
    <script>
        function goPrint() {
            window.print();
        }
    </script>
@endsection