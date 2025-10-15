<?php
require("class/note.php");
$note = new Note();

$id = $_GET["id"];
$view = $note->view($id);

?>
<?php require("partials/header.php") ?>

<div class="container">
    <div class="row">
        <div class="col-12 col-md-6 offset-md-2 shadow mt-3">
            <?php if ($view->num_rows > 0): ?>
                <?php while ($rows = $view->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between mt-3">
                        <h2><?= $rows["title"] ?></h2>
                        <div class="d-flex">
                            <div class="btn-group">
                                <button
                                    class="btn btn-primary dropdown-toggle btn-sm"
                                    type="button"
                                    id="triggerId"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    OPTIONS
                                </button>
                                <div
                                    class="dropdown-menu dropdown-menu-start"
                                    aria-labelledby="triggerId">
                                    <!-- Button trigger modal -->
                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        EDIT
                                    </button>

                                    <a class="dropdown-item" href="modify.php?id=<?= $rows["id"] ?>">DELETE</a>
                                </div>
                            </div>
                            <a class="btn btn-secondary mx-2" href="./" role="button">CLOSE</a>

                        </div>
                    </div>
                    <p><?= $rows["content"] ?></p>


                    <!-- modal body -->
                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="modify.php" method="post" class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Update Your Note</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">

                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="">Title</label>
                                            <input type="text" name="title" required value="<?= $rows["title"] ?>" class="form-control" placeholder="" aria-describedby="helpId">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Note</label>
                                            <textarea required class="form-control" name="content" id="" rows="3"><?= $rows["content"] ?></textarea>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id" value="<?= $rows["id"] ?>">
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">save</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                <?php endwhile ?>

            <?php else: ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>oops</strong> no note found
                </div>
            <?php endif ?>


        </div>
    </div>
</div>

<?php require("partials/footer.php") ?>