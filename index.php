<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <!-- Basic Meta -->
    <title>ابزار رایگان کلمات کلیدی گوگل | Keyword Tool</title>
    <meta name="description" content="ابزار رایگان برای پیدا کردن پیشنهادات گوگل با کلمات کلیدی شما. نمایش دسته‌بندی، لودینگ لحظه‌ای، دانلود CSV و کپی به کیبورد.">
    <meta name="keywords" content="کلمات کلیدی، گوگل، ابزار کیورد، پیشنهادات گوگل، SEO، Keyword Tool">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Your Name">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="ابزار رایگان کلمات کلیدی گوگل | Keyword Tool">
    <meta property="og:description" content="ابزار رایگان برای پیدا کردن پیشنهادات گوگل با کلمات کلیدی شما.">
    <meta property="og:url" content="https://clarotm.ir/keyword-tool/">
    <meta property="og:image" content="https://clarotm.ir/keyword-tool/logo.png">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="ابزار رایگان کلمات کلیدی گوگل | Keyword Tool">
    <meta name="twitter:description" content="ابزار رایگان برای پیدا کردن پیشنهادات گوگل با کلمات کلیدی شما.">
    <meta name="twitter:image" content="https://clarotm.ir/keyword-tool/logo.png">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebApplication",
            "name": "ابزار رایگان کلمات کلیدی گوگل",
            "url": "https://clarotm.ir/keyword-tool/",
            "applicationCategory": "Keyword Tool",
            "operatingSystem": "Web",
            "description": "ابزار رایگان برای پیدا کردن پیشنهادات گوگل با کلمات کلیدی شما. نمایش دسته‌بندی، لودینگ لحظه‌ای، دانلود CSV و کپی به کیبورد.",
            "author": {
                "@type": "Person",
                "name": "Amirreza Heydari"
            }
        }
    </script>

    <meta name="description" content="ابزار رایگان گوگل کیورد تولز برای پیدا کردن پیشنهادات مرتبط با کلمه کلیدی شما.">
    <link href="https://cdn.clarotm.ir/bootstrap/bootstrap-5.0.2/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.clarotm.ir/fonts/vazirmatn/font.css" rel="stylesheet">
    <script src="https://cdn.clarotm.ir/jquery/jquery_3.7.0_jquery.min.js"></script>

    <style>
        *:not(i) {
            font-family: vazirmatn !important;
        }

        #loader {
            display: none;
        }

        .badge {
            font-size: 0.9rem;
            margin: 2px;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <h1 class="card-title mb-4 text-center text-primary">🔎 ابزار کلمات کلیدی گوگل</h1>

                <!-- فرم ورودی -->
                <div class="input-group mb-3">
                    <input type="text" id="keyword" class="form-control form-control-lg" placeholder="کلمه کلیدی را وارد کنید...">
                    <button id="searchBtn" class="btn btn-primary btn-lg">جستجو</button>
                </div>

                <!-- لودینگ -->
                <div id="loader" class="text-center my-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p id="count" class="mt-2">در حال دریافت اطلاعات از سرور ها...</p>
                </div>

                <!-- دکمه‌ها -->
                <div class="d-grid gap-2 mb-3">
                    <button id="downloadCSV" class="btn btn-success btn-lg" style="display:none;">📥 دانلود CSV</button>
                    <button id="copyClipboard" class="btn btn-warning btn-lg" style="display:none;">📋 کپی به کیبورد</button>
                </div>

                <hr>
                <div id="results"></div>
            </div>
        </div>
    </div>

    <script>
        // دسته بندی پیشنهادها
        function categorizeSuggestions(keyword, suggestions) {
            let categories = {
                "با کلمه کلیدی شروع شده": [],
                "با کلمه کلیدی تموم شده": [],
                "کلمه کلیدی در تیتر هست": [],
                "تیترهای کوتاه": [],
                "تیترهای طولانی": []
            };
            let lower_kw = keyword.toLowerCase();
            suggestions.forEach(s => {
                let s_lower = s.toLowerCase();
                let wordCount = s.split(/\s+/).length;
                if (s_lower.startsWith(lower_kw)) categories["با کلمه کلیدی شروع شده"].push(s);
                if (s_lower.endsWith(lower_kw)) categories["با کلمه کلیدی تموم شده"].push(s);
                if (s_lower.includes(lower_kw)) categories["کلمه کلیدی در تیتر هست"].push(s);
                if (wordCount <= 3) categories["تیترهای کوتاه"].push(s);
                else categories["تیترهای طولانی"].push(s);
            });
            // حذف تکراری
            for (let key in categories) {
                categories[key] = Array.from(new Set(categories[key]));
            }
            return categories;
        }

        // نمایش نتایج
        function displayResults(categories) {
            $("#results").empty();
            let totalCount = 0;
            for (let category in categories) {
                if (categories[category].length === 0) continue;
                totalCount += categories[category].length;
                let card = `<div class="card mb-3 border-0 shadow-sm rounded-3">
                        <div class="card-header bg-primary text-white fw-bold">${category} (${categories[category].length})</div>
                        <div class="card-body">`;
                categories[category].forEach(item => {
                    card += `<span class="badge bg-light text-dark mb-1 me-1">${item}</span>`;
                });
                card += "</div></div>";
                $("#results").append(card);
            }
            $("#count").text(totalCount + " پیشنهاد دریافت شد.");
        }

        // دانلود CSV
        function downloadCSV(categories) {
            let csvContent = "دسته,پیشنهاد\n";
            for (let category in categories) {
                categories[category].forEach(item => {
                    csvContent += `"${category}","${item}"\n`;
                });
            }
            let blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            let url = URL.createObjectURL(blob);
            let a = document.createElement("a");
            a.href = url;
            a.download = "suggestions.csv";
            a.click();
            URL.revokeObjectURL(url);
        }

        // کپی به کیبورد
        function copyToClipboard(categories) {
            let text = "";
            for (let cat in categories) {
                categories[cat].forEach(item => {
                    text += item + "\n";
                });
            }
            navigator.clipboard.writeText(text)
                .then(() => alert("لیست کلمات کلیدی کپی شد!"))
                .catch(() => alert("خطا در کپی"));
        }

        // دکمه جستجو
        $("#searchBtn").click(async function() {
            let keyword = $("#keyword").val().trim();
            if (keyword === "") {
                alert("لطفاً کلمه کلیدی وارد کنید");
                return;
            }

            $("#results").empty();
            $("#loader").show();
            $("#count").text("در حال دریافت اطلاعات...");
            $("#downloadCSV,#copyClipboard").hide();

            let allSuggestions = [];

            // پیشنهادات اصلی از proxy.php
            try {
                let res = await fetch(`proxy.php?q=${encodeURIComponent(keyword)}`);
                let data = await res.json();
                if (Array.isArray(data[1])) allSuggestions = allSuggestions.concat(data[1]);
            } catch (e) {
                console.log(e);
            }

            // حروف برای پیشوند و پسوند
            let letters = "abcdefghijklmnopqrstuvwxyzابپتجدسشفکلمنوهی".split("");
            for (let ch of letters) {
                try {
                    let pre = await fetch(`proxy.php?q=${encodeURIComponent(ch+" "+keyword)}`).then(r => r.json());
                    let suf = await fetch(`proxy.php?q=${encodeURIComponent(keyword+" "+ch)}`).then(r => r.json());
                    if (Array.isArray(pre[1])) allSuggestions = allSuggestions.concat(pre[1]);
                    if (Array.isArray(suf[1])) allSuggestions = allSuggestions.concat(suf[1]);
                } catch (e) {
                    console.log(e);
                }
            }

            allSuggestions = Array.from(new Set(allSuggestions));
            let categories = categorizeSuggestions(keyword, allSuggestions);

            displayResults(categories);
            $("#loader").hide();
            $("#downloadCSV,#copyClipboard").show();

            $("#downloadCSV").off("click").on("click", () => downloadCSV(categories));
            $("#copyClipboard").off("click").on("click", () => copyToClipboard(categories));
        });
    </script>

</body>

</html>