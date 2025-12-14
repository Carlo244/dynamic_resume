<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'dbconfig.php';

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$response = ["success" => false, "message" => "Unknown error"];

// --- HELPER FUNCTION TO UPDATE FOOTER TIMESTAMP ---
function updateLastEdited(PDO $pdo, int $profile_id = 1): void {
    $stmt = $pdo->prepare("UPDATE resume_meta SET last_updated = NOW() WHERE profile_id = ?");
    $stmt->execute([$profile_id]);
}

// --- AUTHENTICATION ---
$action = $input['action'] ?? '';

if ($action === 'register') {
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');
    if ($username === '' || $password === '') { $response['message']="Fields cannot be empty"; }
    else {
        $stmt=$pdo->prepare("SELECT id FROM users WHERE username=?"); $stmt->execute([$username]);
        if($stmt->fetch()) $response['message']="Username already taken";
        else {
            $hash=password_hash($password,PASSWORD_DEFAULT);
            $stmt=$pdo->prepare("INSERT INTO users (username,password_hash) VALUES (?,?)");
            if($stmt->execute([$username,$hash])) $response=['success'=>true,'message'=>"Registration successful!"];
            else $response['message']="Failed to register";
        }
    }
    echo json_encode($response); exit;
}

if ($action === 'login') {
    $username=trim($input['username']??''); $password=trim($input['password']??'');
    if($username===''||$password==='') $response['message']="Fields cannot be empty";
    else {
        $stmt=$pdo->prepare("SELECT * FROM users WHERE username=?"); $stmt->execute([$username]);
        $user=$stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password,$user['password_hash'])) {
            $_SESSION['user_id']=$user['id']; $_SESSION['username']=$user['username'];
            $response=['success'=>true,'message'=>"Login successful!"];
        } else $response['message']="Invalid username or password";
    }
    echo json_encode($response); exit;
}

if ($action==='logout') {
    if(isset($_SESSION['user_id'])) { session_destroy(); $response=['success'=>true,'message'=>"Logout successful"]; }
    else $response['message']="No active session";
    echo json_encode($response); exit;
}

if($action==='check') {
    if(isset($_SESSION['user_id'])) $response=['success'=>true,'username'=>$_SESSION['username']];
    else $response['message']="Not logged in";
    echo json_encode($response); exit;
}

// --- PROTECTED TABLES ---
$allowed_tables = [
    'profile','about_summary','about_items','traits','skills',
    'projects','education','certifications','contacts',
    'quick_facts','availability','resume_meta',
    'project_tags','project_tag_map'
];

$table=preg_replace('/[^a-z_]/i','',$input['table']??'');
if($table && !in_array($table,$allowed_tables)){
    http_response_code(403);
    echo json_encode(['success'=>false,'message'=>'Table not allowed']);
    exit;
}

try {

    // --- UPDATE ---
    if($action==='update') {
        $field=preg_replace('/[^a-z_]/i','',$input['field']??'');
        $value=$input['value']??'';
        $id=$input['id']??null;
        $singleRowTables=['profile','about_summary','availability','resume_meta'];

        // Update project tag name
        if($table==='project_tag_map') {
            if(!$id) throw new Exception('Missing tag id for update');
            $stmt=$pdo->prepare("UPDATE project_tags SET name=? WHERE id=?");
            $stmt->execute([$value,$id]);
            updateLastEdited($pdo);
            echo json_encode(['success'=>true]); exit;
        }

        if(in_array($table,$singleRowTables)) {
            $stmt=$pdo->prepare("UPDATE $table SET $field=? WHERE profile_id=1");
            $stmt->execute([$value]);
        } else {
            if(!$id) throw new Exception('Missing ID for update');
            $stmt=$pdo->prepare("UPDATE $table SET $field=? WHERE id=?");
            $stmt->execute([$value,$id]);
        }
        updateLastEdited($pdo);
        echo json_encode(['success'=>true]); exit;
    }

    // --- INSERT ---
    if($action==='insert') {
        $fields = $input['fields'] ?? [];
        if(!$fields || !is_array($fields)) throw new Exception('Fields required for insert');

        $columns = implode(',', array_keys($fields));
        $placeholders = implode(',', array_fill(0,count($fields),'?'));
        $stmt=$pdo->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)");
        $stmt->execute(array_values($fields));
        updateLastEdited($pdo);

        echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
        exit;
    }

    // --- INSERT TAG ---
    if($action==='insert_tag') {
        $project_id = $input['project_id'] ?? null;
        $tag_name = trim($input['tag_name'] ?? '');
        if(!$project_id || !$tag_name) throw new Exception('Missing project_id or tag_name');

        // Insert into project_tags if not exists
        $stmt=$pdo->prepare("SELECT id FROM project_tags WHERE name=?"); $stmt->execute([$tag_name]);
        $tag=$stmt->fetch(PDO::FETCH_ASSOC);
        $tag_id = $tag ? $tag['id'] : null;
        if(!$tag_id){
            $stmt=$pdo->prepare("INSERT INTO project_tags (name) VALUES (?)"); $stmt->execute([$tag_name]);
            $tag_id = $pdo->lastInsertId();
        }

        // Insert mapping
        $stmt=$pdo->prepare("INSERT IGNORE INTO project_tag_map (project_id, tag_id) VALUES (?,?)");
        $stmt->execute([$project_id,$tag_id]);
        updateLastEdited($pdo);

        echo json_encode(['success'=>true,'tag_id'=>$tag_id]);
        exit;
    }

    // --- DELETE ---
    if($action==='delete') {
        $id=$input['id']??null;
        if(!$id) throw new Exception('Missing ID for delete');

        $stmt=$pdo->prepare("DELETE FROM $table WHERE id=?");
        $stmt->execute([$id]);
        updateLastEdited($pdo);
        echo json_encode(['success'=>true]);
        exit;
    }

    // --- DELETE PROJECT TAG ---
    if($action==='delete_tag') {
        $project_id=$input['project_id']??null;
        $tag_id=$input['tag_id']??null;
        if(!$project_id || !$tag_id) throw new Exception('Missing project_id or tag_id');

        $stmt=$pdo->prepare("DELETE FROM project_tag_map WHERE project_id=? AND tag_id=?");
        $stmt->execute([$project_id,$tag_id]);
        updateLastEdited($pdo);

        echo json_encode(['success'=>true]);
        exit;
    }

    throw new Exception('Invalid action');

} catch(Exception $e){
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
