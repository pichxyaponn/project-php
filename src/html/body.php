
<body>
    <header>
        <h1>Project PHP</h1>
    </header>
    <main>
        <article>
            <!-- page selection -->
            <nav style="margin-bottom: 20px;" >
                <ul style="list-style-type: none; padding: 0; display: flex; gap: 10px; width: max-content; margin: auto;">
                    <li><a href="index.php"><button>Home</button></a></li>
                    <li><a href="index.php?page=CH4-SFW"><button>CH4-SFW</button></a></li>
                    <li><a href="index.php?page=CH5-SFWG"><button>CH5-SFWG</button></a></li>
                    <li><a href="index.php?page=CH6-SFWGJ"><button>CH6-SFWGJ</button></a></li>
                    <li><a href="index.php?page=CH6-SFWGJ-THREE-TABLE-1"><button>CH6-SFWGJ สามตาราง 1</button></a></li>
                    <li><a href="index.php?page=CH6-SFWGJ-THREE-TABLE-2"><button>CH6-SFWGJ สามตาราง 2</button></a></li>
                    <li><a href="index.php?page=CH6-SFWGJ-FOUR-TABLE-1"><button>CH6-SFWGJ สี่ตาราง 1</button></a></li>
                    <li><a href="index.php?page=CH6-SFWGJ-FOUR-TABLE-2"><button>CH6-SFWGJ สี่ตาราง 2</button></a></li>
                </ul>
            </nav>
            <!-- content -->
             <?php
             $page = $_GET['page'] ?? 'home';
             $allowed_pages = ['', 'CH4-SFW', 'CH5-SFWG', 'CH6-SFWGJ', 'CH6-SFWGJ-THREE-TABLE-1', 'CH6-SFWGJ-THREE-TABLE-2', 'CH6-SFWGJ-FOUR-TABLE-1', 'CH6-SFWGJ-FOUR-TABLE-2'];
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