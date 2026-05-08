<?php
// start session
session_start();

if (!isset($_SESSION['books'])) {
// create default books if session empty
    $_SESSION['books'] = [

        [
            "id" => 1,
            "title" => "Frankenstein",
            "author" => "Mary Shelley",
            "genre" => "Fiction",
            "year" => 1818,
            "pages" => 280
        ],

        [
            "id" => 2,
            "title" => "Clean Code",
            "author" => "Robert Martin",
            "genre" => "Technology",
            "year" => 2008,
            "pages" => 464
        ]

    ];
}
// get books from session
$books = $_SESSION['books'];

// search feature
$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    if ($search != "") {

        $foundBooks = [];

        foreach ($books as $b) {

            if (
                stripos($b['title'], $search) !== false ||
                stripos($b['author'], $search) !== false
            ) {
                $foundBooks[] = $b;
            }
        }

        $books = $foundBooks;
    }
}

$errors = [];

$title = "";
$author = "";
$genre = "";
$year = "";
$pages = "";

$genres = ["Fiction","History","Technology","Science","Biography"];

$edit = false;
$editId = null;


if (isset($_GET['edit'])) {

    $edit = true;
    $editId = $_GET['edit'];

    foreach ($books as $b) {

        if ($b['id'] == $editId) {

            $title = $b['title'];
            $author = $b['author'];
            $genre = $b['genre'];
            $year = $b['year'];
            $pages = $b['pages'];
        }
    }
}

// check if form submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    // delete
    if (isset($_POST['delete'])) {

        $delete = $_POST['delete'];

        foreach ($books as $key => $b) {

            if ($b['id'] == $delete) {
                unset($books[$key]);
            }
        }

        $_SESSION['books'] = array_values($books);

        header("Location:index.php");
        exit;
    }

    // get form values
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $year = trim($_POST['year']);
    $pages = trim($_POST['pages']);

    // validation
    if ($title == "") {
        $errors['title'] = "title required";
    }

    if ($author == "") {
        $errors['author'] = "author required";
    }

    if ($genre == "") {
        $errors['genre'] = "pick genre";
    }

    if ($year == "") {
        $errors['year'] = "year missing";
    }

    if ($pages == "") {
        $errors['pages'] = "pages missing";
    }


    if (empty($errors)) {

        // update
        if ($edit) {

            foreach ($books as $k => $b) {

                if ($b['id'] == $editId) {

                    $books[$k]['title'] = $title;
                    $books[$k]['author'] = $author;
                    $books[$k]['genre'] = $genre;
                    $books[$k]['year'] = $year;
                    $books[$k]['pages'] = $pages;
                }
            }
        // add new book
        } else {

            $newId = count($books) + 1;

            $books[] = [

                "id" => $newId,
                "title" => $title,
                "author" => $author,
                "genre" => $genre,
                "year" => $year,
                "pages" => $pages

            ];
        }
        // save books back into session
        $_SESSION['books'] = $books;

        header("Location:index.php");
        exit;
    }

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <h2 class="mb-3">My Books</h2>

    <div class="row">
        <!-- form section -->
        <div class="col-md-4">

            <form method="POST">

                <div class="mb-2">

                    <label>Title</label>

                    <input type="text" name="title" class="form-control"
                        value="<?php echo htmlspecialchars($title); ?>">

                    <?php
                    if(isset($errors['title'])) {
                        echo "<small class='text-danger'>" . $errors['title'] . "</small>";
                    }
                    ?>

                </div>


                <div class="mb-2">

                    <label>Author</label>

                    <input type="text" name="author" class="form-control"
                        value="<?php echo htmlspecialchars($author); ?>">

                    <?php
                    if(isset($errors['author'])) {
                        echo "<small class='text-danger'>" . $errors['author'] . "</small>";
                    }
                    ?>

                </div>


                <div class="mb-2">

                    <label>Genre</label>

                    <select name="genre" class="form-control">

                        <option value="">choose</option>

                        <?php foreach($genres as $g) { ?>

                            <option value="<?php echo $g; ?>"
                                <?php if($genre == $g) echo "selected"; ?>>

                                <?php echo $g; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <div class="mb-2">

                    <label>Year</label>

                    <input type="text" name="year" class="form-control"
                        value="<?php echo htmlspecialchars($year); ?>">

                </div>


                <div class="mb-3">

                    <label>Pages</label>

                    <input type="text" name="pages" class="form-control"
                        value="<?php echo htmlspecialchars($pages); ?>">

                </div>


                <button class="btn btn-primary">

                    <?php
                    if($edit) {
                        echo "Update";
                    } else {
                        echo "Add";
                    }
                    ?>

                </button>

            </form>

        </div>


        <div class="col-md-8">

         <!-- search bar -->
         
        <form method="GET" class="mb-3">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by title or author"
                       value="<?php echo htmlspecialchars($search); ?>">

                    <button class="btn btn-primary">
                        Search
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Clear
                    </a>

            </div>

        </form>

            <table class="table table-bordered table-striped">

                <tr>

                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Year</th>
                    <th>Pages</th>
                    <th>Action</th>

                </tr>

                <?php foreach($books as $b) { ?>

                    <tr>

                        <td><?php echo $b['id']; ?></td>
                        <td><?php echo htmlspecialchars($b['title']); ?></td>
                        <td><?php echo htmlspecialchars($b['author']); ?></td>
                        <td><?php echo htmlspecialchars($b['genre']); ?></td>
                        <td><?php echo htmlspecialchars($b['year']); ?></td>
                        <td><?php echo htmlspecialchars($b['pages']); ?></td>

                        <td>

                            <a href="index.php?edit=<?php echo $b['id']; ?>"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form method="POST" style="display:inline;">

                                <input type="hidden" name="delete"
                                       value="<?php echo $b['id']; ?>">

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>