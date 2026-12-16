<?php
require __DIR__ . '/bootstrap.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = array_values(array_filter(explode('/', $path)));
if (($segments[0] ?? '') === 'api') array_shift($segments);
$route = implode('/', $segments);

try {
    if ($route === 'health' && $method === 'GET') respond(['ok'=>true, 'service'=>'CampusCare API']);
    if ($route === 'csrf' && $method === 'GET') { $_SESSION['csrf'] = bin2hex(random_bytes(32)); respond(['csrf'=>$_SESSION['csrf']]); }
    if ($route === 'auth/register' && $method === 'POST') {
        require_csrf(); $b=body();
        $name=clean_text($b['name']??'',80); $email=strtolower(trim((string)($b['email']??''))); $password=(string)($b['password']??'');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) respond(['error'=>'Enter a valid email and password of at least 8 characters'],422);
        $q=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,"student")');
        try {$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);} catch(PDOException $e){if($e->getCode()==='23000') respond(['error'=>'That email is already registered'],409); throw $e;}
        session_regenerate_id(true); $_SESSION['user']=['id'=>(int)db()->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'student']; respond(['user'=>$_SESSION['user'],'csrf'=>$_SESSION['csrf']],201);
    }
    if ($route === 'auth/login' && $method === 'POST') {
        require_csrf(); $b=body(); $q=db()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?'); $q->execute([strtolower(trim((string)($b['email']??'')))]); $u=$q->fetch();
        if (!$u || !password_verify((string)($b['password']??''),$u['password_hash'])) respond(['error'=>'Email or password is incorrect'],401);
        session_regenerate_id(true); unset($u['password_hash']); $u['id']=(int)$u['id']; $_SESSION['user']=$u; $_SESSION['csrf']=bin2hex(random_bytes(32)); respond(['user'=>$u,'csrf'=>$_SESSION['csrf']]);
    }
    if ($route === 'auth/logout' && $method === 'POST') { require_user(); require_csrf(); $_SESSION=[]; session_destroy(); respond(['ok'=>true]); }
    if ($route === 'auth/me' && $method === 'GET') respond(['user'=>$_SESSION['user']??null,'csrf'=>$_SESSION['csrf']??null]);
    if ($route === 'requests' && $method === 'GET') {
        $u=require_user(); $where=$u['role']==='staff'?'':' WHERE r.user_id=?';
        $sql='SELECT r.*,u.name AS reporter FROM requests r JOIN users u ON u.id=r.user_id'.$where.' ORDER BY r.created_at DESC';
        $q=db()->prepare($sql); $q->execute($where?[]:[$u['id']]); respond(['requests'=>$q->fetchAll()]);
    }
    if ($route === 'requests' && $method === 'POST') {
        $u=require_user(); require_csrf(); $b=body(); $title=clean_text($b['title']??'',120); $description=clean_text($b['description']??'',2000); $location=clean_text($b['location']??'',160);
        $categories=['Electrical','Plumbing','Cleaning','Furniture','Internet','Other']; $priorities=['Low','Normal','High'];
        if (!in_array($b['category']??'', $categories,true)||!in_array($b['priority']??'', $priorities,true)) respond(['error'=>'Select a valid category and priority'],422);
        $image=trim((string)($b['image_url']??'')); if ($image!=='' && (!filter_var($image,FILTER_VALIDATE_URL)||!in_array(parse_url($image,PHP_URL_SCHEME),['http','https'],true))) respond(['error'=>'Image must be a valid HTTP or HTTPS URL'],422);
        $q=db()->prepare('INSERT INTO requests(user_id,title,description,category,location,priority,image_url) VALUES(?,?,?,?,?,?,?)'); $q->execute([$u['id'],$title,$description,$b['category'],$location,$b['priority'],$image?:null]); respond(['id'=>(int)db()->lastInsertId()],201);
    }
    if (($segments[0]??'')==='requests' && isset($segments[1]) && ctype_digit($segments[1])) {
        $id=(int)$segments[1]; $u=require_user();
        if ($method==='DELETE') {require_csrf(); $q=db()->prepare('DELETE FROM requests WHERE id=? AND user_id=? AND status="Submitted"'); $q->execute([$id,$u['id']]); if(!$q->rowCount()) respond(['error'=>'Only your submitted requests can be withdrawn'],409); respond(['ok'=>true]);}
        if ($method==='PATCH') {require_csrf(); staff_only($u); $b=body(); $statuses=['Submitted','Under Review','In Progress','Resolved']; if(!in_array($b['status']??'', $statuses,true)) respond(['error'=>'Invalid status'],422); $note=isset($b['staff_note'])?clean_text($b['staff_note'],1000):null; $q=db()->prepare('UPDATE requests SET status=?,staff_note=?,updated_at=NOW() WHERE id=?'); $q->execute([$b['status'],$note,$id]); respond(['ok'=>true]);}
    }
    respond(['error'=>'Route not found'],404);
} catch (Throwable $e) { error_log((string)$e); respond(['error'=>'Server could not complete the request'],500); }
