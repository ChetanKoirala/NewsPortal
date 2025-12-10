<?php
// Start session and include required files
session_start();
require('../includes/database.inc.php');
require('../includes/functions.inc.php');

// Redirect to login page if not logged in as admin
if (!isset($_SESSION['ADMIN_LOGGED_IN']) || $_SESSION['ADMIN_LOGGED_IN'] !== "YES") {
    header("Location: login.php");
    exit;
}

// Fetch total counts for articles, categories, and users
$articles_sql = "SELECT COUNT(article_id) AS no_of_articles FROM article";
$articles_result = mysqli_query($con, $articles_sql);
$articles_data = mysqli_fetch_assoc($articles_result);
$no_of_articles = $articles_data['no_of_articles'] ?? 0;

$categories_sql = "SELECT COUNT(category_id) AS no_of_categories FROM category";
$categories_result = mysqli_query($con, $categories_sql);
$categories_data = mysqli_fetch_assoc($categories_result);
$no_of_categories = $categories_data['no_of_categories'] ?? 0;

$user_sql = "SELECT COUNT(user_id) AS no_of_users FROM user";
$user_result = mysqli_query($con, $user_sql);
$user_data = mysqli_fetch_assoc($user_result);
$no_of_users = $user_data['no_of_users'] ?? 0;

require('./includes/nav.inc.php');
?>

<section id="main">
  <div class="container">
    <div class="row">
      <div class="col-md-9">
        <!-- Website Overview -->
        <div class="panel panel-default">
          <div class="panel-heading main-color-bg">
            <h3 class="panel-title">Overview</h3>
          </div>
          <div class="panel-body" style="padding: 2.5rem;">
            <div class="col-md-4">
              <div class="well dash-box">
                <h2>
                  <span class="glyphicon glyphicon-pencil"></span>
                  <?php echo $no_of_articles; ?>
                </h2>
                <h4>Articles</h4>
              </div>
            </div>
            <div class="col-md-4">
              <div class="well dash-box">
                <h2>
                  <span class="glyphicon glyphicon-list-alt"></span>
                  <?php echo $no_of_categories; ?>
                </h2>
                <h4>Categories</h4>
              </div>
            </div>
            <div class="col-md-4">
              <div class="well dash-box">
                <h2>
                  <span class="glyphicon glyphicon-user"></span>
                  <?php echo $no_of_users; ?>
                </h2>
                <h4>Users</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Latest Articles Section -->
    <div class="row">
      <?php
      $sql = "SELECT article.article_title, 
              article.article_date, 
              article.article_image, 
              category.category_name,
              author.author_name 
              FROM article
              JOIN category ON article.category_id = category.category_id
              JOIN author ON article.author_id = author.author_id
              ORDER BY article_date DESC
              LIMIT 4";
      $result = mysqli_query($con, $sql);
      ?>
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-heading">
            <h4 class="panel-title">Latest Articles</h4>
          </div>
          <div class="panel-body">
            <table class="table table-striped article-list table-hover">
              <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Image</th>
                <th>Author Name</th>
                <th>Published On</th>
              </tr>
              <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($data = mysqli_fetch_assoc($result)): ?>
                  <tr>
                    <td><?= $data['article_title']; ?></td>
                    <td><?= $data['category_name']; ?></td>
                    <td><img src="../assets/images/articles/<?= $data['article_image']; ?>" alt="Article Image" style="width: 100px; height: auto;"></td>
                    <td><?= $data['author_name']; ?></td>
                    <td><?= date("d M y", strtotime($data['article_date'])); ?></td>
                  </tr>
                <?php endwhile; ?>
                <tr>
                  <td colspan="5" align="center" style="padding-top: 2rem;">
                    <a href="./articles.php" class="btn btn-danger">View All</a>
                  </td>
                </tr>
              <?php else: ?>
                <tr>
                  <td colspan="5" align="center" style="padding-top: 28px; color: var(--active-color);">
                    <h4>No articles available. Start writing!</h4>
                  </td>
                </tr>
              <?php endif; ?>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require('./includes/footer.inc.php'); ?>
