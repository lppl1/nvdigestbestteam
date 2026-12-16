<?php
	require_once("dbFunctions.php");
	require_once('../nvdigestmq/path.inc'); //This is an extra place for php to look for files. Important because of AMQP
	require_once('../nvdigestmq/get_host_info.inc'); //Sole purpose is to read .ini config files like host.ini and turns 
							       //into a usable PHP array (host, port, username, password, vhost, exchange, queue)
	require_once('../nvdigestmq/rabbitMQLib.inc');


	function requestRouter($request){   //This listens for a request whether it be login or register
		if ($request ['type'] == 'login') { //If the request type was login
			return doLogin($request['username'], $request['password']);  //It would run through the login function
		}
		else if ($request ['type'] == 'register') {  //If request type was register
			return doRegister($request['username'], $request['password'], $request['email']); //It would go through register logic
		}
		else if ($request ['type'] == 'validate_session') {
			return doValidate($request['session_key']);
		}
		else if ($request ['type'] == 'logout') {
			return doLogout($request['session_key']); 
		}
		else if ($request ['type'] == 'search_games') { //This is the code we originally had which was fine
			$term = $request['term'] ?? '';
			$results = doSearchGames($term); //This searches our database to check if the game is there
			if (is_array($results) && count($results) === 0 && strlen(trim($term)) >= 3) { //IMPORTANT CODE WE WERE MISSING This checks the search and returns if it worked. If the list is empty database no
			     									       //have game
				if (AddOnSearch($term) > 0) { //Asks DMZ to search for game in cheapshark and if it returns something it saves
					$results = doSearchGames($term); //checks database again to see if game was added
		}
		}
			return $results; //Send list with new game back
		}
		else if ($request['type'] == 'get_game') {
    			return doGetGame((int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'library_add') {
			return doLibraryAdd($request['session_key'] ?? '', (int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'library_remove') {
			return doLibraryRemove($request['session_key'] ?? '', (int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'library_list') {
			return doLibraryList($request['session_key'] ?? '');
		}
		else if ($request['type'] == 'submit_review') {
			return doAddReview($request['session_key'] ?? '', (int)($request['game_id'] ?? 0), (int)($request['rating'] ?? 0), $request['body'] ?? '');
		}
		else if ($request['type'] == 'show_reviews'){
			return showReview((int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'thread_list') {
			return doThreadList((int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'create_thread'){
			return doCreateThread($request['session_key'], (int)($request['game_id'] ?? 0), $request['title'], $request['body']);
		}
		else if ($request['type'] == 'thread_posts'){
			return doThreadPosts((int)$request['thread_id']);
		}
		else if ($request['type'] == 'reply'){
			return doThreadReply($request['session_key'], (int)$request['thread_id'], $request['body']);
		}
		else if ($request['type'] == 'create_squad'){
			return doCreateSquad($request['session_key'], $request['name'], (float)($request['budget'] ?? 0));
		}
		else if ($request['type'] == 'join_squad'){
			return doJoinSquad($request['session_key'], $request['code']);
		}
		else if ($request['type'] == 'my_squads'){
			return doMySquads($request['session_key']);
		}
		else if ($request['type'] == 'squad_nominate'){
			return doSNominate($request['session_key'], (int)$request['squad_id'], (int)$request['game_id'], $request['target_price'] ?? null); 
		}
		else if ($request['type'] == 'squad_details'){
			return doSDetails($request['session_key'], (int)$request['squad_id']);
		}
		else if ($request['type'] == 'watch_add') {
			return doWatchAdd($request['session_key'] ?? '', (int)($request['game_id'] ?? 0), (float)($request['target_price'] ?? 0));
		}
		else if ($request['type'] == 'watch_list') {
			return doWatchList($request['session_key'] ?? '');
		}
		else if ($request['type'] == 'watch_remove') {
			return doWatchRemove($request['session_key'] ?? '', (int)($request['game_id'] ?? 0));
		}
		else if ($request['type'] == 'purchase'){ //added squads to doPurchase so hopefully it works for squad purchases
			return doPurchase($request['session_key'] ?? '', (int)($request['game_id'] ?? 0), (int)($request['store_id'] ?? 0), isset($request['squad_id']) ? (int)$request['squad_id'] : null);	
		}	
		else if ($request['type'] == 'get_wallet'){
			return doGetWallet($request['session_key'] ?? '');
		} 
		else if ($request['type'] == 'set_wallet'){
			return doSetWallet($request['session_key'] ?? '', (float)($request['amount'] ?? 0));
		}
		else if ($request['type'] == 'settings'){ //added ?? 0 to stop crashing if email_opt_in left blank hopefully works
			return doSettings($request['session_key'] ?? '', (float)($request['monthly_budget'] ?? 0), $request['email_opt_in'] ?? 0);
		}
		//for new email function so that hopefully it populates db		
		else if ($request['type'] == 'mark_alert_sent'){ 
			return doMarkEmail((int)($request['alert_id']??0));
		}
		else if ($request['type'] == 'verify_mfa'){//mfa
			return doVerifymfa($request['username'] ?? '', $request['code'] ?? '');
		}
		else if($request['type'] == 'get_pfp'){ //pfp
			return doGetPFP($request['session_key'] ?? '');	
		}
		else if($request['type'] == 'change_username'){
			return doChangeUsername($request['session_key'] ?? '', trim($request['new_name'] ?? ''));
		}
		else if($request['type'] == 'change_pass'){
			return doChangePass($request['session_key'] ?? '', $request['old_pass'] ?? '', $request['new_pass'] ?? '');
		}
		else if($request['type'] == 'update_pfp'){
			return doUpdatePFP($request['session_key'] ?? '', $request['php'] ?? '');
		}
	}
	$server = new rabbitMQServer("../nvdigestmq/nvRabbitMQ.ini", "nvdServer"); //This line grabs server infromation
	$server->process_requests('requestRouter'); //This line initiates the connection to the server
	
	/*
	 * this is just a test
	 */

	/*$login = doLogin("bryan", "password");
		var_dump($login);
	*/
?>


