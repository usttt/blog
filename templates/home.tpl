{foreach $categories as $cat}

<div class="category">

    <h2 class="category-title">{$cat.name}</h2>
    <p>{$cat.description}</p>

    <div class="posts">
        {foreach $cat.posts as $post}
            <div class="post-card">
                <img src="/img/{$post.image}" width="250"/>
                <h3>{$post.title}</h3>
                <p>{$post.description}</p>
                <p>{$post.created_at}</p>
                <a class="btn" href="/post/{$post.id}">Читать</a>
            </div>
        {/foreach}
    </div>

    <a class="btn" href="/category/{$cat.id}">
        Все статьи
    </a>

</div>

{/foreach}