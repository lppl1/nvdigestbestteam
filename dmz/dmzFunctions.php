<?php
if (file_exists(__DIR__ . '/vendor/autoload.php')) 
	require_once(__DIR__ . '/vendor/autoload.php');

use PHPMailer\PHPMailer\PHPMailer;
require_once(__DIR__ . '/../nvdigestmq/logging.php');

const CHEAPSHARK = "https://www.cheapshark.com/api/1.0/";
const STEAM_STORE = "https://store.steampowered.com/api/appdetails";
const MQ_INI	 = __DIR__ . "/../nvdigestmq/nvRabbitMQ.ini";
const USER_AGENT = "DealDigest/1.0 (IT490 Semester Project)";

function dmzConfig() {
	static $cfg = null;
	return $cfg ??= parse_ini_file(__DIR__ . "/dmz_config.ini");
}

function httpGet($url) {
	for ($try = 1; $try <= 2; $try++) {
		$ch = curl_init($url);
		curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_USERAGENT => USER_AGENT, CURLOPT_TIMEOUT => 30]);
		$response = curl_exec($ch);
		$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		if ($response !== false && $code === 200) return json_decode($response, true);
		sleep(2);
	}
	echo "httpGet failed (HTTP $code): $url\n";
	logError("logDMZ", "httpGet", "HTTP $code: $url");
	return null;
}

//the frugal shark
function fetchStores() {
	return httpGet(CHEAPSHARK . "stores"); }
function fetchDeals($page) {
	return httpGet(CHEAPSHARK . "deals?pageSize=60&sortBy=Recent&pageNumber=" . (int)$page); }
function fetchGamePrices($id) {
	return httpGet(CHEAPSHARK . "games?id=" . (int)$id); }
function searchDeals($title){
	return httpGet(CHEAPSHARK . "deals?pageSize=60&title=" . urlencode($title)); }


//annoying emails
function sendAlertEmail($to, $subject, $body, $html = null) {
	$c = dmzConfig();
	try {
		$mail = new PHPMAILER(true);
		$mail->isSMTP();
		$mail->Host	= $c['SMTP_HOST'] ?? 'smtp.gmail.com';
		$mail->Port	= (int)($c['SMTP_PORT'] ?? 587);
		$mail->SMTPAuth	= true;
		$mail->Username = $c['SMTP_USER'] ?? '';
		$mail->Password = $c['SMTP_PASS'] ?? '';
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->CharSet	= 'UTF-8';
		$mail->setFrom($c['FROM_EMAIL'] ?? $mail->Username, $c['FROM_NAME'] ?? 'DealDigest');
		$mail->addAddress($to);
		$mail->Subject  = $subject;
		if ($html !== null) {
			$mail->isHTML(true);
			$mail->Body = $html;
			$mail->AltBody = $body;
		} else {
		$mail->Body = $body; }		
		return $mail->send();
	} catch (Throwable $e) {
		echo "Email failed:( " . $e->getMessage() . "\n";
		logError("logDMZ", "sendAlertEmail", $e->getMessage());
		return false;
	}
}
function fetchSteamDetails($appId) {
	$appId = (int)$appId;
	if ($appId <= 0) return null;
 
	$json = httpGet(STEAM_STORE . "?appids=$appId&cc=us&l=en");
	if (empty($json[$appId]['success'])) return null;
	$d = $json[$appId]['data'];
 
	return [
		"steam_app_id"     => $appId,
		"title"            => $d['name'] ?? '',
		"developer"       => implode(', ', $d['developers'] ?? []),
		"publisher"       => implode(', ', $d['publishers'] ?? []),
		"released"     => $d['release_date']['date'] ?? '',
		"metacritic_score" => $d['metacritic']['score'] ?? null,   // many games have none
		"metacritic_url"   => $d['metacritic']['url'] ?? null,
		"description"      => trim(strip_tags($d['short_description'] ?? '')),
		"header_image"     => $d['header_image'] ?? '',
		"genres"           => implode(', ', array_column($d['genres'] ?? [], 'description')),
	];
}
//publish to DB fix
function saveToDb($msg) {
	(new rabbitMQClient(MQ_INI, "dmzServer"))->publish($msg);
	return count($msg['data'] ?? $msg['deals'] ?? []);
} 

?>
