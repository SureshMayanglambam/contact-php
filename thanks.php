<?php
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body class="design">
    
    <main class="lowerPage inquiry">
        <section class="inquiry-sec01">
            <div class="container">
                <div class="inquiry-sec01__inner">
                    <h2 class="ttl ttl--blue ttl--center">
                        お問い合わせ
                    </h2>
                    <ul class="form-steps">
                        <li class="form-steps__list">
                            <span class="form-steps__listSpan text--bold">内容の入力</span>
                        </li>
                        <li class="form-steps__list">
                            <span class="form-steps__listSpan text--bold">内容の確認</span>
                        </li>
                        <li class="form-steps__list active">
                            <span class="form-steps__listSpan text--bold">送信完了</span>
                        </li>
                    </ul>
                    <div class="text-area">
                        <p class="text text--center">
                            <span class="text text--large text--bold text--blue">お問い合わせフォームの送信を完了致しました。</span><br>
                            <br>
                            お問い合わせありがとうございます。<br>
                            担当者より折り返しご連絡いたします。3営業日が経過しても連絡がない場合には、<br>
                            恐れ入りますが、再度お問い合わせください。<br>
                            <br>
                            当社の営業時間：平日9:30～18:00（土日祝日および年末年始は休業）<br>
                            ※弊社へのセールスメールにつきましては、ご返信致しかねます。ご了承ください。
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
  <script src="./assets/js/jquery-3.7.1.min.js"></script>
</body>
</html>
