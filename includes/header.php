<?php require_once __DIR__.'/functions.php'; ?>
<header class="header">
<a class="logo" href="index.php"><span>E</span>GYFLIX</a>
<nav><a href="index.php">Home</a><a href="movies.php">Movies</a><a href="series.php">Series</a><a href="genres.php">Genres</a></nav>
<form class="search" action="search.php"><input name="q" value="<?=e($_GET['q']??'')?>" placeholder="Search movies & series"><button>⌕</button></form>
</header>
