<?php
include_once("templates/header.php");

if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $currentPost;

    foreach($posts as $post) {
        if ($post['id'] == $postId) {
            $currentPost = $post;
        }
    }
}
?>
    <main id="post-container">
        <div class="content-container">
             <h1 id="main-title"><?= $currentPost['title'] ?></h1>
            <p id="post-description"><?= $currentPost['description'] ?></p>
            <div class="img-container">
                <img src="<?= $BASE_URL ?>img/<?= $currentPost['img'] ?>" alt="<?= $currentPost['title'] ?>">
            </div>
            <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex illum voluptatum, magni eos repudiandae vel eligendi quod quisquam maiores modi error, sunt laboriosam totam animi atque recusandae ea exercitationem facilis.
            Molestias animi pariatur repudiandae eaque odio, accusantium laboriosam ipsa quisquam distinctio totam ea magnam ab reprehenderit rem quam quidem iste suscipit sequi saepe eligendi nesciunt cum! Officiis molestias quae error.
            Voluptates animi atque magnam nostrum tempore possimus eius quos perspiciatis cumque quae obcaecati cum illo saepe, tempora accusantium ipsa ipsum delectus. Ipsam tempora laboriosam praesentium non, ab pariatur quis dolor.
            Necessitatibus iusto eos corrupti consequuntur culpa quisquam optio ea ullam, libero, molestias voluptatem ducimus. Debitis eius odio iste, culpa error reprehenderit expedita corrupti odit minima beatae sapiente laudantium, cupiditate cum.
            Soluta doloribus excepturi hic dolor quo facere beatae, dolorum accusamus voluptatum architecto voluptatibus maiores voluptates nostrum, magnam distinctio. Quisquam ab adipisci fugiat excepturi hic omnis natus minus nihil assumenda atque?</p>
             <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ex illum voluptatum, magni eos repudiandae vel eligendi quod quisquam maiores modi error, sunt laboriosam totam animi atque recusandae ea exercitationem facilis.
            Molestias animi pariatur repudiandae eaque odio, accusantium laboriosam ipsa quisquam distinctio totam ea magnam ab reprehenderit rem quam quidem iste suscipit sequi saepe eligendi nesciunt cum! Officiis molestias quae error.
            Voluptates animi atque magnam nostrum tempore possimus eius quos perspiciatis cumque quae obcaecati cum illo saepe, tempora accusantium ipsa ipsum delectus. Ipsam tempora laboriosam praesentium non, ab pariatur quis dolor.
            Necessitatibus iusto eos corrupti consequuntur culpa quisquam optio ea ullam, libero, molestias voluptatem ducimus. Debitis eius odio iste, culpa error reprehenderit expedita corrupti odit minima beatae sapiente laudantium, cupiditate cum.
            Soluta doloribus excepturi hic dolor quo facere beatae, dolorum accusamus voluptatum architecto voluptatibus maiores voluptates nostrum, magnam distinctio. Quisquam ab adipisci fugiat excepturi hic omnis natus minus nihil assumenda atque?</p>
        </div>
         <aside id="nav-container">
        <h3 id="tags-title">Tags</h3>
        <ul id="tags-list">
                    <?php foreach($currentPost['tags'] as $tag): ?>
                        <li><a href="a"><?= $tag ?></a></li>
                    <?php endforeach; ?>
        </ul>
        <h3 id="categories-title">Categorias</h3>
        <ul class="categories-list">
            <?php foreach($categories as $category): ?>
                <li><a href="a"><?= $category ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>
    </main>
   
<?php
include_once("templates/footer.php"); 
?>