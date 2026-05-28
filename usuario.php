<?php 
    header("Content-Type: application/json; charset=UTF-8");

    header("Access-Control-Allow-Origin: *");

    header("Access-Control-Allow-Methods: POST, PUT, GET, DELETE");

    header("Access-Control-Allow-Headers: Content-Type");

    include("conexao.php");
    global $conn;
    $method = $_SERVER['REQUEST_METHOD'];

    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    } else {
        $id = null;
    }

    if ($method == 'POST'){
        $data = json_decode(file_get_contents("php://input"), true);
        if(isset(
            $data['nome'],
            $data['sobrenome'],
            $data['email'],
            $data['telefone']
        )){
            $nome = $data['nome'];
            $sobrenome = $data['sobrenome'];
            $email = $data['email'];
            $telefone = $data['telefone'];

            $sql = "INSERT INTO usuarios (nome, sobrenome, email, telefone)
            VALUES('$nome', '$sobrenome', '$email', '$telefone')";
            $result = mysqli_query($conn, $sql);
            
            if($result){
                $idCliente = mysqli_insert_id($conn);
                http_response_code(201);
                echo json_encode([
                    'message' => $idCliente], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Erro ao criar 
                cliente.'], JSON_UNESCAPED_UNICODE);
            }
            
        } else{
            http_response_code(400);
            echo json_encode(['error' => 'Erro ao criar 
            cliente.'], JSON_UNESCAPED_UNICODE);
            exit();
        }
    }

    if($method =='GET' && $id == null){
        $sql = "SELECT * FROM usuarios";
        $result = mysqli_query($conn, $sql);

        $clientes = [];
        while($cliente = mysqli_fetch_assoc($result)){
            $cliente[] = $clientes;
        }
        http_response_code(200);
        echo json_encode($clientes, JSON_UNESCAPED_UNICODE);
        exit();
    }

    if($method == 'GET' && $id == null){

        http_response_code(200);
        echo json_encode([
            "message" => "Rota GET By Id funcionando.",
            'id' => $id
        ], JSON_UNESCAPD_UNICODE);
        exit();
    }
    
    ?>