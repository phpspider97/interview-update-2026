<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Programming Topics</title>


<!-- =====================================================
     GOOGLE FONTS
===================================================== -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
    rel="stylesheet"
>


<!-- =====================================================
     BOOTSTRAP
===================================================== -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<style>

/* =====================================================
   LIGHT THEME
===================================================== */

:root {

    --body-bg: #f5f7fb;

    --card-bg: #ffffff;

    --text-color: #343a40;

    --description-color: #495057;

    --muted-color: #6c757d;

    --border-color: #ececec;

    --search-bg: #ffffff;

    --search-text: #212529;

    --search-border: #dddddd;

    --row-hover:
        linear-gradient(
            90deg,
            #fff7e6,
            #ffe8b3
        );

    --number-color: #6c757d;

    --shadow:
        0 10px 30px rgba(0,0,0,0.08);

}


/* =====================================================
   DARK THEME
===================================================== */

[data-theme="dark"] {

    --body-bg: #121212;

    --card-bg: #1e1e1e;

    --text-color: #f5f5f5;

    --description-color: #d0d0d0;

    --muted-color: #adb5bd;

    --border-color: #3a3a3a;

    --search-bg: #292929;

    --search-text: #ffffff;

    --search-border: #4a4a4a;

    --row-hover:
        linear-gradient(
            90deg,
            #292929,
            #333333
        );

    --number-color: #adb5bd;

    --shadow:
        0 10px 30px rgba(0,0,0,0.45);

}


/* =====================================================
   BODY
===================================================== */

html,
body {

    min-height:100%;

}


body {

    margin:0;

    background:var(--body-bg);

    color:var(--text-color);

    font-family:'Inter',sans-serif;

    transition:
        background .25s ease,
        color .25s ease;

}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.container {

    max-width:1500px;

}


/* =====================================================
   CARD
===================================================== */

.card {

    border:none;

    border-radius:20px;

    overflow:hidden;

    background:var(--card-bg) !important;

    color:var(--text-color);

    box-shadow:var(--shadow);

    transition:
        background .25s ease,
        box-shadow .25s ease;

}


/* =====================================================
   HEADER
===================================================== */

.card-header {

    background:
        linear-gradient(
            135deg,
            #0a9396,
            #9b2226
        );

    color:white;

    padding:30px;

}


.card-header h1 {

    font-size:32px;

    font-weight:800;

    margin-bottom:10px;

}


.card-header p {

    opacity:.9;

    font-size:16px;

}


/* =====================================================
   HEADER TOP
===================================================== */

.header-top {

    display:flex;

    justify-content:space-between;

    align-items:flex-start;

    gap:20px;

}


/* =====================================================
   THEME BUTTON
===================================================== */

#themeToggle {

    width:44px;

    height:40px;

    border:none;

    border-radius:10px;

    background:#ffffff;

    color:#212529;

    font-size:20px;

    display:flex;

    justify-content:center;

    align-items:center;

    cursor:pointer;

    transition:.2s;

    flex-shrink:0;

}


#themeToggle:hover {

    transform:scale(1.08);

}


[data-theme="dark"] #themeToggle {

    background:#292929;

    color:#ffffff;

}


/* =====================================================
   SEARCH AREA
===================================================== */

.search-wrapper {

    padding:25px 25px 10px 25px;

}


#search {

    width:100%;

    border-radius:30px;

    padding:14px 22px;

    border:1px solid var(--search-border) !important;

    background:var(--search-bg) !important;

    color:var(--search-text) !important;

    font-size:15px;

    transition:.2s;

}


#search::placeholder {

    color:#888;

}


#search:focus {

    outline:none;

    box-shadow:
        0 0 0 .25rem
        rgba(13,110,253,.15);

}


/* =====================================================
   TOPIC COUNTER
===================================================== */

.topic-count {

    text-align:right;

    padding:

        5px
        25px
        15px
        25px;

    color:var(--muted-color);

    font-size:14px;

}


/* =====================================================
   TABLE
===================================================== */

.table {

    margin-bottom:0;

    color:var(--text-color) !important;

    --bs-table-bg:transparent;

    --bs-table-color:var(--text-color);

    border-collapse:separate;

    border-spacing:0;

}


/* =====================================================
   TABLE HEADER
===================================================== */

.table thead th {

    background:#450920 !important;

    color:#ffffff !important;

    padding:16px;

    font-size:15px;

    border:none;

    position:sticky;

    top:0;

    z-index:10;

}


/* =====================================================
   TABLE BODY
===================================================== */

.table tbody td,
.table tbody th {

    padding:18px;

    vertical-align:middle;

    color:var(--text-color) !important;

    background:transparent !important;

    border-bottom:
        1px solid var(--border-color);

    transition:
        all .25s ease;

}


/* =====================================================
   ZEBRA STRIPING
===================================================== */

.table-striped > tbody > tr:nth-of-type(odd) > * {

    background:transparent !important;

}


/* =====================================================
   ROW
===================================================== */

.table tbody tr {

    cursor:pointer;

    transition:
        transform .25s ease;

}


/* =====================================================
   ROW HOVER
===================================================== */

.table tbody tr:hover {

    transform:translateY(-2px);

}


.table tbody tr:hover > td,
.table tbody tr:hover > th {

    background:var(--row-hover) !important;

    color:var(--text-color) !important;

}


/* =====================================================
   LEFT BORDER HIGHLIGHT
===================================================== */

.table tbody tr:hover > th:first-child {

    border-left:5px solid #ca6702;

}


/* =====================================================
   NUMBER
===================================================== */

.number {

    width:60px;

    font-weight:700;

    color:var(--number-color) !important;

}


/* =====================================================
   TOPIC BADGE
===================================================== */

.topic-badge {

    border:
        2px solid #ca6702;

    background:
        rgba(202,103,2,.70);

    color:white;

    padding:
        8px 15px;

    border-radius:20px;

    font-size:14px;

    font-weight:700;

    display:inline-block;

}


/* =====================================================
   DESCRIPTION
===================================================== */

.description {

    font-size:18px;

    line-height:1.8;

    color:var(--description-color) !important;

}


/* =====================================================
   CODE FONT
===================================================== */

code,
pre {

    font-family:'JetBrains Mono',monospace;

}


/* =====================================================
   FOOTER
===================================================== */

.footer {

    text-align:center;

    color:var(--muted-color);

    font-size:14px;

    margin-top:20px;

}


/* =====================================================
   NO RESULTS
===================================================== */

#noResults {

    display:none;

    text-align:center;

    padding:40px;

    color:var(--muted-color);

    font-size:16px;

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width:768px) {

    .card-header {

        padding:20px;

    }


    .card-header h1 {

        font-size:22px;

    }


    .card-header p {

        font-size:14px;

    }


    .header-top {

        align-items:center;

    }


    .description {

        font-size:15px;

        line-height:1.6;

    }


    .topic-badge {

        font-size:12px;

        padding:6px 10px;

    }


    .table tbody td,
    .table tbody th {

        padding:12px;

    }

}

</style>

</head>


<body data-theme="light">


<div class="container py-4">


<div class="card">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="card-header">


        <div class="header-top">


            <div>


                <h1>

                    📚 Programming Topics

                    (

                    <u>
                        <b>
                            <?= strToUpper(
                                basename(
                                    $_SERVER['PHP_SELF'],
                                    ".php"
                                )
                            ); ?>
                        </b>
                    </u>

                    )

                </h1>


                <p class="mb-0">

                    Learn important programming concepts
                    with detailed explanations

                </p>


            </div>


            <!-- THEME BUTTON -->

            <button
                type="button"
                id="themeToggle"
                title="Switch to dark mode"
                aria-label="Toggle dark/light mode"
            >
                🌙
            </button>


        </div>


    </div>


    <!-- =================================================
         SEARCH
    ================================================== -->

    <div class="search-wrapper">


        <input
            type="text"
            id="search"
            class="form-control"
            placeholder="🔍 Search topic or explanation..."
            autocomplete="off"
        >


    </div>


    <!-- =================================================
         TOPIC COUNT
    ================================================== -->

    <div class="topic-count">

        Showing:

        <strong id="visibleCount">
            <?= count($array); ?>
        </strong>

        /

        <strong>
            <?= count($array); ?>
        </strong>

        Topics

    </div>


    <!-- =================================================
         TABLE
    ================================================== -->

    <div class="table-responsive">


        <table class="table table-striped align-middle">


            <thead>

                <tr>


                    <th width="80">
                        #
                    </th>


                    <th width="25%">
                        Topic
                    </th>


                    <th>
                        Explanation
                    </th>


                </tr>

            </thead>


            <tbody id="topicTable">


            <?php

            $count = 1;


            foreach($array as $topic=>$value)
            {

            ?>


            <tr>


                <th class="number">

                    <?= $count++; ?>

                </th>


                <td>

                    <span class="topic-badge">

                        <?= htmlspecialchars(
                            strToUpper($topic)
                        ); ?>

                    </span>

                </td>


                <td class="description">

                    <?= nl2br(
                        htmlspecialchars($value)
                    ); ?>

                </td>


            </tr>


            <?php

            }

            ?>


            </tbody>


        </table>


        <!-- NO RESULTS -->

        <div id="noResults">

            🔍 No topics found.

        </div>


    </div>


    <!-- =================================================
         FOOTER
    ================================================== -->

    <div class="footer mb-3">

        Total Topics:

        <strong>
            <?= count($array); ?>
        </strong>

    </div>


</div>

</div>


<script>


/* =====================================================
   ELEMENTS
===================================================== */

const search =
    document.getElementById("search");


const topicTable =
    document.getElementById("topicTable");


const visibleCount =
    document.getElementById("visibleCount");


const noResults =
    document.getElementById("noResults");


const themeToggle =
    document.getElementById("themeToggle");


/* =====================================================
   SEARCH FUNCTION
===================================================== */

search.addEventListener(
    "input",
    function()
    {

        const value =
            this.value
                .toLowerCase()
                .trim();


        const rows =
            topicTable.querySelectorAll("tr");


        let visible = 0;


        rows.forEach(
            function(row)
            {

                const text =
                    row.innerText
                        .toLowerCase();


                if(
                    text.includes(value)
                )
                {

                    row.style.display = "";

                    visible++;

                }
                else
                {

                    row.style.display = "none";

                }

            }
        );


        /* Update counter */

        visibleCount.innerText =
            visible;


        /* Show / hide no results */

        if(visible === 0)
        {

            noResults.style.display =
                "block";

        }
        else
        {

            noResults.style.display =
                "none";

        }

    }
);


/* =====================================================
   APPLY THEME
===================================================== */

function applyTheme(theme)
{

    document.documentElement.setAttribute(
        "data-theme",
        theme
    );


    document.body.setAttribute(
        "data-theme",
        theme
    );


    if(theme === "dark")
    {

        themeToggle.innerHTML =
            "☀️";


        themeToggle.title =
            "Switch to light mode";

    }
    else
    {

        themeToggle.innerHTML =
            "🌙";


        themeToggle.title =
            "Switch to dark mode";

    }

}


/* =====================================================
   LOAD SAVED THEME
===================================================== */

const savedTheme =
    localStorage.getItem(
        "programming-topics-theme"
    );


if(savedTheme === "dark")
{

    applyTheme("dark");

}
else
{

    applyTheme("light");

}


/* =====================================================
   THEME TOGGLE
===================================================== */

themeToggle.addEventListener(
    "click",
    function()
    {

        const currentTheme =
            document.documentElement
                .getAttribute("data-theme");


        if(currentTheme === "dark")
        {

            applyTheme("light");


            localStorage.setItem(
                "programming-topics-theme",
                "light"
            );

        }
        else
        {

            applyTheme("dark");


            localStorage.setItem(
                "programming-topics-theme",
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