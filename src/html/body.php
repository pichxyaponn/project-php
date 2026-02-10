
<body>
    <header>
        <h1>Project PHP</h1>
    </header>
    <main>
        <article>
            <!-- page selection -->
            <nav>
                <ul style="list-style-type: none; padding: 0; display: flex; gap: 10px;">
                    <li><a href="index.php"><button>Home</button></a></li>
                    <li><a href="index.php?page=CH4-SFW"><button>CH4-SFW</button></a></li>
                </ul>
            </nav>
            <!-- content -->
             <?php
             $page = $_GET['page'] ?? 'home';
             $allowed_pages = ['', 'CH4-SFW'];
             if (in_array($page, $allowed_pages)) {
                 include "pages/{$page}.php";
             } else {
                echo "<h2>Home</h2>";
             }
             ?>
        </article>
    </main>

    <footer>
        <p>Pichayapon Chaipanha 6740202400</p>
    </footer>
</body>