<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Index</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        /* =====================================================
           LIGHT THEME
        ===================================================== */

        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #212529;
            --border: #dee2e6;
            --hover: #f1f7ff;
            --input-bg: #ffffff;
            --input-text: #212529;
            --input-border: #ced4da;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }


        /* =====================================================
           DARK THEME
        ===================================================== */

        [data-theme="dark"] {
            --bg: #121212;
            --card: #1e1e1e;
            --text: #f5f5f5;
            --border: #3d3d3d;
            --hover: #292929;
            --input-bg: #2a2a2a;
            --input-text: #ffffff;
            --input-border: #555555;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }


        /* =====================================================
           BODY
        ===================================================== */

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            transition: background 0.25s ease, color 0.25s ease;
        }


        /* =====================================================
           CONTAINER
        ===================================================== */

        .container {
            max-width: 1500px;
        }


        /* =====================================================
           CARD
        ===================================================== */

        .card {
            background: var(--card) !important;
            border: none;
            border-radius: 15px;
            box-shadow: var(--shadow);
            color: var(--text);
            overflow: hidden;
        }


        /* =====================================================
           CARD BODY
        ===================================================== */

        .card-body {
            background: var(--card);
            color: var(--text);
        }


        /* =====================================================
           SEARCH
        ===================================================== */

        #search {
            background-color: var(--input-bg) !important;
            color: var(--input-text) !important;
            border: 1px solid var(--input-border) !important;
        }

        #search::placeholder {
            color: #888;
        }

        #search:focus {
            background-color: var(--input-bg) !important;
            color: var(--input-text) !important;
        }


        /* =====================================================
           TABLE
        ===================================================== */

        .table {
            --bs-table-bg: transparent !important;
            --bs-table-color: var(--text) !important;

            background: transparent !important;
            color: var(--text) !important;
        }


        .table tbody tr {
            background: transparent !important;
            color: var(--text) !important;
            transition: background 0.2s ease;
        }


        .table tbody td {
            background: transparent !important;
            color: var(--text) !important;
            border-color: var(--border) !important;
        }


        /* =====================================================
           TABLE HOVER
        ===================================================== */

        .table-hover > tbody > tr:hover > * {
            background-color: var(--hover) !important;
            color: var(--text) !important;
        }


        /* =====================================================
           TABLE HEADER
        ===================================================== */

        .table thead th {
            background: #212529 !important;
            color: #ffffff !important;
            border-color: #343a40 !important;
        }


        /* =====================================================
           LINKS
        ===================================================== */

        a {
            color: #0d6efd;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }


        /* =====================================================
           DARK MODE LINKS
        ===================================================== */

        [data-theme="dark"] a {
            color: #66b3ff;
        }


        /* =====================================================
           THEME BUTTON
        ===================================================== */

        #themeToggle {
            width: 42px;
            height: 38px;

            padding: 0;

            border: none;
            border-radius: 8px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;

            cursor: pointer;

            background: #ffffff;
            color: #212529;

            transition: all 0.2s ease;
        }


        #themeToggle:hover {
            transform: scale(1.08);
        }


        [data-theme="dark"] #themeToggle {
            background: #2b2b2b;
            color: #ffffff;
        }


        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 576px) {

            .container {
                padding-left: 10px;
                padding-right: 10px;
            }

            .card-header h3 {
                font-size: 18px;
            }

            .badge {
                font-size: 12px;
            }

        }

    </style>

</head>


<body>

<div class="container py-4">

    <div class="card">


        <!-- =================================================
             HEADER
        ================================================= -->

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="mb-0">
                    📁 Project Directory
                </h3>


                <div class="d-flex align-items-center gap-2">

                    <span
                        class="badge bg-light text-dark"
                        id="totalFiles"
                    >
                        Loading...
                    </span>


                    <button
                        type="button"
                        id="themeToggle"
                        title="Switch to dark mode"
                    >
                        🌙
                    </button>

                </div>

            </div>

        </div>


        <!-- =================================================
             BODY
        ================================================= -->

        <div class="card-body">

            <input
                type="text"
                id="search"
                class="form-control mb-3"
                placeholder="Search file or folder..."
                autocomplete="off"
            >


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th width="70">
                                #
                            </th>

                            <th>
                                Project / Folder
                            </th>

                        </tr>

                    </thead>


                    <tbody id="tableBody">

                    <?php

                    $files = [];


                    if ($handle = opendir(".")) {

                        while (($entry = readdir($handle)) !== false) {

                            if (
                                $entry != "." &&
                                $entry != ".."
                            ) {
                                $files[] = $entry;
                            }

                        }

                        closedir($handle);

                    }


                    sort(
                        $files,
                        SORT_NATURAL | SORT_FLAG_CASE
                    );


                    $count = 1;


                    $exclude_files = [

                        '.DS_Store',
                        '.gitignore',
                        'bottom.php',
                        'connection.php',
                        'delta-all-chart',
                        'dockerfile',
                        'easybuzz.php',
                        'eng.php',
                        'html.php',
                        'interview-call.php',
                        'mern-project-roadmap.php',
                        'old',
                        'pending.php',
                        'practice',
                        'practice.php',
                        'ReactNative.php',
                        'REACT == PROCESS.md'

                    ];


                    foreach ($files as $entry) {

                        if (
                            in_array(
                                $entry,
                                $exclude_files
                            )
                        ) {
                            continue;
                        }


                        $icon = is_dir($entry)
                            ? "📁"
                            : "📄";


                        $safeEntry = htmlspecialchars(
                            $entry,
                            ENT_QUOTES,
                            'UTF-8'
                        );


                        echo "

                        <tr>

                            <td>
                                {$count}.
                            </td>

                            <td>

                                {$icon}

                                <a
                                    href='{$safeEntry}'
                                    class='fw-semibold'
                                >
                                    {$safeEntry}
                                </a>

                            </td>

                        </tr>

                        ";


                        $count++;

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script>

    /* =====================================================
       ELEMENTS
    ===================================================== */

    const search =
        document.getElementById("search");

    const totalFiles =
        document.getElementById("totalFiles");

    const themeToggle =
        document.getElementById("themeToggle");


    /* =====================================================
       SEARCH
    ===================================================== */

    search.addEventListener("input", function () {

        const value =
            this.value.toLowerCase().trim();


        const rows =
            document.querySelectorAll(
                "#tableBody tr"
            );


        let visible = 0;


        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();


            if (text.includes(value)) {

                row.style.display = "";

                visible++;

            } else {

                row.style.display = "none";

            }

        });


        totalFiles.innerHTML =
            visible + " Items";

    });


    /* =====================================================
       UPDATE ITEM COUNT
    ===================================================== */

    function updateTotal() {

        const rows =
            document.querySelectorAll(
                "#tableBody tr"
            );


        totalFiles.innerHTML =
            rows.length + " Items";

    }


    updateTotal();


    /* =====================================================
       APPLY THEME
    ===================================================== */

    function applyTheme(theme) {

        document.documentElement.setAttribute(
            "data-theme",
            theme
        );


        if (theme === "dark") {

            themeToggle.innerHTML = "☀️";

            themeToggle.title =
                "Switch to light mode";

        } else {

            themeToggle.innerHTML = "🌙";

            themeToggle.title =
                "Switch to dark mode";

        }

    }


    /* =====================================================
       LOAD SAVED THEME
    ===================================================== */

    const savedTheme =
        localStorage.getItem(
            "project-directory-theme"
        );


    if (savedTheme === "dark") {

        applyTheme("dark");

    } else {

        applyTheme("light");

    }


    /* =====================================================
       TOGGLE DARK / LIGHT
    ===================================================== */

    themeToggle.addEventListener(
        "click",
        function () {

            const currentTheme =
                document.documentElement.getAttribute(
                    "data-theme"
                );


            if (currentTheme === "dark") {

                applyTheme("light");

                localStorage.setItem(
                    "project-directory-theme",
                    "light"
                );

            } else {

                applyTheme("dark");

                localStorage.setItem(
                    "project-directory-theme",
                    "dark"
                );

            }

        }
    );

</script>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>