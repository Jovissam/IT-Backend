<?php
require("class/Note.php");
$note = new Note();
$id = $_GET['id'];

$one_note = $note->get($id);
?>

<?php require("partials/header.php"); ?>
<div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-6 offset-md-3 mt-5 shadow p-4">
            <?php if ($one_note->num_rows > 0) : ?>
                <?php while ($row = $one_note->fetch_assoc()) : ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="text-primary"><?= $row['title']; ?></h3>
                        <div class="d-flex">
                            <div class="btn-group">
                                <button
                                    class="btn btn-primary dropdown-toggle"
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
                                    <a class="dropdown-item" href="#">EDIT</a>
                                    <a class="dropdown-item" href="#">DELETE</a>
                                </div>
                            </div>
                            <a class="btn btn-secondary mx-2" href="../" role="button">CLOSE</a>
                        </div>
                    </div>
                    <p>
                        <?= $row['content']; ?>
                    </p>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="alert alert-warning" role="alert">
                    <strong>Not found</strong>
                </div>
            <?php endif ?>
        </div>
    </div>
</div>
<?php require("partials/footer.php"); ?>