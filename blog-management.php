<?php include "./components/head.inc.php"; ?>



<div class="main-content">

    <div class="container z-index-1 position-relative pt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ft-sm">
                <li class="breadcrumb-item" aria-current="page">Blog Management</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap">

                    <div>
                        <h1 class="text-medium text-main-dark dashboard-heading mb-3 me-3">Blog Management</h1>
                        <p class="text-muted">Create, manage, and analyze your blog content</p>
                    </div>


                    <div>
                        <a href="add-blog.php" class="btn btn-main-primary btn-size">Create New Post</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-4">

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-radius-20 p-3 bg-light border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Total Posts</h5>
                        <p class="display-4">142</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-radius-20 p-3 bg-light border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Published</h5>
                        <p class="display-4">118</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-radius-20 p-3 bg-light border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Drafts</h5>
                        <p class="display-4">18</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-radius-20 p-3 bg-light border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Scheduled</h5>
                        <p class="display-4">6</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Post List -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="mb-0">All Blog Posts</h5>
                    <div>
                        <input type="text" class="form-control form-control-size" placeholder="Search posts..." style="width: 200px;">
                    </div>
                </div>
                <div class="card border-radius-20 p-3 mb-4 bg-light border-0 shadow-sm">

                    <div class="card-body">
                        <form>
                            <div class="row align-items-end">
                                <div class="col-md-4 mb-4">
                                    <label class="form-label">Search</label>
                                    <input type="search" class="form-control form-control-size" placeholder="Search by title">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label">Author</label>
                                    <select class="form-select form-control form-control-size">
                                        <option selected="" disabled="">Choose...</option>
                                        <option value="Granted">John</option>
                                        <option value="Denied">Daniel</option>
                                        <option value="Withdrawn">Sarrah</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label class="form-label">Status</label>
                                    <select class="form-select form-control form-control-size">
                                        <option selected="" disabled="">Choose...</option>
                                        <option value="Personal Info">Published</option>
                                        <option value="Analytics">Draft</option>
                                        <option value="Cookies">Scheduled</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label class="form-label">Categories</label>
                                    <select class="form-select form-control form-control-size">
                                        <option selected="" disabled="">Choose...</option>
                                        <option value="Personal Info">Marketing</option>
                                        <option value="Analytics">Business</option>
                                        <option value="Cookies">Design</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="dateRange" class="form-label">Start Date</label>
                                    <input type="date" id="endDate" class="form-control form-control-size" placeholder="End Date">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="dateRange" class="form-label">End Date</label>
                                    <input type="date" id="endDate" class="form-control form-control-size" placeholder="End Date">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <button type="button" class="btn btn-main-primary btn-size">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <div class="card border-radius-20 p-3 px-0 border-0">

                    <div class="card-body px-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th width="30%">Title</th>
                                        <th width="15%">Author</th>
                                        <th width="15%">Categories</th>
                                        <th width="10%">Status</th>
                                        <th width="15%">Last Updated</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>142</td>
                                        <td>10 Tips for Better Content Marketing</td>
                                        <td>Sarah Johnson</td>
                                        <td>Marketing, Business</td>
                                        <td>
                                            <div class="type-badge type-badge-4">Published</div>
                                        </td>
                                        <td>2023-10-15</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-size btn-outline-main-primary">Edit</button>
                                                <button class="btn btn-size btn-danger">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>141</td>
                                        <td>The Future of AI in Business</td>
                                        <td>Michael Chen</td>
                                        <td>Technology, Business</td>
                                        <td>
                                            <div class="type-badge type-badge-4">Published</div>
                                        </td>
                                        <td>2023-10-14</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-size btn-outline-main-primary">Edit</button>
                                                <button class="btn btn-size btn-danger">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>140</td>
                                        <td>Responsive Design Best Practices</td>
                                        <td>Emma Wilson</td>
                                        <td>Design, Technology</td>
                                        <td>
                                            <div class="type-badge type-badge-2">Draft</div>
                                        </td>
                                        <td>2023-10-12</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-size btn-outline-main-primary">Edit</button>
                                                <button class="btn btn-size btn-danger">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>139</td>
                                        <td>SEO Strategies for 2024</td>
                                        <td>David Kim</td>
                                        <td>Marketing, Technology</td>
                                        <td>
                                            <div class="type-badge type-badge-3">Scheduled</div>
                                        </td>
                                        <td>2023-10-10</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-size btn-outline-main-primary">Edit</button>
                                                <button class="btn btn-size btn-danger">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-pagination d-flex align-items-center justify-content-between px-4">
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-outline-dark rounded-pill flex-shrink-0">Previous</button>
                                <button class="btn btn-outline-dark rounded-pill flex-shrink-0">Next</button>
                            </div>

                            <span>Page 1 of 10</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>