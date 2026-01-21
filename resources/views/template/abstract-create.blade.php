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
        <td style="padding: 0 0 90px;font-size: 16px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;box-sizing:border-box;">
            <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                <tbody>
                <tr>
                    <th scope="col" style="padding:30px; background-color:#efefef; text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 26px;font-weight: 400;line-height: 1.5;">
                        <strong style="font-weight: 700;">Abstract Submission Has Been Completed</strong>
                    </th>
                </tr>
                <tr>
                    <td scope="col" style="padding:30px; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                        Dear {{ $abs->presenter->first_name ?? '' }} {{ $abs->presenter->last_name ?? '' }},<br><br>
                        Thank you for your online abstract submission to APKASS 2026 Korea & ICKAS 2026.<br>
                        We are pleased to inform you that your abstract has been successfully submitted as follows.
                        <br><br>
                        Abstract Information
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.5">
                        <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                            <tbody>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *Submission Number
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $abs->reg_num ?? '' }}
                                </td>
                            </tr>
							<tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *Abstract Title
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {!! $abs->title ?? '' !!}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *Presenter
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $abs->presenter->first_name ?? '' }} {{ $abs->presenter->last_name ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *Corresponding Author
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    @php
                                    $corresponders = $abs->corresponders;
                                    $co_name = array();
                                    foreach($corresponders as $co){
                                        $co_name[] = $co['first_name'].' '.$co['last_name'];
                                    }
                                    @endphp
                                    {{ implode(', ', $co_name) }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *Presentation Type
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $abstractConfig['type'][$abs->type] ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *1st Topic
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $abstractConfig['topic'][$abs->topic] ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="width: 180px;padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    *2nd Topic
                                </th>
                                <td style="width: 470px;padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;color: #444444;line-height: 1.3">
                                    {{ $abstractConfig['subtopic'][$abs->subtopic] ?? '' }}
                                </td>
                            </tr>
                            
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td scope="col" style="padding:30px 30px 0; font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', 'Arial', sans-serif;font-size: 16px;font-weight: 400;text-align: left;line-height: 1.7;">
                        You may modify your abstract before the submission deadline at the “My Page” of the APKASS 2026 Korea & ICKAS 2026 website after logging in.<br>
                        If you have any questions regarding the abstract submission, please contact the secretariat.<br><br>
                        We look forward to meeting you in Incheon, Korea.<br><br>
                        Warmest Regards,<br><br>
                        <strong style="font-weight: 700;">APKASS 2026 Korea & ICKAS 2026 Secretariat</strong>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <img src="{{ env('APP_URL') }}/assets/image/mail/mail_footer_abs.png" alt="" style="display: inline-block;border:0 none;vertical-align: top;">
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>