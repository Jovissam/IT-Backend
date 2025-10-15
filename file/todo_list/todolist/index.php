<?php
require("class/Note.php");
$note = new Note();

$all = $note->all();
?>
<?php require("partials/header.php"); ?>
<div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-6 offset-md-3 mt-5">
            <div class="d-flex justify-content-between align-items-center">
                <h1>To do lists...</h1>
                <!-- Modal trigger button -->
                <button
                    type="button"
                    class="btn btn-primary btn-md"
                    data-bs-toggle="modal"
                    data-bs-target="#modalId">
                    ADD
                </button>

                <!-- Modal Body -->
                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                <div
                    class="modal fade"
                    id="modalId"
                    tabindex="-1"
                    data-bs-backdrop="static"
                    data-bs-keyboard="false"

                    role="dialog"
                    aria-labelledby="modalTitleId"
                    aria-hidden="true">
                    <div
                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered"
                        role="document">
                        <form class="modal-content" method="post" action="save.php">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalTitleId">
                                    Add a list
                                </h5>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="">Title</label>
                                    <input type="text" name="title" required id="" class="form-control" placeholder="" aria-describedby="helpId">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Note</label>
                                    <textarea required class="form-control" name="content" id="" rows="3"></textarea>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Optional: Place to the bottom of scripts -->
                <script>
                    const myModal = new bootstrap.Modal(
                        document.getElementById("modalId"),
                        options,
                    );
                </script>

            </div>
            <form action="" method="post">
                <div class="form-group">
                    <label for="">Search items</label>
                    <input type="text" name="" id="" class="form-control" placeholder="" aria-describedby="helpId">
                </div>
            </form>

            <?php if ($all->num_rows == 0) : ?>
                <div class="alert alert-warning my-3" role="alert">
                    <strong>No todo list item found...</strong>
                </div>
            <?php endif ?>

            <div class="list-group my-3">
                <?php while ($row = $all->fetch_assoc()) : ?>
                    <a
                        href="view.php?id=<?= $row['id']; ?>"
                        class="list-group-item list-group-item-action flex-column align-items-start"
                        aria-current="true">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?= $row['title']; ?></h5>
                            <small class="text-muted"><?= $row['create_time']; ?></small>
                        </div>
                        <small class="text-muted"><?= $row['content']; ?></small>
                    </a>
                <?php endwhile ?>

            </div>


        </div>
    </div>
</div>
<?php require("partials/footer.php"); ?>