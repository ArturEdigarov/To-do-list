<?php
  require_once './config.php';
  require_once './db.php';
  
  require_once './tasks/task_new.php';
  require_once './tasks/task_delete.php';
  require_once './tasks/task_change_ready.php';
  require_once './tasks/task_change_unready.php';

  if (isset($_POST['title']) && !empty(trim($_POST['title']))){
	task_new($_POST['title']);
  }
  if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id']) && is_numeric($_GET['id'])){
	task_delete($_GET['id']);
  }
	
	if(isset($_GET['action']) && $_GET['action'] == 'back' && isset($_GET['id']) && is_numeric($_GET['id'])){
      task_change_unready($_GET['id']);
	} elseif (isset($_GET['action']) && $_GET['action'] == 'ready' && isset($_GET['id']) && is_numeric($_GET['id'])){
		task_change_ready($_GET['id']);
	}
?>


<!DOCTYPE html>
<html lang="ru">

<?php include(ROOT . '/templates/page_parts/head.tpl'); ?>

<body class="todo-app p-5">

	<!-- Header -->
	<?php include(ROOT . '/templates/page_parts/header.tpl'); ?>
	<!-- List -->
	<ul class="list-group mb-3">

		<?php 
		
		$tasks = R::findALL('tasks');

		if (empty($tasks)) {
			include(ROOT . '/templates/empty.tpl');
		} else {
			foreach($tasks as $task) {
				include(ROOT . '/templates/task.tpl'); 
			}
		}
		
		

		
		
		?>

	</ul>


	<!-- Form -->

<?php include(ROOT . '/templates/page_parts/form.tpl'); ?>

</body>
</html>
