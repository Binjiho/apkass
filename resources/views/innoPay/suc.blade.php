<!doctype html>
<html lang="en">
<head>
    <title>{{ env('APP_NAME') }}</title>
    <link rel="icon" href="/assets/image/favicon.ico">

    <!-- 사이트 script -->
    <script type="text/javascript">
        window.onload = function() {
            const payType = "{{ $payType }}";
            const priceUnit = "{{ $priceUnit }}";
            const replaceUrl = "{{ $replaceUrl }}";

            console.log("PayType:", payType); // 디버깅용 로그

            if (payType === 'registration') {
                if(priceUnit == 'domestic'){
                    alert('APKASS 2026 Korea & ICKAS 2026 등록 신청이 완료되었습니다!');
                }else{
                    alert("Thank you for registering for APKASS 2026 Korea & ICKAS 2026!");
                }

                // 부모 창을 찾으면 이동시키고 닫지만, 없으면 팝업창 자체가 이동함
                if (window.opener && !window.opener.closed) {
                    window.opener.location.replace(replaceUrl);
                    window.close();
                } else {
                    // 부모 창이 없으면 현재 팝업창을 결과 페이지로 보냄
                    location.replace(replaceUrl);
                }
            } else {
                alert('잘못된 접근이거나 결제 타입이 지정되지 않았습니다.');
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                }
                window.close();
            }
        };
    </script>
</head>
<body>

</body>
</html>