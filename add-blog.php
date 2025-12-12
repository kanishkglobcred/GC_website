<?php include "./components/head.inc.php"; ?>



<div class="main-content">

    <div class="container z-index-1 position-relative pt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ft-sm">
                <li class="breadcrumb-item" aria-current="page"><a href="blog-management.php">Blog Management</a></li>
                <li class="breadcrumb-item" aria-current="page">Add content</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap">

                    <div>
                        <h1 class="text-medium text-main-dark dashboard-heading mb-3 me-3">Add content</h1>
                        <p class="text-muted">Create your blog content</p>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="container pb-5">

        <!-- Blog Post Editor -->
        <div class="row mb-4">
            <div class="col">

                <div class="card border-radius-20 p-3 bg-light border-0 shadow-sm">

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="postTitle" class="form-label">Post Title</label>
                            <input type="text" class="form-control form-control-size" id="postTitle" placeholder="Enter post title">
                        </div>
                        <div class="mb-3">
                            <label for="postSlug" class="form-label">URL Slug</label>
                            <input type="text" class="form-control form-control-size" id="postSlug" placeholder="custom-url-slug">
                        </div>
                        <div class="mb-3">
                            <label for="postCategories" class="form-label">Categories</label>
                            <select class="form-select form-control form-control-size" id="postCategories" multiple style="height: 150px;">
                                <option selected>Technology</option>
                                <option>Business</option>
                                <option>Marketing</option>
                                <option>Design</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Products</label>
                            <select class="form-select form-control form-control-size">
                                <option selected>--Choose--</option>
                                <option>FoTPlus</option>
                                <option>Scholastica</option>
                                <option>Interviewer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Blog banner</label>
                            <input type="file" class="form-control form-control-size">
                        </div>
                        <div class="mb-3">
                            <label for="postTags" class="form-label">Tags</label>
                            <input type="text" class="form-control form-control-size" id="postTags" placeholder="Add tags separated by commas">
                        </div>
                        <div class="mb-3 editor-container">
                            <textarea id="blogEditor">Start writing your blog post here...</textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <button class="btn btn-outline-secondary btn-size">Save Draft</button>
                                <button class="btn btn-outline-main-primary btn-size">Preview</button>
                            </div>
                            <div>
                                <button class="btn btn-main-color-1 btn-size">Publish Now</button>
                                <button class="btn btn-main-primary btn-size" data-bs-toggle="modal" data-bs-target="#scheduleModal">Schedule</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule Modal -->
        <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content p-4">
                    <div class="modal-header border-bottom-0">
                        <h5 class="modal-title" id="scheduleModalLabel">Schedule Blog Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="scheduleDate" class="form-label">Publish Date & Time</label>
                            <input type="datetime-local" class="form-control form-control-size" id="scheduleDate">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-outline-main-primary btn-size" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-main-color-1 btn-size">Schedule Post</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

<script>
    tinymce.init({
        selector: '#blogEditor',
        height: 500,
        menubar: true,
        plugins: [
            'advlist autolink lists link image charmap print preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table paste code help wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic underline strikethrough | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | link image media | ' +
            'removeformat | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
    });
</script>

</body>

</html>