<?php 

namespace App\Model;

use Core\Database;
use PDO;

class Post {
    public static function getAllPosts(int $limit = null) {
        $pdo = Database::connect();
        $sql = "SELECT * FROM posts ORDER BY id DESC";

        if ($limit > 0) {
            $sql .= " LIMIT :limit";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $pdo->query($sql);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function deletePostById(int $deleteId) : bool {
        $pdo = Database::connect();
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute(['id' => $deleteId]);
    }

    public static function getPostById(int $id): array|null {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function sendBlogPost($title, $content, $createdAt, $authorId, $image, $imageType) : bool {
        $pdo = Database::connect();
        $sql = "INSERT INTO posts (title, content, created_at, author_id, image, image_type)
                VALUES (:title, :content, :created_at, :author_id, :image, :image_type)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            'title' => $title,
            'content' => $content,
            'created_at' => $createdAt,
            'author_id' => $authorId,
            'image' => $image,
            'image_type' => $imageType
        ]);
    }

}

?>