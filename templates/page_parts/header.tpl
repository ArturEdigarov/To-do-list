<header class="d-flex align-items-end mb-3">
		<h1 class="m-0 me-2">Список дел</h1>
		<span class="text-secondary">
		<?php 
		$notReadyTasks = R::count('tasks', 'status = ?', ['']);
		 echo $notReadyTasks;
		 ?> oсталось, 
		 <?php 
		 $readyTasks = R::count('tasks', 'status = ?', ['ready']);
		 echo $readyTasks;
		 ?> сделано</span>
</header>
