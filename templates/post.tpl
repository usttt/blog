<div class="card">

    <div class="post-title">
        {$post.title}
    </div>

    <img class="post-img" src="/img/{$post.image}">

    <p>{$post.content}</p>

    <p>{$post.description}</p>
    
    <p>Просмотры: {$post.views}</p>

    <p>{$post.created_at}</p>

</div>

<h3>Похожие статьи</h3>

{foreach $similar as $s}
    <div class="card">
        <a href="/post/{$s.id}">{$s.title}</a>
    </div>
{/foreach}