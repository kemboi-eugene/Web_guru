<?php
// Lab1: Use a dropdown menu to select days and show a city for each day.

$daysToCities = [
	'Monday'    => 'Nairobi',
	'Tuesday'   => 'Nakuru',
	'Wednesday' => 'Kericho',
	'Thursday'  => 'Kisumu',
	'Friday'    => 'Narok',
];

$selected = '';
$city = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$selected = $_POST['day'] ?? '';
	if (isset($daysToCities[$selected])) {
		$city = $daysToCities[$selected];
	}
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Lab 1 - Day to City</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; }
		form { margin-bottom: 16px; }
		.result { padding: 12px; background:#f3f3f3; border-radius:6px; display:inline-block; }
	</style>
</head>
<body>
	<h1>Choose a Day</h1>
	<form method="post">
		<label for="day">Day:</label>
		<select name="day" id="day">
			<option value="">-- Select day --</option>
			<?php foreach ($daysToCities as $day => $c): ?>
				<option value="<?= htmlspecialchars($day) ?>" <?= $selected === $day ? 'selected' : '' ?>><?= htmlspecialchars($day) ?></option>
			<?php endforeach; ?>
		</select>
		<button type="submit">Show City</button>
	</form>

	<?php if ($city): ?>
		<div class="result">On <strong><?= htmlspecialchars($selected) ?></strong> the Doctor is in <strong><?= htmlspecialchars($city) ?></strong>.</div>
	<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
		<div class="result">Please select a valid day.</div>
	<?php endif; ?>

</body>
</html>


