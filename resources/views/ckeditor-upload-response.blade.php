<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>
    <script type="text/javascript">
        (function () {
            var url = '{{ str_replace("'", "\\'", $url) }}';
            var message = '{{ str_replace("'", "\\'", $message) }}';
            var funcNum = {{ $funcNum }};

            // Panggil callback CKEditor 4
            if (window.parent && window.parent.CKEDITOR && window.parent.CKEDITOR.tools && window.parent.CKEDITOR.tools.callFunction) {
                window.parent.CKEDITOR.tools.callFunction(funcNum, url, message);
            } else {
                console.error('CKEditor callback tidak tersedia');
                if (message) {
                    alert('Error: ' + message);
                }
            }
        })();
    </script>
</body>

</html>