<?php $href=$m['type']==='movie'?'movie/'.e($m['slug']):'series/'.e($m['slug']); ?>
<article class="card"><a href="<?=$href?>"><img src="<?=e(media_url($m['poster_url']))?>" alt="<?=e($m['title'])?>" loading="lazy"><div class="card-body"><h3><?=e($m['title'])?></h3><div class="muted"><?=e($m['release_year'])?> · <?=e($m['genre_name']??'') ?> · ⭐ <?=e($m['rating'])?></div></div></a></article>
