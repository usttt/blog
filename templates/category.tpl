<h2>Категория</h2>

<div>
    <a href="?sort=date">Сортировка по дате</a> |
    <a href="?sort=views">По просмотрам</a>
</div>

{foreach $posts as $post}

<div class="card">
    <img src="/img/{$post.image}" width="200"/>
    <h3>{$post.title}</h3>
    <p>{$post.description}</p>
    <p>{$post.created_at}</p>
    <a class="btn" href="/post/{$post.id}">Читать</a>
</div>

{/foreach}

<div style="margin-top:20px;">
    {for $i=1 to $pages}
        <a class="btn" href="?page={$i}">{$i}</a>
    {/for}
</div>