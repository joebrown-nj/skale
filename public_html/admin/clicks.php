<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// 1. Start secure session
session_start([
    'cookie_lifetime' => 0,
    'cookie_secure' => true,         // Requires HTTPS
    'cookie_httponly' => true,       // Prevents XSS cookie theft
    'cookie_samesite' => 'Strict'    // Mitigates CSRF
]);

require '../../vendor/autoload.php';

use App\Core\Environment;

Environment::boot(dirname(__DIR__, 2));

$db = new MysqliDb($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME']);

require 'gatekeeper.php'; // Ensure the user is authenticated before proceeding

$table = 'log_button_clicks_test';

$columns = $db->rawQuery('SHOW COLUMNS FROM ' . $table);

if(in_array('id', array_column($columns, 'Field'))) {
    $db->orderBy('id', 'DESC');
}

$tableData = $db->get($table);
$agents = []; // Initialize the agents array to store decoded serverInfo data
$agentList = []; // Initialize the agent list array to store unique HTTP_USER_AGENT values

?><table style="border-collapse: collapse; width: 100%; display: none;" border="1">
    <thead>
<?php foreach ($tableData[0] as $k => $v) { ?>
    <th><?php echo htmlspecialchars($k); ?></th>
<?php } ?>
    </thead>

    <tbody>
<?php foreach ($tableData as $row) { ?>
    <tr>
    <?php foreach ($row as $k => $v) { ?>
        <td>
            <?php if ($k == 'serverInfo'): ?>
                <?php foreach (json_decode($v) as $key => $value): ?>
                    <?php if($key == 'HTTP_USER_AGENT') : 
                        // if(!in_array($value, $agentList)) {
                            $agentList[] = $value;
                            // if(!in_array($value, $agents)) 
                                $agents[] = array_merge(json_decode($v, true), json_decode($row['userInfo'], true));
                        // }
                    endif; ?>
                    <?php echo htmlspecialchars($key . ': ' . $value); ?><br>
                <?php endforeach; ?>
            <?php else: ?>
                <?php //echo htmlspecialchars($v); ?>
            <?php endif; ?>
        </td>
    <?php } ?>
    </tr>
<?php } ?>
    </tbody>
</table>

<?php echo '<p>Agent total: '.count($agents).'</p>'; ?>

<?php foreach ($agents as $agent): ?>
    <?php //echo $agent['country_name'] . ' => ' . $agent['region_name'] . ' => ' . $agent['city_name'] . ' 
            // <br> ' . $agent['HTTP_USER_AGENT']; ?>
        <?php // if(isset($agent['HTTP_FROM'])) echo '<br>HTTP_FROM: ' . $agent['HTTP_FROM']; ?>
        <?php echo $agent['HTTP_USER_AGENT']; ?><br>
<?php endforeach; ?>
