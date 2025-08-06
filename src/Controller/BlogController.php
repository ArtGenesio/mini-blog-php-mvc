<?php 

namespace App\Controller;

use App\Model\Post;
use App\Model\User;
use Core\View;

class BlogController {

    public function index(): void {
        $posts = Post::getAllPosts();
        View::render('Blog/List', ['posts' => $posts]);
}

    public function create(): void {
        if (empty($_SESSION['userId'])) {
            header('Location: /index.php?action=login');
            exit;
        }

        $posts = Post::getAllPosts();

        View::render('Post/Create', ['posts' => $posts]);
    }

    public function store() {
        if ($_POST) {
            if (empty($_SESSION['userId']))  {
                header('Location: index.php?action=login');
                exit;
            }

            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $createdAt = date('Y-m-d H:i:s');
            $authorId = $_SESSION['userId'];
            $image = null;
            $imageType = null;

            if(!empty($_FILES['image']['tmp_name'])) {
                $image = file_get_contents($_FILES['image']['tmp_name']);
                $imageType = $_FILES['image']['type'];
            } else {
                $image = file_get_contents(__DIR__ . '/../../assets/default.webp');
                $imageType = 'image/webp';
            }

            $result = Post::sendBlogPost($title, $content, $createdAt, $authorId, $image, $imageType);

            if ($result) {
                $message = "Wpis został pomyślnie dodany";
            } else {
                $error = "Nie udało się zapisać posta.";
            }

            View::render('Post/Create', [
            'error' => $error ?? null,
            'message' => $message ?? null
            ]);
        }
    }

    public function delete(int $id) {
        if (empty($_SESSION['userId'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $posts = Post::getAllPosts();

        if (Post::deletePostById($id)) {
            $message = "Wpis został pomyślnie usunięty.";
        } else {
            $error = "Nie udało się usunąć posta.";
        }

        View::render('Post/Create', [
            'posts' => $posts,
            'error' => $error ?? null,
            'message' => $message ?? null
        ]);
    }
}

?>