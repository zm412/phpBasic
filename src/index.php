
<?php
echo "<h1>PHP Docker App with CRUD Tasks</h1>";
echo "<p>Use <code>tasks.php</code> for JSON CRUD operations.</p>";
echo "<p>Example endpoints:</p>";
echo "<ul>
        <li>GET all tasks: /tasks.php</li>
        <li>GET task by id: /tasks.php?id=1</li>
        <li>POST new task: /tasks.php (JSON: {\"text\":\"New task\"})</li>
        <li>PUT update task: /tasks.php?id=1 (JSON: {\"status\":\"completed\"})</li>
        <li>DELETE task: /tasks.php?id=1</li>
      </ul>";


