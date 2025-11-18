<div class="container mt-4">
    <button type="button" class="btn btn-dark addData" data-bs-toggle="modal" data-bs-target="#formModal">
        Add Data Books
    </button>
</div>

<div class="container mt-4">
    <div class="col-lg-5">
        <form action="<?= BASEURL; ?>/books/search" method="post">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search Books" name="keyword" id="keyword" autocomplete="off">
                <button class="btn btn-dark" type="submit" id="searchButton">Search</button>
            </div>
        </form>
    </div>
</div>


<div class="container mt-4">
    <table class="table table-bordered border-dark">
        <thead class="table-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">Author</th>
            <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($data['empty'])) : ?>
                <tr>
                    <td class="text-center text-secondary fst-italic" colspan="4">Data Not Found</td>
                </tr>
            <?php endif; ?>

            <?php $i = 1; ?>
            <?php foreach($data['books'] as $book) : ?>
                <tr>
                    <th scope="row"><?= $i++ ?></th>
                        <td><?= $book['title_book']; ?></td>
                        <td><?= $book['author_name']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/books/detail/<?= $book['id'] ?>" class="badge rounded-pill text-bg-primary link-underline-opacity-0 link-offset-2 link-underline">Detail</a>

                            <a href="<?= BASEURL ?>/books/update/<?= $book['id']; ?>" class="badge rounded-pill text-bg-success link-underline-opacity-0 link-offset-2 link-underline updateData" data-bs-toggle="modal" data-bs-target="#formModal" data-id="<?= $book['id'] ?>">Update</a>

                            <a href="" class="badge rounded-pill text-bg-danger link-underline-opacity-0 link-offset-2 link-underline btn btn-delete" data-url="<?= BASEURL; ?>/books/delete/<?= $book['id']; ?>">Delete</a>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="titleModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="titleModal">Add Data Books</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

        <div class="modal-body">
        <form action="<?= BASEURL; ?>/books/add" method="post">
            <input type="hidden" name="id" id="id">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" aria-describedby="emailHelp" name="title">
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" aria-describedby="emailHelp" name="author">
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                    <select class="form-select" aria-label="Default select example" id="category" name="category">
                        <option selected>Category</option>
                        <option value="Classic Fiction">Classic Fiction</option>
                        <option value="Dystopian">Dystopian</option>
                        <option value="Fantasy">Fantasy</option>
                        <option value="Fantasy (Epic)">Fantasy (Epic)</option>
                        <option value="Fantasy (Young Adult)">Fantasy (Young Adult)</option>
                        <option value="Fantasy / Humor">Fantasy / Humor</option>
                        <option value="Literary Fiction">Literary Fiction</option>
                        <option value="Memoir">Memoir</option>
                        <option value="Mystery / Literary Fiction">Mystery / Literary Fiction</option>
                        <option value="Non-Fiction (Finance)">Non-Fiction (Finance)</option>
                        <option value="Non-Fiction (History)">Non-Fiction (History)</option>
                        <option value="Thriller / Mystery">Thriller / Mystery</option>
                    </select>
            </div>
            <div class="mb-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" class="form-control" id="year" aria-describedby="emailHelp" name="year">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" aria-describedby="emailHelp" name="description">
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-dark">Save changes</button>
        </div>
      </form>

    </div>
  </div>
</div>