<div class="container mt-4">
    <div class="card">
        <h5 class="card-header"><?= $data['books']['title_book']; ?> (<?= $data['books']['year']; ?>)</h5>
            <div class="card-body">
                <h5 class="card-title">By <i><?= $data['books']['author_name']; ?></i></h5>
                <strong class="card-text"><?= $data['books']['category_book']; ?></strong>
                <p class="card-text"><?= $data['books']['description']; ?></p>
                <a href="<?= BASEURL; ?>/books" class="btn btn-primary">Back</a>
            </div>
    </div>
</div>
