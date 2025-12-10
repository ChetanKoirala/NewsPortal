<?php

// Function for redirecting
if (!function_exists('redirect')) {
    function redirect($link) {
        echo "<script>window.location.href = '$link';</script>";
        die();
    }
}

// Function for alert messages
if (!function_exists('alert')) {
    function alert($message) {
        echo "<script>alert('$message');</script>";
    }
}

// Function to get safe values from forms
if (!function_exists('get_safe_value')) {
    function get_safe_value($str) {
        global $con;
        return mysqli_real_escape_string($con, trim($str));
    }
}

// Function to create an article card
if (!function_exists('createArticleCard')) {
    function createArticleCard($title, $img, $data, $category, $cat_id, $id, $color, $new, $trend, $marked) {
        echo '
        <article class="card">
          <a href="';
        if (isset($_SESSION['USER_LOGGED_IN'])) {
            echo $marked ? 'remove-bookmark.php?id='.$id : 'add-bookmark.php?id='.$id;
        } else {
            echo 'bookmarks.php';
        }
        echo '" class="bookmark" title="';
        echo $marked ? 'Remove from Bookmarks">' : 'Add to Bookmarks">';
        echo '<i class="'.($marked ? 'fas' : 'far').' fa-bookmark"></i></a>';
        echo '<div class="card-img">
            <img src="./assets/images/articles/'.$img.'" />
          </div>
          <div>
            <div class="tag '.$color.'"><a href="articles.php?id='.$cat_id.'">'.$category.'</a></div>';
        if ($new) {
            echo '<div class="tag tag-new">NEW</div>';
        }
        if ($trend) {
            echo '<div class="tag tag-trend"><a href="search.php?trending=1">TRENDING</a></div>';
        }
        echo '
            <h3 class="card-title">'.$title.'</h3>
            <p class="card-data">'.$data.'</p>
            <a href="news.php?id='.$id.'" class="btn btn-card">Read More <span>&twoheadrightarrow;</span></a>
          </div>
        </article>';
    }
}

// Function to create a category card
if (!function_exists('createCategoryCard')) {
    function createCategoryCard($title, $img, $data, $id) {
        echo '
        <article class="card">
          <div class="card-img">
            <img src="./assets/images/category/'.$img.'" />
          </div>
          <div>
            <h3 class="card-title text-center">'.$title.'</h3>
            <p class="card-data">'.$data.'</p>
            <div class="btn-block">
              <a href="articles.php?id='.$id.'" class="btn btn-card">
                Read More 
                <span>&twoheadrightarrow;</span>
              </a>
            </div>
          </div>
        </article>';
    }
}

// Function to create a more card
if (!function_exists('createMoreCard')) {
    function createMoreCard($link) {
        echo '
        <a href="'.$link.'" class="card card-more d-flex">
          <h3>MORE +</h3>
        </a>';
    }
}

// Function to create a "No Articles" card
if (!function_exists('createNoArticlesCard')) {
    function createNoArticlesCard() {
        echo '
        <div class="d-flex">
          <a href="./categories.php" class="card card-more d-flex" style="height: 300px; max-width: 400px;">
            <h4>Sorry! No Articles in this Page</h4>
          </a>
        </div>';
    }
}

// Function to create a slider
if (!function_exists('createSlider')) {
    function createSlider($active, $img, $color, $category, $title, $content, $id, $new, $trend) {
        echo '
        <div class="slide '.$active.'">
          <img src="./assets/images/articles/'.$img.'"/>
          <div class="info">
            <div class="tag '.$color.'">'.$category.'</div>';
        if ($new) {
            echo '<div class="tag tag-new">NEW</div>';
        }
        if ($trend) {
            echo '<div class="tag tag-trend">TRENDING</div>';
        }
        echo ' 
            <h1>'.$title.'</h1>
            <p>'.$content.'</p>
            <a href="news.php?id='.$id.'" class="btn btn-primary">Read More</a>
          </div>
        </div>';
    }
}

// Function to create an aside card
if (!function_exists('createAsideCard')) {
    function createAsideCard($img, $id, $title, $author, $date) {
        echo '
        <div class="aside-card">
          <div class="aside-card-img">
            <img src="./assets/images/articles/'.$img.'" />
          </div>
          <div>
            <a class="aside-card-title" href="news.php?id='.$id.'">'.$title.'</a>
            <div class="aside-card-author">
              <i class="fas fa-user-alt"></i> '.$author.'
            </div>
            <div class="aside-card-date">
              <i class="fas fa-calendar-alt"></i> '.$date.'
            </div>
          </div>
        </div>';
    }
}

?>
