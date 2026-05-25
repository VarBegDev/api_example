<?php 
header("Content-Type: application/json");

$postsFile = "posts.json";

if (file_exists($postsFile)) {
    $posts = json_decode(file_get_contents($postsFile), true);
} else {
    $posts = [];
}

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if (isset($posts[$id])) {
                echo json_encode($posts[$id]);
            } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Task not found']);
            } 
        } elseif (isset($_GET['search'])) {
            $postTerm = $_GET['search'];
            $results = [];
            foreach ($posts as $post) {
                if (strpos($post['content'], $postTerm) !== false) {
                    $results[] = $post;
                }
            };
            echo json_encode($results);
        } else {
            echo json_encode($posts);
        }
        break;
    case "POST":
        $input = json_decode(file_get_contents("php://input"), true);

        if (isset($input)) {
            $id = uniqid();
            $posts[$id] = ['id' => $id, 'title' => $input['title'], 'content' => $input['content'], 'created_at' => date("d.m.Y")];
            file_put_contents($postsFile, json_encode($posts));
            echo json_encode(['status' => 'success', 'post' => $posts[$id]]);
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create post']);
        }
        break;
    case "PUT":
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $_GET['id'];

        if (isset($input) && isset($posts[$id]) && isset($input['post'])) {
            $posts[$id]['content'] = $input['post'];
            file_put_contents($postsFile, json_encode($posts));
            echo json_encode(['status' => 'success', 'post' => $posts[$id]]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Post not found or invalid input']);
        }
        break;
    case "DELETE":
        parse_str(file_get_contents("php://input"), $input);

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if (isset($posts[$id])) {
                unset($posts[$id]);
                file_put_contents($postsFile, json_encode($posts));
                echo json_encode(['status' => 'success']);
            } else {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
            }
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        break;
}
?>