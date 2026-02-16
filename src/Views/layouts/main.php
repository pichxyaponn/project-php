<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project PHP</title>
</head>
<body>
    <header>
        <h1>Project PHP</h1>
    </header>
    <main>
        <article>
            <!-- page selection -->
            <nav style="margin-bottom: 20px;" >
                <ul style="list-style-type: none; padding: 0; display: flex; gap: 10px; width: max-content; margin: auto;">
                    <li><a href="/"><button>Home</button></a></li>
                    <li><a href="/CH4-SFW"><button>CH4-SFW</button></a></li>
                    <li><a href="/CH5-SFWG"><button>CH5-SFWG</button></a></li>
                    <li><a href="/CH6-SFWGJ"><button>CH6-SFWGJ</button></a></li>
                    <li><a href="/CH6-SFWGJ-THREE-TABLE-1"><button>CH6-SFWGJ สามตาราง 1</button></a></li>
                    <li><a href="/CH6-SFWGJ-THREE-TABLE-2"><button>CH6-SFWGJ สามตาราง 2</button></a></li>
                    <li><a href="/CH6-SFWGJ-FOUR-TABLE-1"><button>CH6-SFWGJ สี่ตาราง 1</button></a></li>
                    <li><a href="/CH6-SFWGJ-FOUR-TABLE-2"><button>CH6-SFWGJ สี่ตาราง 2</button></a></li>
                </ul>
            </nav>
            <!-- content -->
             <?php echo $content; ?>
        </article>
    </main>

    <footer>
        <p>Pichayapon Chaipanha 6740202400</p>
    </footer>
</body>
</html>
