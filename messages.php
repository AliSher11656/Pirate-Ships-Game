<?php
if (isset($_POST['message'])) {
    file_put_contents("messages.txt", $_POST['message'] . "\n", FILE_APPEND);
}
file_put_contents('messages.txt',
    preg_replace(
        '/\R+/',
        "\n",
        file_get_contents('messages.txt')
    )
);
$messages = file_get_contents("messages.txt");

$messages = explode("\n", $messages);
array_pop($messages);

echo json_encode(array(
    "messages" => $messages
));
?>
