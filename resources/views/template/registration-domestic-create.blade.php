<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>APKASS 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
</head>
<body style="margin: 0;padding: 0;">
<table style="width:650px;max-width:650px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
    <tbody>
    <tr>
        <td style="border-bottom: 1px solid #ddd;padding: 0;text-align: center;text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 26px;color: #050505;">
            <img src="{{ env('APP_URL') }}/assets/image/mail/mail_header.png" alt="" style="display: inline-block;border:0 none;vertical-align: top;" />
        </td>
    </tr>
    <tr>
        <td style="padding: 0 0 60px;font-size: 16px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;box-sizing:border-box;">
            <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                <tbody>
                <tr>
                    <th scope="col" style="padding:30px; background-color:#efefef; text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 26px;font-weight: 400;line-height: 1.5;">
                        <strong style="font-weight: 700;">Confirmation of Registration without Payment</strong>
                    </th>
                </tr>
                <tr>
                    <td scope="col" style="padding:30px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                        Dear {{ $userConfig['title'][$reg->user->title ?? ''] ?? '' }} {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
                        <br><br>
                        Thank your for your registration for the APKASS 2026 Korea & ICKAS 2026. <br>
                        Please refer to the registration and payment information below
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                        <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                            <tbody>
                            <tr>
                                <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    등록자 정보
                                </th>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    Registration No.
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->reg_num ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    User ID (Email)
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->uid ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    Country
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $country_name ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    성명 (국문)
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->name_kr ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    성명 (영문)
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    소속 (국문)
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->sosok_kr ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    소속 (영문)
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->affi ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    의사면허번호
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->license_number ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    Cell Phone
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->user->mobile ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    특이식단
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $registrationConfig['special_diet'][$reg->special_diet] ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    등록비 정보
                                </th>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    등록구분
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->getCategoryText() ?? '' }}
                                </td>
                            </tr>
                            @if($reg->category == 'A')
                                <tr>
                                    <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        첨부파일
                                    </th>
                                    <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                        {{ $reg->filename1 ?? '' }}
                                    </td>
                                </tr>
                            @endif
                            @if($reg->category == 'C' || $reg->category == 'D' || $reg->category == 'E' || $reg->category == 'F' || $reg->category == 'G')
                                <tr>
                                    <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        첨부파일
                                    </th>
                                    <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                        {{ $reg->filename2 ?? '' }}
                                    </td>
                                </tr>
                            @endif

                            @if($reg->category == 'H' || $reg->category == 'I')
                                <tr>
                                    <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        첨부파일
                                    </th>
                                    <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                        {{ $reg->filename3 ?? '' }}
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    추가 프로그램 정보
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
                                    Accompanying Person 정보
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
                                    {{ $reg->getDinnerAccompanyText() ?? '' }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 20px 20px 0;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                        <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                            <tbody>
                            <tr>
                                <td scope="row" style="width: 100%;padding: 10px 15px;background-color: #fff;border: 1px solid #dddddd; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    Total Amount : {{ $registrationConfig['price_unit'][$reg->price_unit] }} {{ number_format($reg->tot_price) }}
                                </td>
                            </tr>
                            <tr>
                                <td scope="row" style="width: 100%;padding: 10px 15px;background-color: #fff;border: 1px solid #dddddd; border-top:0; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;color: #000000;line-height: 1.3;text-align: center;">
                                    {{ $reg->getCategoryText() ?? '' }} | {{ $reg->getGolfYnText() ?? '' }}<br>
                                    {{ $reg->getReceptionYnText() ?? '' }} | {{ $reg->getDinnerYnText() ?? '' }}<br>
                                    {{ $reg->getRegistrationAccompanyText() ?? '' }} | {{ $reg->getGolfAccompanyText() ?? '' }}<br>
                                    {{ $reg->getReceptionAccompanyText() ?? '' }} | {{ $reg->getDinnerAccompanyText() ?? '' }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td scope="col" style="padding:30px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                        Please proceed payment to complete the registration.
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                        <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                            <thead>
                            <tr>
                                <th colspan="3" scope="row" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    환불 정책 확인
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th rowspan="3" scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-bottom: 1px solid #dddddd;;border-right: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    환불 정책
                                </th>
                                <td colspan="2" style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    등록비 환불은 8월 10일까지 reg@apkass2026korea.org를 통해 신청이 가능하며, 이후 접수된 건에 대해서는 환불이 불가합니다.
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    2026년 8월 10일까지 환불 신청 시
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    전액환불
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    2026년 8월 11일 이후 환불 신청 시
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    환불불가
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 20px 20px 0;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                        <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                            <tbody>
                            <tr>
                                <th scope="row" colspan="2" style="width: 100%;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: center;">
                                    결제 방법 선택
                                </th>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;;border-right: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    결제 방법
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    Bank Transfer
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    송금인명
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->send_name ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    송금일
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $reg->send_date ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    은행명
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    하나은행
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    예금주
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    대한관절경학회
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 150px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    계좌번호
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    177-910024-44204
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td scope="col" style="padding:30px 30px 0; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                        * A remitter’s name MUST BE SAME as the registrant’s name. <br>
                        * I the remitter’s name is different from the name of the registrant, please send a copy of the transfer receipt to the APKASS 2026 Korea &
                        ICKAS 2026 Secretariat <a href="maito:reg@apkass2026korea.org">reg@apkass2026korea.org</a>.<br>
                        The registrant’s and remitter’s names should be stated in the email
                    </td>
                </tr>
                <tr>
                    <td style="padding-top: 50px;text-align: center;">
                        <a href="{{ env('APP_URL') }}" target="_blank"><img src="{{ env('APP_URL') }}/assets/image/mail/btn_main_home.jpg" alt="APKASS 2026 Website"></a>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <img src="{{ env('APP_URL') }}/assets/image/mail/mail_footer.png" alt="" style="display: inline-block;border:0 none;vertical-align: top;">
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>