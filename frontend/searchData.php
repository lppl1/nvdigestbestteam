<?php
//attempt to get on demand working for frontend
ini_set('amqp.read_timeout', '10');
require_once("nvdigestmq/rabbitMQLib.inc");
header("Content-Type: application/json");


$allowed = ["search_games", "get_game", "watch_add", "watch_remove", "watch_list", "library_add", "library_list", "library_remove","submit_review","show_reviews","thread_list","create_thread", "thread_posts","reply","my_squads", "create_squad", "join_squad", "squad_details", "squad_nominate"
	, "purchase", "get_wallet", "set_wallet","settings","change_username","change_pass","update_pfp"];
$type = $_POST["type"] ?? "";

if (!in_array($type, $allowed, true)) {
    http_response_code(400);
    echo json_encode(false);
    exit();
}

$request = ["type" => $type];

if ($type === "search_games") {
    $request["term"] = $_POST["term"] ?? "";
}
if ($type === "get_game") {
    $request["game_id"] = (int)($_POST["game_id"] ?? 0);
}
if ($type === "library_add" || $type === "library_remove") {
    $request["session_key"] = $_COOKIE["session_key"] ?? "";
    $request["game_id"] = (int)($_POST["game_id"] ?? 0);
}
if ($type === "library_list") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
}
if ($type === "submit_review"){
	$request["session_key"]=$_COOKIE["session_key"] ?? "";
	$request["game_id"]=$_POST["game_id"];
	$request["rating"]=$_POST["rating"];
	$request["body"]=$_POST["body"];
}
if ($type === "show_reviews"){
	$request["game_id"] = (int)($_POST["game_id"] ?? 0);
}
if ($type=="create_thread"){
	$request["session_key"]=$_COOKIE["session_key"] ?? "";
        $request["game_id"]=$_POST["game_id"];
	$request["title"]=$_POST["title"];
	$request["body"]=$_POST["body"];
}
if($type=="thread_posts")
{
	$request["thread_id"]=$_POST["thread_id"];

}

if($type=="reply"){
$request["session_key"]=$_COOKIE["session_key"] ?? "";
$request["thread_id"]=$_POST["thread_id"];
$request["body"]=$_POST["body"];
}

if ($type === "my_squads"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
}
if ($type === "create_squad"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["name"] = $_POST["name"] ?? '';
	$request["budget"] = (float)($_POST["budget"] ?? 0);
}
if ($type === "join_squad"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["code"] = $_POST["code"] ?? "";
}
if ($type === "squad_details"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["squad_id"] = (int)($_POST["squad_id"] ?? 0);
}
if ($type === "squad_nominate"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["squad_id"] = (int)($_POST["squad_id"] ?? 0);
	$request["game_id"] = (int)($_POST["game_id"] ?? 0);
	$request["target_price"] = $_POST["target_price"] ?? null;
}
if ($type === "watch_add") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["game_id"] = (int)($_POST["game_id"] ?? 0);
	$request["target_price"] = (float)($_POST["target_price"] ?? 0);
}
if ($type === "watch_list") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
}
if ($type === "watch_remove") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["game_id"] = (int)($_POST["game_id"] ?? 0);
}
 if ($type === "purchase") {
    $request["session_key"] = $_COOKIE["session_key"] ?? "";
    $request["game_id"] = (int)($_POST["game_id"] ?? 0);
    $request["store_id"] = (int)($_POST["store_id"] ?? 0);
}
if ($type === "get_wallet") {
    $request["session_key"] = $_COOKIE["session_key"] ?? "";
}
if ($type === "reply") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["thread_id"] = (int)($_POST["thread_id"] ?? 0);
	$request["body"] = $_POST["body"] ?? "";
}
if ($type === "thread_posts") {
	$request["thread_id"] = (int)($_POST["thread_id"] ?? 0);
}
if ($type === "purchase"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["game_id"] = (int)($_POST["game_id"] ?? 0);
	$request["store_id"] = (int)($_POST["store_id"] ?? 0);
}
if ($type === "get_wallet"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
}
if ($type === "set_wallet") {
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["amount"] = (float)($_POST["amount"] ?? 0);
}
if($type === "settings"){
	$request["monthly_budget"]=$_POST["monthly_budget"];
	$request["email_opt_in"]=$_POST["email_opt_in"];
	$request["session_key"] = $_COOKIE["session_key"] ?? "";

}
//Implementing unique case for account config
if ($type === "change_username"){
	$request["session_key"] = $_COOKIE["session_key"] ?? "";
	$request["new_name"]=$_POST["new_name"] ?? "";

}
if ($type === "change_pass"){
        $request["session_key"] = $_COOKIE["session_key"] ?? "";
        $request["new_pass"]=$_POST["new_pass"] ?? "";
        $request["old_pass"]=$_POST["old_pass"] ?? "";
        
}

if ($type === "update_pfp"){
        $request["session_key"] = $_COOKIE["session_key"] ?? "";
        $request["pfp"]=$_POST["pfp"];

}


$client = new rabbitMQClient("nvdigestmq/nvRabbitMQ.ini", "nvdServer");

$response = $client->send_request($request);
echo(json_encode($response));
exit();

?>
