<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CKEditor Example</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
</head>

<body>
    <h2 class="text-center">Email Builder</h2>
    <form class="container" method="post" action="process.php" enctype="multipart/form-data">

        <div class="row">
            <div class="col-12 col-md-4 offset-md-2">
                <div class="mb-3">
                    <label for="input1" class="form-label">Reciever Email</label>
                    <input type="email" name="recipientEmail" class="form-control" id="input1" aria-describedby="emailHelp">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="mb-3">
                    <label for="subject" class="form-label">Email Subject</label>
                    <input type="text" name="subject" class="form-control" id="subject" aria-describedby="emailHelp">
                </div>
            </div>
            <div class="col-8 offset-md-2">
                <div class="">
                    <label for="editor" class="form-label">Email Body</label>
                    <textarea id="summernote" name="content" placeholder="Type here..."></textarea>
                    <br>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>


    </form>

    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 200
            });
        });
    </script>
</body>

</html>