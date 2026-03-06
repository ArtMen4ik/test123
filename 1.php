<?php

//путь к файлу
$bashScriptPath = dirname(__FILE__) . "/request_script.sh";

$scriptLines = [
    "#!/bin/bash",
    "DIR=\"$(cd \"$(dirname \"\$0\")\" && pwd)\"",
    "COUNTER=\"\$DIR/request_count.txt\"",
    "INFO=\"\$DIR/info.txt\"",
    "COUNT=0",
    "[ -f \"\$COUNTER\" ] && COUNT=\"$(cat \"\$COUNTER\")\"",
    "if [ \"\$COUNT\" -ge 10 ]; then",
    "  exit 0",
    "fi",
    "curl -s https://www.altstu.ru > /dev/null",
    "echo done >> \"\$INFO\"",
    "COUNT=$((COUNT+1))",
    "echo \"\$COUNT\" > \"\$COUNTER\""
];

//Объединяем строки с переводом строки
$scriptContent = implode("\n", $scriptLines);

//записываем скрипт в файл
file_put_contents($bashScriptPath, $scriptContent);


//делаем скрипт исполняемым
chmod($bashScriptPath, 0755);

//добавляем в cron
$cron_line = "*/1 * * * * " . $bashScriptPath;

//добавляем новую задачу без проверки
exec("(crontab -l 2>/dev/null; echo " . escapeshellarg($cron_line) . ") | crontab -");

echo "Задача добавлена в cron\n";
